<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        return $cart->load([
            'items' => fn ($query) => $query->orderBy('id'),
            'items.variant.product.category',
            'items.variant.product.primaryImage',
        ]);
    }

    public function calculateTotal(Cart $cart): float
    {
        $cart->loadMissing('items.variant');

        return (float) $cart->items->sum(function (CartItem $item): float {
            $unitPrice = (float) ($item->variant?->price ?? $item->price);

            return $unitPrice * $item->quantity;
        });
    }

    public function addItem(User $user, int $variantId, int $quantity): CartItem
    {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah item minimal 1 pcs.',
            ]);
        }

        return DB::transaction(function () use ($user, $variantId, $quantity): CartItem {
            $variant = ProductVariant::with('product')
                ->whereKey($variantId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $variant->product || $variant->product->status !== ProductStatus::ACTIVE) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Produk ini sedang tidak aktif dan tidak dapat dipesan.',
                ]);
            }

            if ($variant->stock <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => sprintf(
                        'Stok untuk varian %s / %s saat ini sedang habis.',
                        $variant->size,
                        $variant->color
                    ),
                ]);
            }

            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = ($existingItem?->quantity ?? 0) + $quantity;

            if ($newQuantity > $variant->stock) {
                throw ValidationException::withMessages([
                    'quantity' => sprintf(
                        'Jumlah melebihi stok tersedia untuk varian %s / %s (tersedia: %d pcs, di keranjang: %d pcs).',
                        $variant->size,
                        $variant->color,
                        $variant->stock,
                        $existingItem?->quantity ?? 0
                    ),
                ]);
            }

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $newQuantity,
                    'price' => $variant->price,
                ]);

                return $existingItem->refresh();
            }

            return CartItem::create([
                'cart_id' => $cart->id,
                'variant_id' => $variant->id,
                'quantity' => $newQuantity,
                'price' => $variant->price,
            ]);
        });
    }

    public function updateItemQuantity(User $user, CartItem $cartItem, int $quantity): CartItem
    {
        $cartItem->loadMissing('cart');
        abort_if($cartItem->cart?->user_id !== $user->id, 403, 'Anda tidak berhak mengubah item keranjang ini.');

        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah item minimal 1 pcs.',
            ]);
        }

        return DB::transaction(function () use ($cartItem, $quantity): CartItem {
            $variant = ProductVariant::with('product')
                ->whereKey($cartItem->variant_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $variant->product || $variant->product->status !== ProductStatus::ACTIVE) {
                throw ValidationException::withMessages([
                    'quantity' => 'Produk pada item keranjang ini sudah tidak aktif.',
                ]);
            }

            if ($quantity > $variant->stock) {
                throw ValidationException::withMessages([
                    'quantity' => sprintf(
                        'Stok tersedia untuk varian %s / %s hanya %d pcs.',
                        $variant->size,
                        $variant->color,
                        $variant->stock
                    ),
                ]);
            }

            $cartItem->update([
                'quantity' => $quantity,
                'price' => $variant->price,
            ]);

            return $cartItem->refresh();
        });
    }

    public function removeItem(User $user, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');
        abort_if($cartItem->cart?->user_id !== $user->id, 403, 'Anda tidak berhak menghapus item keranjang ini.');

        $cartItem->delete();
    }
}
