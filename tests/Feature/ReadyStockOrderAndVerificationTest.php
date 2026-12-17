<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryMovementType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReadyStockOrderAndVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            CatalogAndInventorySeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@gresscollection.id')->firstOrFail();
        $this->staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();
    }

    public function test_customer_can_browse_catalog_add_variant_to_cart_checkout_and_upload_valid_payment_proof(): void
    {
        Storage::fake('public');

        $variant = ProductVariant::with('product')
            ->where('stock', '>=', 10)
            ->whereNotNull('inventory_id')
            ->firstOrFail();

        /** @var Product $product */
        $product = $variant->product;

        // Browse catalog & product detail
        $this->get(route('public.products', ['q' => $product->name]))
            ->assertOk()
            ->assertSee($product->name);

        $this->get(route('public.products.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($variant->color);

        // Add variant to cart
        $this->actingAs($this->customer)
            ->post(route('customer.cart.items.store'), [
                'variant_id' => $variant->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('customer.cart.index'));

        $cartItem = $this->customer->fresh()->cart->items()->firstOrFail();
        $this->assertSame(2, $cartItem->quantity);

        // Update cart item quantity to 3
        $this->actingAs($this->customer)
            ->patch(route('customer.cart.items.update', $cartItem), [
                'quantity' => 3,
            ])
            ->assertRedirect(route('customer.cart.index'));

        $this->assertSame(3, $cartItem->fresh()->quantity);

        // Checkout without immediate payment proof -> Order created with `pending_payment` and cart cleared
        $checkoutResponse = $this->actingAs($this->customer)
            ->post(route('customer.checkout.store'), [
                'delivery_method' => 'delivery',
                'shipping_address' => 'Jl. Tuparev No. 88, Kedawung, Kab. Cirebon 45153',
                'notes' => 'Mohon dikemas rapi plastik satuan.',
            ]);

        $order = Order::where('user_id', $this->customer->id)->latest('id')->firstOrFail();
        $checkoutResponse->assertRedirect(route('customer.orders.show', $order));

        $this->assertSame(OrderStatus::PENDING_PAYMENT, $order->status);
        $this->assertEquals((float) $variant->price * 3, (float) $order->total_amount);
        $this->assertSame(0, $this->customer->fresh()->cart->items()->count());

        // Upload valid PDF payment proof (<= 10 MB)
        $pdfProof = UploadedFile::fake()->create('bukti-transfer-bri.pdf', 1500, 'application/pdf');

        $this->actingAs($this->customer)
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => $pdfProof,
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::WAITING_VERIFICATION, $order->status);
        $this->assertNotNull($order->latestPayment);
        $this->assertSame(PaymentStatus::PENDING, $order->latestPayment->status);
        Storage::disk('public')->assertExists($order->latestPayment->proof);
    }

    public function test_payment_proof_upload_rejects_invalid_file_types_and_files_larger_than_10mb(): void
    {
        Storage::fake('public');

        $order = $this->createOrderForCustomer($this->customer, 2);

        // Invalid MIME type (.exe / .txt)
        $invalidFile = UploadedFile::fake()->create('script.exe', 200, 'application/x-msdownload');

        $this->actingAs($this->customer)
            ->from(route('customer.orders.show', $order))
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => $invalidFile,
            ])
            ->assertRedirect(route('customer.orders.show', $order))
            ->assertSessionHasErrors('proof');

        // Oversized file (> 10240 KB = 10 MB)
        $oversizedPdf = UploadedFile::fake()->create('bukti-oversize.pdf', 11000, 'application/pdf');

        $this->actingAs($this->customer)
            ->from(route('customer.orders.show', $order))
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => $oversizedPdf,
            ])
            ->assertRedirect(route('customer.orders.show', $order))
            ->assertSessionHasErrors('proof');

        $this->assertSame(OrderStatus::PENDING_PAYMENT, $order->fresh()->status);
        $this->assertSame(0, $order->payments()->count());
    }

    public function test_admin_verifying_payment_atomically_deducts_variant_and_inventory_stock_and_records_out_movement(): void
    {
        Storage::fake('public');

        $variant = ProductVariant::where('stock', '>=', 10)
            ->whereNotNull('inventory_id')
            ->firstOrFail();
        $inventory = Inventory::findOrFail($variant->inventory_id);

        $initialVariantStock = $variant->stock;
        $initialInventoryStock = $inventory->stock;
        $orderedQty = 4;

        $order = $this->createOrderWithProof($this->customer, $variant, $orderedQty);

        // Stock must NOT be deducted before Admin verification
        $this->assertSame($initialVariantStock, $variant->fresh()->stock);
        $this->assertSame($initialInventoryStock, $inventory->fresh()->stock);

        // Admin verifies payment
        $this->actingAs($this->admin)
            ->post(route('admin.orders.payment.verify', $order))
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $payment = $order->latestPayment;

        $this->assertSame(OrderStatus::PROCESSING, $order->status);
        $this->assertNotNull($payment);
        $this->assertSame(PaymentStatus::VERIFIED, $payment->status);
        $this->assertSame($this->admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);

        // Stock decremented atomically once on both variant and master inventory (no double-counting)
        $this->assertSame($initialVariantStock - $orderedQty, $variant->fresh()->stock);
        $this->assertSame($initialInventoryStock - $orderedQty, $inventory->fresh()->stock);

        $this->assertDatabaseHas('inventory_movements', [
            'inventory_id' => $inventory->id,
            'type' => InventoryMovementType::OUT->value,
            'quantity' => $orderedQty,
            'reference_type' => 'order',
            'reference_id' => $order->id,
            'created_by' => $this->admin->id,
        ]);

        // Admin progresses fulfillment: processing -> ready_for_pickup -> completed
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.status.update', $order), [
                'status' => OrderStatus::READY_FOR_PICKUP->value,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(OrderStatus::READY_FOR_PICKUP, $order->fresh()->status);

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.status.update', $order), [
                'status' => OrderStatus::COMPLETED->value,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(OrderStatus::COMPLETED, $order->fresh()->status);
    }

    public function test_admin_rejecting_payment_does_not_deduct_stock_and_allows_customer_reupload(): void
    {
        Storage::fake('public');

        $variant = ProductVariant::where('stock', '>=', 10)
            ->whereNotNull('inventory_id')
            ->firstOrFail();
        $inventory = Inventory::findOrFail($variant->inventory_id);

        $initialVariantStock = $variant->stock;
        $initialInventoryStock = $inventory->stock;

        $order = $this->createOrderWithProof($this->customer, $variant, 3);

        $this->actingAs($this->admin)
            ->post(route('admin.orders.payment.reject', $order), [
                'rejection_note' => 'Nominal pada struk transfer kurang dari total tagihan.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::REJECTED, $order->status);
        $this->assertSame(PaymentStatus::REJECTED, $order->latestPayment->status);
        $this->assertSame('Nominal pada struk transfer kurang dari total tagihan.', $order->latestPayment->rejection_note);

        // Zero stock deducted and zero movement logged
        $this->assertSame($initialVariantStock, $variant->fresh()->stock);
        $this->assertSame($initialInventoryStock, $inventory->fresh()->stock);
        $this->assertSame(
            0,
            InventoryMovement::where('reference_type', 'order')
                ->where('reference_id', $order->id)
                ->count()
        );

        // Customer can re-upload valid payment proof
        $newProof = UploadedFile::fake()->image('struk-pelunasan-valid.png', 700, 900);

        $this->actingAs($this->customer)
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => $newProof,
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::WAITING_VERIFICATION, $order->status);
        $this->assertSame(PaymentStatus::PENDING, $order->latestPayment->status);
        $this->assertSame(2, $order->payments()->count());
    }

    public function test_insufficient_stock_during_verification_rolls_back_transaction_cleanly(): void
    {
        Storage::fake('public');

        $variant = ProductVariant::where('stock', '>=', 8)
            ->whereNotNull('inventory_id')
            ->firstOrFail();
        $inventory = Inventory::findOrFail($variant->inventory_id);

        // Customer checks out 5 pcs while stock is >= 8
        $order = $this->createOrderWithProof($this->customer, $variant, 5);

        // Simulate concurrent order depleting stock down to 2 pcs before Admin verifies this order
        $variant->update(['stock' => 2]);
        $inventory->update(['stock' => 2]);

        $this->actingAs($this->admin)
            ->from(route('admin.orders.show', $order))
            ->post(route('admin.orders.payment.verify', $order))
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHasErrors('stock');

        // Verify full transactional rollback: status & stock untouched, no movements created
        $order->refresh();
        $this->assertSame(OrderStatus::WAITING_VERIFICATION, $order->status);
        $this->assertSame(PaymentStatus::PENDING, $order->latestPayment->status);
        $this->assertNull($order->latestPayment->verified_at);
        $this->assertSame(2, $variant->fresh()->stock);
        $this->assertSame(2, $inventory->fresh()->stock);
        $this->assertSame(
            0,
            InventoryMovement::where('reference_type', 'order')
                ->where('reference_id', $order->id)
                ->count()
        );
    }

    public function test_rbac_blocks_staff_and_isolates_customer_orders(): void
    {
        Storage::fake('public');

        $order = $this->createOrderForCustomer($this->customer, 1);

        // Staff receives 403 on customer shopping/checkout/orders AND admin order/inventory routes
        $this->actingAs($this->staff)->get(route('customer.cart.index'))->assertForbidden();
        $this->actingAs($this->staff)->post(route('customer.cart.items.store'), [])->assertForbidden();
        $this->actingAs($this->staff)->get(route('customer.checkout.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('customer.orders.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($this->staff)->post(route('admin.orders.payment.verify', $order))->assertForbidden();

        // Customer receives 403 on admin order verification routes
        $this->actingAs($this->customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($this->customer)->post(route('admin.orders.payment.verify', $order))->assertForbidden();

        // Another customer receives 403 when trying to access or upload payment for first customer's order
        $customerRole = Role::where('name', UserRole::CUSTOMER->value)->firstOrFail();
        $otherCustomer = User::create([
            'role_id' => $customerRole->id,
            'name' => 'Pelanggan Kedua',
            'email' => 'pelanggan2@gresscollection.id',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($otherCustomer)
            ->get(route('customer.orders.show', $order))
            ->assertForbidden();

        $this->actingAs($otherCustomer)
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertForbidden();
    }

    private function createOrderForCustomer(User $customer, int $qty): Order
    {
        $variant = ProductVariant::where('stock', '>=', max(5, $qty))
            ->whereNotNull('inventory_id')
            ->firstOrFail();

        $this->actingAs($customer)->post(route('customer.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => $qty,
        ]);

        $this->actingAs($customer)->post(route('customer.checkout.store'), [
            'delivery_method' => 'pickup',
        ]);

        return Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
    }

    private function createOrderWithProof(User $customer, ProductVariant $variant, int $qty): Order
    {
        $this->actingAs($customer)->post(route('customer.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => $qty,
        ]);

        $proof = UploadedFile::fake()->image('bukti-bayar.jpg', 800, 1000);

        $this->actingAs($customer)->post(route('customer.checkout.store'), [
            'delivery_method' => 'pickup',
            'notes' => 'Ambil langsung sore hari',
            'payment_proof' => $proof,
        ]);

        return Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
    }
}
