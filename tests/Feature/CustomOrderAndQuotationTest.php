<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CustomOrderStatus;
use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use App\Enums\QuotationStatus;
use App\Enums\UserRole;
use App\Models\CustomOrder;
use App\Models\Production;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\User;
use App\Services\CustomOrderService;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CustomOrderAndQuotationTest extends TestCase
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
            CompanyProfileSeeder::class,
            CatalogAndInventorySeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@gresscollection.id')->firstOrFail();
        $this->staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();
        $this->customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();
    }

    public function test_customer_can_submit_custom_order_with_valid_design_files_and_invalid_uploads_are_rejected(): void
    {
        Storage::fake('public');

        // 1. Invalid file extension (.exe) is rejected
        $invalidExe = UploadedFile::fake()->create('malware.exe', 150, 'application/x-msdownload');

        $this->actingAs($this->customer)
            ->from(route('customer.custom-orders.create'))
            ->post(route('customer.custom-orders.store'), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Hitam Jet Black',
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 24,
                'specification' => 'Sablon dada kiri logo 8cm dan punggung ukuran A3 full 4 warna.',
                'design_files' => [$invalidExe],
            ])
            ->assertRedirect(route('customer.custom-orders.create'))
            ->assertSessionHasErrors('design_files.0');

        // 2. Oversized file (> 10240 KB = 10 MB) is rejected
        $oversizedPdf = UploadedFile::fake()->create('desain-terlalu-besar.pdf', 11000, 'application/pdf');

        $this->actingAs($this->customer)
            ->from(route('customer.custom-orders.create'))
            ->post(route('customer.custom-orders.store'), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Hitam Jet Black',
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 24,
                'specification' => 'Sablon dada kiri logo 8cm dan punggung ukuran A3 full 4 warna.',
                'design_files' => [$oversizedPdf],
            ])
            ->assertRedirect(route('customer.custom-orders.create'))
            ->assertSessionHasErrors('design_files.0');

        $this->assertSame(0, CustomOrder::count());

        // 3. Valid submission with structured size breakdown and JPG + PDF design files
        $frontMockup = UploadedFile::fake()->image('mockup-depan.png', 1000, 1200);
        $vectorSpecPdf = UploadedFile::fake()->create('artwork-belakang.pdf', 2048, 'application/pdf');

        $response = $this->actingAs($this->customer)
            ->post(route('customer.custom-orders.store'), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Navy Dongker',
                'size_breakdown' => [
                    'S' => 4,
                    'M' => 10,
                    'L' => 12,
                    'XL' => 4,
                    'XXL' => 0,
                ],
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 0, // auto-calculated from size_breakdown = 30
                'specification' => 'Bahan Cotton Combed 24s Navy, sablon plastisol 3 warna depan & belakang.',
                'design_files' => [$frontMockup, $vectorSpecPdf],
            ]);

        $customOrder = CustomOrder::with('files')->firstOrFail();
        $response->assertRedirect(route('customer.custom-orders.show', $customOrder));

        $this->assertStringStartsWith('CST-', $customOrder->order_code);
        $this->assertSame(CustomOrderStatus::PENDING_REVIEW, $customOrder->status);
        $this->assertSame(30, $customOrder->quantity);
        $this->assertEquals(['S' => 4, 'M' => 10, 'L' => 12, 'XL' => 4], $customOrder->size_breakdown);
        $this->assertCount(2, $customOrder->files);

        foreach ($customOrder->files as $storedFile) {
            Storage::disk('public')->assertExists($storedFile->file_path);
        }
    }

    public function test_admin_can_request_revision_and_customer_can_update_specification_and_reupload_design(): void
    {
        Storage::fake('public');

        $customOrder = $this->submitSampleCustomOrder($this->customer);

        // Admin requests revision
        $this->actingAs($this->admin)
            ->post(route('admin.custom-orders.request-revision', $customOrder), [
                'admin_revision_note' => 'Resolusi logo depan masih pecah, mohon unggah ulang file PNG/PDF minimal 300 DPI.',
            ])
            ->assertRedirect(route('admin.custom-orders.show', $customOrder));

        $customOrder->refresh();
        $this->assertSame(CustomOrderStatus::NEEDS_REVISION, $customOrder->status);
        $this->assertStringContainsString('300 DPI', (string) $customOrder->admin_revision_note);

        // Customer revises specification, updates size breakdown, and uploads high-res design file
        $revisedFile = UploadedFile::fake()->image('logo-depan-300dpi.jpg', 1600, 1600);

        $this->actingAs($this->customer)
            ->put(route('customer.custom-orders.revise', $customOrder), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Hitam Pekat',
                'size_breakdown' => [
                    'M' => 15,
                    'L' => 15,
                    'XL' => 6,
                ],
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 36,
                'specification' => 'Revisi: kuota ditambah menjadi 36 pcs dan lampiran logo 300 DPI telah diunggah.',
                'design_files' => [$revisedFile],
            ])
            ->assertRedirect(route('customer.custom-orders.show', $customOrder));

        $customOrder->refresh();
        $this->assertSame(CustomOrderStatus::PENDING_REVIEW, $customOrder->status);
        $this->assertSame(36, $customOrder->quantity);
        $this->assertSame(2, $customOrder->files()->count());
        $this->assertDatabaseHas('custom_order_files', [
            'custom_order_id' => $customOrder->id,
            'file_name' => 'logo-depan-300dpi.jpg',
        ]);
    }

    public function test_quotation_approval_triggers_strict_verification_gate_into_production_queue(): void
    {
        Storage::fake('public');

        $customOrder = $this->submitSampleCustomOrder($this->customer);

        // Admin reviews and sends official Quotation
        $validUntil = now()->addDays(7)->toDateString();

        $this->actingAs($this->admin)
            ->post(route('admin.custom-orders.quotation.send', $customOrder), [
                'estimated_cost' => 2250000,
                'valid_until' => $validUntil,
                'note' => 'Sudah termasuk bahan Combed 24s grade A, sablon plastisol 3 warna, dan kemas plastik satuan.',
            ])
            ->assertRedirect(route('admin.custom-orders.show', $customOrder));

        $customOrder->refresh();
        $this->assertSame(CustomOrderStatus::QUOTED, $customOrder->status);
        $this->assertNotNull($customOrder->latestQuotation);
        $this->assertSame(QuotationStatus::SENT, $customOrder->latestQuotation->status);
        $this->assertEquals(2250000.0, (float) $customOrder->latestQuotation->estimated_cost);

        // Before Customer approves, Production table MUST STILL BE EMPTY for this custom order
        $this->assertSame(0, Production::count());

        // Customer explicitly approves the quotation -> Verification Gate passes!
        $this->actingAs($this->customer)
            ->post(route('customer.custom-orders.quotation.respond', $customOrder), [
                'decision' => 'approve',
            ])
            ->assertRedirect(route('customer.custom-orders.show', $customOrder));

        $customOrder->refresh();
        $quotation = $customOrder->latestQuotation;

        $this->assertSame(CustomOrderStatus::IN_PRODUCTION, $customOrder->status);
        $this->assertNotNull($quotation);
        $this->assertSame(QuotationStatus::APPROVED, $quotation->status);
        $this->assertNotNull($quotation->approved_at);

        // Production record & initial ProductionLog record created atomically without duplicates
        $this->assertSame(1, Production::count());
        $production = Production::firstOrFail();

        $this->assertSame(ProductionReferenceType::CUSTOM_ORDER, $production->reference_type);
        $this->assertSame($customOrder->id, $production->reference_id);
        $this->assertSame(ProductionStatus::QUEUED, $production->status);

        $this->assertDatabaseHas('production_logs', [
            'production_id' => $production->id,
            'step' => ProductionStatus::QUEUED->value,
            'updated_by' => $this->customer->id,
        ]);
    }

    public function test_verification_gate_blocks_unquoted_or_expired_or_rejected_orders_from_entering_production(): void
    {
        Storage::fake('public');

        $unquotedOrder = $this->submitSampleCustomOrder($this->customer);

        // 1. Customer CANNOT approve an order that has not been quoted by Admin (Policy returns 403)
        $this->actingAs($this->customer)
            ->post(route('customer.custom-orders.quotation.respond', $unquotedOrder), [
                'decision' => 'approve',
            ])
            ->assertForbidden();

        // Direct service invocation also enforces the Verification Gate
        $service = app(CustomOrderService::class);
        try {
            $service->approveQuotation($unquotedOrder, $this->customer);
            $this->fail('Expected ValidationException when approving unquoted custom order.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quotation', $e->errors());
        }

        $this->assertSame(CustomOrderStatus::PENDING_REVIEW, $unquotedOrder->fresh()->status);
        $this->assertSame(0, Production::count());

        // 2. Expired quotation CANNOT be approved and transitions quotation status to `expired`
        $expiredOrder = $this->submitSampleCustomOrder($this->customer);
        $expiredQuotation = Quotation::create([
            'custom_order_id' => $expiredOrder->id,
            'estimated_cost' => 1800000,
            'note' => 'Penawaran lama',
            'status' => QuotationStatus::SENT,
            'valid_until' => now()->subDay()->toDateString(),
        ]);
        $expiredOrder->update(['status' => CustomOrderStatus::QUOTED]);

        $this->actingAs($this->customer)
            ->from(route('customer.custom-orders.show', $expiredOrder))
            ->post(route('customer.custom-orders.quotation.respond', $expiredOrder), [
                'decision' => 'approve',
            ])
            ->assertRedirect(route('customer.custom-orders.show', $expiredOrder))
            ->assertSessionHasErrors('quotation');

        $this->assertSame(QuotationStatus::EXPIRED, $expiredQuotation->fresh()->status);
        $this->assertNotSame(CustomOrderStatus::IN_PRODUCTION, $expiredOrder->fresh()->status);
        $this->assertSame(0, Production::count());

        // 3. Declining quotation marks custom order cancelled with zero production entries
        $declinedOrder = $this->submitSampleCustomOrder($this->customer);
        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $declinedOrder), [
            'estimated_cost' => 3100000,
            'valid_until' => now()->addDays(5)->toDateString(),
        ]);

        $this->actingAs($this->customer)
            ->post(route('customer.custom-orders.quotation.respond', $declinedOrder), [
                'decision' => 'reject',
                'customer_note' => 'Anggaran komunitas belum mencukupi.',
            ])
            ->assertRedirect(route('customer.custom-orders.show', $declinedOrder));

        $this->assertSame(CustomOrderStatus::CANCELLED, $declinedOrder->fresh()->status);
        $this->assertSame(QuotationStatus::REJECTED, $declinedOrder->fresh()->latestQuotation->status);
        $this->assertSame(0, Production::count());
    }

    public function test_rbac_and_ownership_protect_custom_orders_quotations_and_design_files(): void
    {
        Storage::fake('public');

        $customOrder = $this->submitSampleCustomOrder($this->customer);
        $designFile = $customOrder->files()->firstOrFail();

        // Guest redirects to /login when attempting to submit
        auth()->logout();
        $this->post(route('customer.custom-orders.store'), [])->assertRedirect(route('login'));

        // Another customer gets 403 on viewing, revising, approving, or downloading someone else's design file
        $customerRole = Role::where('name', UserRole::CUSTOMER->value)->firstOrFail();
        $otherCustomer = User::create([
            'role_id' => $customerRole->id,
            'name' => 'Pelanggan Lain',
            'email' => 'lain@gresscollection.id',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($otherCustomer)->get(route('customer.custom-orders.show', $customOrder))->assertForbidden();
        $this->actingAs($otherCustomer)->put(route('customer.custom-orders.revise', $customOrder), [])->assertForbidden();
        $this->actingAs($otherCustomer)->get(route('custom-order-files.show', $designFile))->assertForbidden();
        $this->actingAs($otherCustomer)->get(route('custom-order-files.download', $designFile))->assertForbidden();

        // Staff gets 403 on all customer & admin custom-order endpoints, and on unapproved design files
        $this->actingAs($this->staff)->get(route('customer.custom-orders.index'))->assertForbidden();
        $this->actingAs($this->staff)->post(route('customer.custom-orders.store'), [])->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.custom-orders.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.custom-orders.show', $customOrder))->assertForbidden();
        $this->actingAs($this->staff)->post(route('admin.custom-orders.quotation.send', $customOrder), [])->assertForbidden();
        $this->actingAs($this->staff)->get(route('custom-order-files.show', $designFile))->assertForbidden();

        // Customer & Admin CAN view/download the file legitimately
        $this->actingAs($this->customer)->get(route('custom-order-files.show', $designFile))->assertOk();
        $this->actingAs($this->admin)->get(route('custom-order-files.download', $designFile))->assertOk();

        // Once the order passes Verification Gate into `in_production`, Production Staff may view the design file
        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $customOrder), [
            'estimated_cost' => 1950000,
            'valid_until' => now()->addDays(5)->toDateString(),
        ]);
        $this->actingAs($this->customer)->post(route('customer.custom-orders.quotation.respond', $customOrder), [
            'decision' => 'approve',
        ]);

        $this->actingAs($this->staff)->get(route('custom-order-files.show', $designFile))->assertOk();
    }

    private function submitSampleCustomOrder(User $customer): CustomOrder
    {
        $design = UploadedFile::fake()->image('desain-seragam.png', 900, 900);

        $this->actingAs($customer)->post(route('customer.custom-orders.store'), [
            'product_type' => 'Kemeja Seragam PDH / PDL',
            'color' => 'Krem Khaki',
            'size_breakdown' => [
                'M' => 10,
                'L' => 10,
                'XL' => 5,
            ],
            'printing_type' => 'Bordir Komputer Presisi',
            'quantity' => 25,
            'specification' => 'Bahan American Drill, bordir komputer logo dada kiri, nama dada kanan, dan bendera lengan.',
            'design_files' => [$design],
        ]);

        return CustomOrder::where('user_id', $customer->id)->latest('id')->firstOrFail();
    }
}
