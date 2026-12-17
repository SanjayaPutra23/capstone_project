<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InventoryMovementType;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Models\Cart;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create a ready-stock Order and OrderItems from the customer's active cart,
     * optionally attaching an initial payment proof upload, then clear the cart atomically.
     *
     * @param  array<string, mixed>  $data
     */
    public function checkoutFromCart(User $user, array $data, ?UploadedFile $paymentProof = null): Order
    {
        return DB::transaction(function () use ($user, $data, $paymentProof): Order {
            $cart = Cart::with('items')
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.',
                ]);
            }

            $variantIds = $cart->items
                ->pluck('variant_id')
                ->unique()
                ->sort()
                ->values()
                ->all();

            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0.0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                /** @var ProductVariant|null $variant */
                $variant = $variants->get($cartItem->variant_id);

                if (! $variant || ! $variant->product || $variant->product->status !== ProductStatus::ACTIVE) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang Anda sudah tidak aktif.',
                    ]);
                }

                if ($variant->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => sprintf(
                            'Stok produk "%s" (%s / %s) tidak mencukupi (tersedia: %d pcs, diminta: %d pcs).',
                            $variant->product->name,
                            $variant->size,
                            $variant->color,
                            $variant->stock,
                            $cartItem->quantity
                        ),
                    ]);
                }

                $unitPrice = (float) $variant->price;
                $subtotal = $unitPrice * $cartItem->quantity;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'variant_id' => $variant->id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $deliveryMethod = (string) ($data['delivery_method'] ?? 'pickup');
            $initialStatus = $paymentProof !== null
                ? OrderStatus::WAITING_VERIFICATION
                : OrderStatus::PENDING_PAYMENT;

            $order = Order::create([
                'user_id' => $user->id,
                'order_code' => $this->generateUniqueOrderCode(),
                'type' => OrderType::READY_STOCK,
                'delivery_method' => $deliveryMethod,
                'shipping_address' => $deliveryMethod === 'delivery'
                    ? ($data['shipping_address'] ?? null)
                    : null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => $totalAmount,
                'status' => $initialStatus,
            ]);

            foreach ($preparedItems as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'variant_id' => $itemData['variant_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'subtotal' => $itemData['subtotal'],
                ]);
            }

            if ($paymentProof !== null) {
                $storedPath = $paymentProof->store('payments', 'public');

                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $totalAmount,
                    'proof' => $storedPath,
                    'status' => PaymentStatus::PENDING,
                ]);
            }

            $cart->items()->delete();

            return $order->load(['items.variant.product', 'latestPayment']);
        });
    }

    /**
     * Upload or re-upload payment proof for a pending/rejected order.
     */
    public function submitPaymentProof(Order $order, UploadedFile $proofFile): Payment
    {
        return DB::transaction(function () use ($order, $proofFile): Payment {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [
                OrderStatus::PENDING_PAYMENT,
                OrderStatus::WAITING_VERIFICATION,
                OrderStatus::REJECTED,
            ], true)) {
                throw ValidationException::withMessages([
                    'proof' => 'Bukti pembayaran tidak dapat diunggah karena pesanan sudah diproses atau dibatalkan.',
                ]);
            }

            $storedPath = $proofFile->store('payments', 'public');

            $latestPayment = Payment::where('order_id', $lockedOrder->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($latestPayment && $latestPayment->status === PaymentStatus::PENDING) {
                if ($latestPayment->proof && Storage::disk('public')->exists($latestPayment->proof)) {
                    Storage::disk('public')->delete($latestPayment->proof);
                }

                $latestPayment->update([
                    'amount' => $lockedOrder->total_amount,
                    'proof' => $storedPath,
                    'rejection_note' => null,
                ]);

                $payment = $latestPayment->refresh();
            } else {
                $payment = Payment::create([
                    'order_id' => $lockedOrder->id,
                    'amount' => $lockedOrder->total_amount,
                    'proof' => $storedPath,
                    'status' => PaymentStatus::PENDING,
                ]);
            }

            $lockedOrder->update([
                'status' => OrderStatus::WAITING_VERIFICATION,
            ]);

            return $payment;
        });
    }

    /**
     * Verify a ready-stock order payment atomically inside a DB transaction using row-level
     * locks (`lockForUpdate()`), deduct variant & linked master inventory stock without
     * double-counting, and write `out` InventoryMovement audit records.
     */
    public function verifyOrderPayment(int $orderId, int $adminId): Order
    {
        return DB::transaction(function () use ($orderId, $adminId): Order {
            $order = Order::with('items')
                ->whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($order->status, [
                OrderStatus::WAITING_VERIFICATION,
                OrderStatus::PENDING_PAYMENT,
            ], true)) {
                throw ValidationException::withMessages([
                    'payment' => sprintf(
                        'Pembayaran pesanan %s tidak dapat diverifikasi pada status "%s".',
                        $order->order_code,
                        $order->status->label()
                    ),
                ]);
            }

            $payment = Payment::where('order_id', $order->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $payment || empty($payment->proof)) {
                throw ValidationException::withMessages([
                    'payment' => 'Pelanggan belum mengunggah berkas bukti pembayaran untuk pesanan ini.',
                ]);
            }

            if ($payment->status === PaymentStatus::VERIFIED) {
                throw ValidationException::withMessages([
                    'payment' => 'Bukti pembayaran untuk pesanan ini sudah diverifikasi sebelumnya.',
                ]);
            }

            if ($order->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak memiliki rincian item produk.',
                ]);
            }

            $variantIds = $order->items
                ->pluck('variant_id')
                ->unique()
                ->sort()
                ->values()
                ->all();

            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $inventoryIds = $variants
                ->pluck('inventory_id')
                ->filter()
                ->unique()
                ->sort()
                ->values()
                ->all();

            $inventories = ! empty($inventoryIds)
                ? Inventory::whereIn('id', $inventoryIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            // Aggregate quantities per variant and per linked inventory to prevent race/over-deduction
            $requiredByVariant = [];
            $requiredByInventory = [];

            foreach ($order->items as $item) {
                /** @var ProductVariant|null $variant */
                $variant = $variants->get($item->variant_id);

                if (! $variant) {
                    throw ValidationException::withMessages([
                        'stock' => 'Salah satu varian produk pada pesanan tidak ditemukan.',
                    ]);
                }

                $requiredByVariant[$variant->id] = ($requiredByVariant[$variant->id] ?? 0) + $item->quantity;

                if ($variant->inventory_id !== null) {
                    $requiredByInventory[$variant->inventory_id] = ($requiredByInventory[$variant->inventory_id] ?? 0) + $item->quantity;
                }
            }

            foreach ($requiredByVariant as $variantId => $requiredQty) {
                /** @var ProductVariant $variant */
                $variant = $variants->get($variantId);

                if ($variant->stock < $requiredQty) {
                    throw ValidationException::withMessages([
                        'stock' => sprintf(
                            'Stok varian "%s" (%s / %s) tidak mencukupi untuk verifikasi (tersedia: %d pcs, dibutuhkan: %d pcs).',
                            $variant->product?->name ?? 'Produk',
                            $variant->size,
                            $variant->color,
                            $variant->stock,
                            $requiredQty
                        ),
                    ]);
                }
            }

            foreach ($requiredByInventory as $invId => $requiredQty) {
                /** @var Inventory|null $inventory */
                $inventory = $inventories->get($invId);

                if (! $inventory || $inventory->stock < $requiredQty) {
                    throw ValidationException::withMessages([
                        'stock' => sprintf(
                            'Stok gudang "%s" tidak mencukupi untuk verifikasi (tersedia: %d %s, dibutuhkan: %d %s).',
                            $inventory?->name ?? 'Inventaris',
                            $inventory?->stock ?? 0,
                            $inventory?->unit ?? 'pcs',
                            $requiredQty,
                            $inventory?->unit ?? 'pcs'
                        ),
                    ]);
                }
            }

            // All stock checks passed; perform atomic deductions & audit logging without double-counting
            foreach ($order->items as $item) {
                /** @var ProductVariant $variant */
                $variant = $variants->get($item->variant_id);
                $variant->stock -= $item->quantity;
                $variant->save();

                if ($variant->inventory_id !== null) {
                    /** @var Inventory $inventory */
                    $inventory = $inventories->get($variant->inventory_id);
                    $inventory->stock -= $item->quantity;
                    $inventory->save();

                    InventoryMovement::create([
                        'inventory_id' => $inventory->id,
                        'type' => InventoryMovementType::OUT->value,
                        'quantity' => $item->quantity,
                        'note' => sprintf(
                            'Pengurangan stok otomatis verifikasi pembayaran pesanan %s (%s %s/%s)',
                            $order->order_code,
                            $variant->product?->name ?? 'Produk',
                            $variant->size,
                            $variant->color
                        ),
                        'reference_type' => 'order',
                        'reference_id' => $order->id,
                        'created_by' => $adminId,
                    ]);
                }
            }

            $payment->update([
                'status' => PaymentStatus::VERIFIED,
                'rejection_note' => null,
                'verified_by' => $adminId,
                'verified_at' => now(),
            ]);

            $order->update([
                'status' => OrderStatus::PROCESSING,
            ]);

            return $order->fresh(['items.variant.product', 'latestPayment.verifier', 'user']);
        });
    }

    /**
     * Reject an uploaded payment proof with a reason WITHOUT deducting any stock.
     */
    public function rejectOrderPayment(int $orderId, int $adminId, string $reason): Order
    {
        return DB::transaction(function () use ($orderId, $adminId, $reason): Order {
            $order = Order::whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($order->status, [
                OrderStatus::WAITING_VERIFICATION,
                OrderStatus::PENDING_PAYMENT,
            ], true)) {
                throw ValidationException::withMessages([
                    'payment' => sprintf(
                        'Pembayaran pesanan %s tidak dapat ditolak pada status "%s".',
                        $order->order_code,
                        $order->status->label()
                    ),
                ]);
            }

            $payment = Payment::where('order_id', $order->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw ValidationException::withMessages([
                    'payment' => 'Belum ada data pembayaran yang dapat ditolak pada pesanan ini.',
                ]);
            }

            if ($payment->status === PaymentStatus::VERIFIED) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran yang sudah terverifikasi tidak dapat ditolak.',
                ]);
            }

            $payment->update([
                'status' => PaymentStatus::REJECTED,
                'rejection_note' => trim($reason),
                'verified_by' => $adminId,
                'verified_at' => now(),
            ]);

            $order->update([
                'status' => OrderStatus::REJECTED,
            ]);

            return $order->fresh(['items.variant.product', 'latestPayment.verifier', 'user']);
        });
    }

    /**
     * Progress order fulfillment status (`processing` -> `ready_for_pickup` -> `completed`, or `cancelled`).
     */
    public function updateOrderStatus(Order $order, OrderStatus|string $nextStatus): Order
    {
        $targetStatus = $nextStatus instanceof OrderStatus
            ? $nextStatus
            : OrderStatus::from($nextStatus);

        return DB::transaction(function () use ($order, $targetStatus): Order {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                in_array($lockedOrder->status, [
                    OrderStatus::PENDING_PAYMENT,
                    OrderStatus::WAITING_VERIFICATION,
                    OrderStatus::REJECTED,
                ], true)
                && $targetStatus !== OrderStatus::CANCELLED
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Verifikasi pembayaran terlebih dahulu sebelum mengubah status pemenuhan pesanan.',
                ]);
            }

            $lockedOrder->update([
                'status' => $targetStatus,
            ]);

            return $lockedOrder->refresh();
        });
    }

    private function generateUniqueOrderCode(): string
    {
        $datePart = now()->format('Ymd');

        do {
            $candidate = sprintf('ORD-%s-%s', $datePart, strtoupper(Str::random(5)));
        } while (Order::where('order_code', $candidate)->exists());

        return $candidate;
    }
}
