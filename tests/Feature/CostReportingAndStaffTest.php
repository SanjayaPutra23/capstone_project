<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryCategory;
use App\Enums\UserRole;
use App\Models\CustomOrder;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Production;
use App\Models\ProductionCost;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CostReportingAndStaffTest extends TestCase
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

    public function test_admin_can_create_and_update_production_cost_with_server_side_total_calculation(): void
    {
        Storage::fake('public');

        $production = $this->createApprovedCustomProduction('Kaos Custom (Combed 24s / 30s)', 30, 2750000);

        // Index lists production with "Belum dicatat" before cost entry
        $this->actingAs($this->admin)
            ->get(route('admin.costs.index'))
            ->assertOk()
            ->assertSee('Belum dicatat');

        // Create ProductionCost while passing a forged `total_cost` -> server MUST compute exact sum
        $this->actingAs($this->admin)
            ->post(route('admin.costs.store', $production), [
                'material_cost' => 1150000,
                'labor_cost' => 450000,
                'other_cost' => 125000,
                'total_cost' => 10, // Forged client value; must be ignored
                'note' => 'Kain Combed 24s 8kg + sablon plastisol 4 warna + listrik curing.',
            ])
            ->assertRedirect(route('admin.costs.index'));

        $cost = ProductionCost::where('production_id', $production->id)->firstOrFail();
        $this->assertEquals(1150000.00, (float) $cost->material_cost);
        $this->assertEquals(450000.00, (float) $cost->labor_cost);
        $this->assertEquals(125000.00, (float) $cost->other_cost);
        $this->assertEquals(1725000.00, (float) $cost->total_cost);

        // Update ProductionCost -> updates existing single record atomically (no duplicate rows)
        $this->actingAs($this->admin)
            ->put(route('admin.costs.update', $production), [
                'material_cost' => 1200000,
                'labor_cost' => 500000,
                'other_cost' => 150000,
                'total_cost' => 99999999,
                'note' => 'Penyesuaian tambahan plastik kemasan satuan.',
            ])
            ->assertRedirect(route('admin.costs.index'));

        $this->assertSame(1, ProductionCost::where('production_id', $production->id)->count());
        $cost->refresh();
        $this->assertEquals(1850000.00, (float) $cost->total_cost);

        // Admin production detail page also displays the linked HPP breakdown
        $this->actingAs($this->admin)
            ->get(route('admin.productions.show', $production))
            ->assertOk()
            ->assertSee('1.850.000');
    }

    public function test_admin_can_create_update_and_delete_staff_accounts_and_cannot_delete_non_staff(): void
    {
        // 1. Create new staff account
        $this->actingAs($this->admin)
            ->post(route('admin.staff.store'), [
                'name' => 'Hendra Operator Sablon',
                'email' => 'hendra.sablon@gresscollection.id',
                'password' => 'workshop123',
                'password_confirmation' => 'workshop123',
                'phone' => '081299887766',
                'address' => 'Desa Wanakaya, Gunungjati, Cirebon',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $newStaff = User::with('role')->where('email', 'hendra.sablon@gresscollection.id')->firstOrFail();
        $this->assertTrue($newStaff->isStaff());
        $this->assertSame(UserRole::STAFF, $newStaff->role->name);
        $this->assertTrue(Hash::check('workshop123', $newStaff->password));

        // 2. Update staff details & reset password
        $this->actingAs($this->admin)
            ->put(route('admin.staff.update', $newStaff), [
                'name' => 'Hendra Kepala Meja Sablon',
                'email' => 'hendra.sablon@gresscollection.id',
                'password' => 'newpass456',
                'password_confirmation' => 'newpass456',
                'phone' => '081200001111',
                'address' => 'Jl. Sunan Gunung Jati, Cirebon',
            ])
            ->assertRedirect(route('admin.staff.index'));

        $newStaff->refresh();
        $this->assertSame('Hendra Kepala Meja Sablon', $newStaff->name);
        $this->assertTrue(Hash::check('newpass456', $newStaff->password));

        // 3. Cannot edit, update, or delete Admin or Customer accounts via Staff endpoint
        $this->actingAs($this->admin)->get(route('admin.staff.edit', $this->admin))->assertForbidden();
        $this->actingAs($this->admin)->put(route('admin.staff.update', $this->customer), [
            'name' => 'Tamper Customer',
            'email' => $this->customer->email,
        ])->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $this->admin))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.staff.destroy', $this->customer))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
        $this->assertDatabaseHas('users', ['id' => $this->customer->id]);

        // 4. Delete created staff account cleanly
        $this->actingAs($this->admin)
            ->delete(route('admin.staff.destroy', $newStaff))
            ->assertRedirect(route('admin.staff.index'));

        $this->assertDatabaseMissing('users', ['id' => $newStaff->id]);
    }

    public function test_admin_executive_dashboard_displays_accurate_kpis_sales_chart_and_low_stock_alerts(): void
    {
        Storage::fake('public');

        // Create 1 verified ready-stock order + 1 approved custom order + 1 extra low-stock inventory
        $verifiedOrder = $this->createVerifiedReadyStockOrder(qty: 3);
        $production = $this->createApprovedCustomProduction('Jaket / Hoodie / Sweater', 20, 3200000);

        $this->actingAs($this->admin)->post(route('admin.costs.store', $production), [
            'material_cost' => 1400000,
            'labor_cost' => 500000,
            'other_cost' => 100000,
        ]);

        Inventory::create([
            'name' => 'Obat Afdruk Emulsi Photopolymer',
            'category' => InventoryCategory::BAHAN_SABLON->value,
            'unit' => 'botol',
            'stock' => 1,
            'min_stock' => 4,
            'price' => 75000,
        ]);

        $expectedTotalSales = (float) $verifiedOrder->total_amount + 3200000.0;
        $expectedLowStockCount = Inventory::lowStock()->count();

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Total Penjualan');
        $response->assertSee(number_format($expectedTotalSales, 0, ',', '.'));
        $response->assertSee('Grafik Tren Penjualan');
        $response->assertSee('data-sales-chart', false);
        $response->assertSee('Peringatan Stok Menipis');
        $response->assertSee((string) $expectedLowStockCount);
    }

    public function test_business_report_calculates_verified_revenue_costs_estimated_profit_snapshots_and_exports_csv_and_pdf(): void
    {
        Storage::fake('public');

        // A. Valid revenue #1: Verified Ready-Stock Order
        $verifiedOrder = $this->createVerifiedReadyStockOrder(qty: 4);
        $readyRevenue = (float) $verifiedOrder->total_amount;
        $soldProductName = $verifiedOrder->items()->firstOrFail()->variant->product->name;

        // B. Invalid/unverified Ready-Stock Order (pending_payment — MUST NOT count in revenue!)
        $this->createUnverifiedReadyStockOrder(qty: 5);

        // C. Valid revenue #2: Approved Custom Order (Rp 2.500.000)
        $approvedProduction = $this->createApprovedCustomProduction('Kemeja Seragam PDH / PDL', 25, 2500000);

        // D. Unapproved Custom Order (Quoted Rp 4.900.000, NOT approved — MUST NOT count in revenue!)
        $unapprovedCustom = $this->submitCustomOrder('Jersey Komunitas / Olahraga', 40);
        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $unapprovedCustom), [
            'estimated_cost' => 4900000,
            'valid_until' => now()->addDays(7)->toDateString(),
        ]);

        // E. Record Production Cost on the approved production (900.000 + 350.000 + 50.000 = Rp 1.300.000)
        $this->actingAs($this->admin)->post(route('admin.costs.store', $approvedProduction), [
            'material_cost' => 900000,
            'labor_cost' => 350000,
            'other_cost' => 50000,
        ]);

        $expectedTotalSales = round($readyRevenue + 2500000.0, 2);
        $expectedTotalCost = 1300000.0;
        $expectedProfit = round($expectedTotalSales - $expectedTotalCost, 2);

        $periodStart = now()->startOfMonth()->toDateString();
        $periodEnd = now()->endOfMonth()->toDateString();

        // 1. Report web page displays accurate figures, top product, and top custom category
        $reportPage = $this->actingAs($this->admin)->get(route('admin.reports.index', [
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ]));

        $reportPage->assertOk();
        $reportPage->assertSee('Estimasi Keuntungan');
        $reportPage->assertSee(number_format($expectedTotalSales, 0, ',', '.'));
        $reportPage->assertSee(number_format($expectedTotalCost, 0, ',', '.'));
        $reportPage->assertSee(number_format($expectedProfit, 0, ',', '.'));
        $reportPage->assertSee($soldProductName);
        $reportPage->assertSee('Kemeja Seragam PDH / PDL');
        $reportPage->assertDontSee('4.900.000');

        // 2. Save Report Snapshot into `reports` table
        $this->actingAs($this->admin)
            ->post(route('admin.reports.snapshots.store'), [
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ])
            ->assertRedirect(route('admin.reports.index', [
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ]));

        $snapshot = Report::latest('id')->firstOrFail();
        $this->assertEquals($expectedTotalSales, (float) $snapshot->total_sales);
        $this->assertEquals($expectedTotalCost, (float) $snapshot->total_production_cost);
        $this->assertEquals($expectedProfit, (float) $snapshot->estimated_profit);
        $this->assertSame($this->admin->id, $snapshot->generated_by);

        // 3. Export CSV (`text/csv`) with UTF-8 BOM
        $csvResponse = $this->actingAs($this->admin)->get(route('admin.reports.export.csv', [
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ]));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('Estimasi Keuntungan', $csvContent);
        $this->assertStringContainsString(number_format($expectedProfit, 2, '.', ''), $csvContent);
        $this->assertStringContainsString($soldProductName, $csvContent);

        // 4. Export PDF (`application/pdf`)
        $pdfResponse = $this->actingAs($this->admin)->get(route('admin.reports.export.pdf', [
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ]));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());
    }

    public function test_rbac_blocks_staff_and_customers_from_costs_reports_and_staff_management(): void
    {
        Storage::fake('public');
        $production = $this->createApprovedCustomProduction('Kaos Custom (Combed 24s / 30s)', 12, 1200000);

        foreach ([$this->staff, $this->customer] as $nonAdmin) {
            // Production Cost endpoints
            $this->actingAs($nonAdmin)->get(route('admin.costs.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.costs.edit', $production))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.costs.store', $production), [])->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('admin.costs.update', $production), [])->assertForbidden();

            // Business Report & Export endpoints
            $this->actingAs($nonAdmin)->get(route('admin.reports.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.reports.snapshots.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.reports.export.csv'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.reports.export.pdf'))->assertForbidden();

            // Staff Account Management endpoints
            $this->actingAs($nonAdmin)->get(route('admin.staff.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.staff.create'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.staff.store'), [])->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.staff.destroy', $this->staff))->assertForbidden();
        }
    }

    private function createVerifiedReadyStockOrder(int $qty): Order
    {
        $variant = ProductVariant::with('product')
            ->where('stock', '>=', max(10, $qty))
            ->whereNotNull('inventory_id')
            ->firstOrFail();

        $this->actingAs($this->customer)->post(route('customer.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => $qty,
        ]);

        $proof = UploadedFile::fake()->image('bukti-bayar-valid.jpg', 700, 900);

        $this->actingAs($this->customer)->post(route('customer.checkout.store'), [
            'delivery_method' => 'pickup',
            'payment_proof' => $proof,
        ]);

        $order = Order::where('user_id', $this->customer->id)->latest('id')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.orders.payment.verify', $order));

        return $order->fresh(['items.variant.product']);
    }

    private function createUnverifiedReadyStockOrder(int $qty): Order
    {
        $variant = ProductVariant::where('stock', '>=', max(10, $qty))
            ->whereNotNull('inventory_id')
            ->firstOrFail();

        $this->actingAs($this->customer)->post(route('customer.cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => $qty,
        ]);

        $this->actingAs($this->customer)->post(route('customer.checkout.store'), [
            'delivery_method' => 'pickup',
        ]);

        return Order::where('user_id', $this->customer->id)->latest('id')->firstOrFail();
    }

    private function submitCustomOrder(string $productType, int $qty): CustomOrder
    {
        $design = UploadedFile::fake()->image('desain-laporan.png', 800, 800);

        $this->actingAs($this->customer)->post(route('customer.custom-orders.store'), [
            'product_type' => $productType,
            'color' => 'Hitam Pekat',
            'size_breakdown' => ['L' => $qty],
            'printing_type' => 'Sablon Plastisol Manual',
            'quantity' => $qty,
            'specification' => 'Spesifikasi pengujian laporan bisnis dan biaya produksi.',
            'design_files' => [$design],
        ]);

        return CustomOrder::where('user_id', $this->customer->id)->latest('id')->firstOrFail();
    }

    private function createApprovedCustomProduction(string $productType, int $qty, float $estimatedCost): Production
    {
        $customOrder = $this->submitCustomOrder($productType, $qty);

        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $customOrder), [
            'estimated_cost' => $estimatedCost,
            'valid_until' => now()->addDays(7)->toDateString(),
            'note' => 'Quotation resmi pengujian',
        ]);

        $this->actingAs($this->customer)->post(route('customer.custom-orders.quotation.respond', $customOrder), [
            'decision' => 'approve',
        ]);

        return Production::with('reference')->latest('id')->firstOrFail();
    }
}
