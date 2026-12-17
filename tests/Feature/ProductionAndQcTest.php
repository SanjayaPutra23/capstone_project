<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CustomOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use App\Enums\QcResult;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Production;
use App\Models\ProductionCost;
use App\Models\User;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionAndQcTest extends TestCase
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

    public function test_unapproved_or_only_quoted_custom_orders_do_not_appear_in_staff_production_queue(): void
    {
        Storage::fake('public');

        // 1. Pending review custom order
        $pendingOrder = $this->submitCustomOrder('Jaket / Hoodie / Sweater', 20);

        // 2. Quoted custom order (NOT YET approved by customer)
        $quotedOrder = $this->submitCustomOrder('Kaos Custom (Combed 24s / 30s)', 35);
        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $quotedOrder), [
            'estimated_cost' => 3150000,
            'valid_until' => now()->addDays(7)->toDateString(),
            'note' => 'Menunggu persetujuan pelanggan',
        ]);

        $this->assertSame(0, Production::count());
        $this->flushSession();

        $this->actingAs($this->staff)
            ->get(route('staff.dashboard'))
            ->assertOk()
            ->assertDontSee($pendingOrder->order_code)
            ->assertDontSee($quotedOrder->order_code);

        $this->actingAs($this->staff)
            ->get(route('staff.productions.index'))
            ->assertOk()
            ->assertDontSee($pendingOrder->order_code)
            ->assertDontSee($quotedOrder->order_code);
    }

    public function test_approved_custom_order_appears_in_staff_workspace_with_strict_financial_isolation(): void
    {
        Storage::fake('public');

        $production = $this->createApprovedCustomProduction(
            productType: 'Kemeja Seragam PDH / PDL',
            quantity: 25,
            estimatedCost: 4789000
        );

        /** @var CustomOrder $customOrder */
        $customOrder = $production->reference;

        // Seed internal production cost figures to ensure Staff NEVER sees HPP/costs either
        ProductionCost::create([
            'production_id' => $production->id,
            'material_cost' => 1650000,
            'labor_cost' => 875000,
            'other_cost' => 145000,
            'total_cost' => 2670000,
            'note' => 'Biaya internal workshop',
        ]);

        foreach ([
            route('staff.dashboard'),
            route('staff.productions.index'),
            route('staff.productions.show', $production),
        ] as $staffUrl) {
            $response = $this->actingAs($this->staff)->get($staffUrl);

            $response->assertOk();
            $response->assertSee($customOrder->order_code);
            $response->assertSee('Kemeja Seragam PDH / PDL');

            // Strictly ZERO currency symbols, quotation amounts, or HPP/cost figures in Staff HTML
            $response->assertDontSee('Rp ');
            $response->assertDontSee('4.789.000');
            $response->assertDontSee('4789000');
            $response->assertDontSee('2.670.000');
            $response->assertDontSee('2670000');
            $response->assertDontSee('1.650.000');
            $response->assertDontSee('875.000');
        }
    }

    public function test_staff_and_admin_can_progress_production_stages_and_record_audit_logs(): void
    {
        Storage::fake('public');

        $production = $this->createApprovedCustomProduction(
            productType: 'Kaos Custom (Combed 24s / 30s)',
            quantity: 30,
            estimatedCost: 2400000
        );

        $this->assertNull($production->start_date);

        // Admin sets priority & target due date
        $dueDate = now()->addDays(5)->toDateString();
        $this->actingAs($this->admin)
            ->patch(route('admin.productions.stage.update', $production), [
                'status' => ProductionStatus::QUEUED->value,
                'priority' => 'urgent',
                'due_date' => $dueDate,
                'note' => 'Prioritaskan untuk acara akhir pekan komunitas.',
            ])
            ->assertRedirect(route('admin.productions.show', $production));

        $production->refresh();
        $this->assertSame('urgent', $production->priority);
        $this->assertSame($dueDate, $production->due_date?->toDateString());

        // Staff progresses through Cutting -> Printing/Embroidery -> Sewing/Finishing -> QC
        $stages = [
            ProductionStatus::CUTTING->value => 'Pemotongan 30 pcs kain Combed 24s selesai.',
            ProductionStatus::PRINTING_EMBROIDERY->value => 'Sablon plastisol 4 warna depan-belakang selesai.',
            ProductionStatus::SEWING_FINISHING->value => 'Jahit rantai pundak & obras kelim selesai.',
            ProductionStatus::QC->value => 'Seluruh kaos masuk meja pemeriksaan kualitas akhir.',
        ];

        foreach ($stages as $stageValue => $logNote) {
            $this->actingAs($this->staff)
                ->patch(route('staff.productions.stage.update', $production), [
                    'status' => $stageValue,
                    'note' => $logNote,
                ])
                ->assertRedirect(route('staff.productions.show', $production));

            $production->refresh();
            $this->assertSame($stageValue, $production->status->value);
            $this->assertNotNull($production->start_date);

            $this->assertDatabaseHas('production_logs', [
                'production_id' => $production->id,
                'step' => $stageValue,
                'note' => $logNote,
                'updated_by' => $this->staff->id,
            ]);
        }
    }

    public function test_qc_failure_triggers_revision_loop_and_subsequent_passed_qc_completes_production_and_syncs_parent_orders(): void
    {
        Storage::fake('public');

        $production = $this->createApprovedCustomProduction(
            productType: 'Jersey Komunitas / Olahraga',
            quantity: 25,
            estimatedCost: 3000000
        );
        /** @var CustomOrder $customOrder */
        $customOrder = $production->reference;

        // Move to QC stage
        $this->actingAs($this->staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::QC->value,
            'note' => 'Siap inspeksi QC tahap 1.',
        ]);

        // 1. First QC check FAILS (22 passed, 3 failed) -> Production enters `revision`
        $this->actingAs($this->staff)
            ->post(route('staff.productions.qc.store', $production), [
                'passed_qty' => 22,
                'failed_qty' => 3,
                'result' => QcResult::FAILED->value,
                'note' => 'Jahitan kerah pada 3 pcs ukuran XL kurang rapi, perlu jahit ulang.',
            ])
            ->assertRedirect(route('staff.productions.show', $production));

        $production->refresh();
        $customOrder->refresh();

        $this->assertSame(ProductionStatus::REVISION, $production->status);
        $this->assertNull($production->end_date);
        $this->assertSame(CustomOrderStatus::IN_PRODUCTION, $customOrder->status);

        $this->assertDatabaseHas('quality_controls', [
            'production_id' => $production->id,
            'passed_qty' => 22,
            'failed_qty' => 3,
            'result' => QcResult::FAILED->value,
            'checked_by' => $this->staff->id,
        ]);

        $this->assertDatabaseHas('production_logs', [
            'production_id' => $production->id,
            'step' => ProductionStatus::REVISION->value,
            'updated_by' => $this->staff->id,
        ]);

        // 2. Staff performs rework (`sewing_finishing` -> `qc`)
        $this->actingAs($this->staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::SEWING_FINISHING->value,
            'note' => 'Perbaikan jahitan kerah pada 3 pcs ukuran XL.',
        ]);

        $this->actingAs($this->staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::QC->value,
            'note' => 'Pengajuan QC ulang pasca perbaikan.',
        ]);

        // 3. Second QC check PASSES (25 passed, 0 failed) -> Production `completed` + CustomOrder `completed`
        $this->actingAs($this->staff)
            ->post(route('staff.productions.qc.store', $production), [
                'passed_qty' => 25,
                'failed_qty' => 0,
                'result' => QcResult::PASSED->value,
                'note' => 'Seluruh 25 pcs jersey rapi dan lolos standar QC Gress Collection.',
            ])
            ->assertRedirect(route('staff.productions.show', $production));

        $production->refresh();
        $customOrder->refresh();

        $this->assertSame(ProductionStatus::COMPLETED, $production->status);
        $this->assertNotNull($production->end_date);
        $this->assertSame(CustomOrderStatus::COMPLETED, $customOrder->status);
        $this->assertSame(2, $production->qualityControls()->count());

        $this->assertDatabaseHas('production_logs', [
            'production_id' => $production->id,
            'step' => ProductionStatus::COMPLETED->value,
            'updated_by' => $this->staff->id,
        ]);

        // 4. Verify ready-stock Order reference sync (`processing` -> `ready_for_pickup` upon Passed QC)
        $readyOrder = Order::create([
            'user_id' => $this->customer->id,
            'order_code' => 'ORD-20261217-TEST1',
            'type' => OrderType::READY_STOCK,
            'delivery_method' => 'pickup',
            'total_amount' => 350000,
            'status' => OrderStatus::PROCESSING,
        ]);

        $orderProduction = Production::create([
            'reference_type' => ProductionReferenceType::ORDER->value,
            'reference_id' => $readyOrder->id,
            'priority' => 'normal',
            'status' => ProductionStatus::QC->value,
        ]);

        $this->actingAs($this->staff)
            ->post(route('staff.productions.qc.store', $orderProduction), [
                'passed_qty' => 4,
                'failed_qty' => 0,
                'result' => QcResult::PASSED->value,
                'note' => 'Finishing & pengepakan pesanan ready stock lolos QC.',
            ])
            ->assertRedirect(route('staff.productions.show', $orderProduction));

        $this->assertSame(OrderStatus::READY_FOR_PICKUP, $readyOrder->fresh()->status);
    }

    public function test_customer_can_track_production_and_qc_status_while_rbac_blocks_unauthorized_roles(): void
    {
        Storage::fake('public');

        $production = $this->createApprovedCustomProduction(
            productType: 'Polo Shirt / Kerah Custom',
            quantity: 20,
            estimatedCost: 2100000
        );
        /** @var CustomOrder $customOrder */
        $customOrder = $production->reference;

        // Seed internal workshop cost (must NOT leak to Customer Portal either)
        ProductionCost::create([
            'production_id' => $production->id,
            'material_cost' => 987000,
            'labor_cost' => 432000,
            'other_cost' => 50000,
            'total_cost' => 1469000,
        ]);

        $this->actingAs($this->staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::PRINTING_EMBROIDERY->value,
            'note' => 'Proses bordir komputer logo dada sedang berjalan.',
        ]);

        $this->actingAs($this->staff)->post(route('staff.productions.qc.store', $production), [
            'passed_qty' => 20,
            'failed_qty' => 0,
            'result' => QcResult::PASSED->value,
            'note' => 'Bordir presisi dan bersih dari sisa benang.',
        ]);

        // Customer views real-time tracking on Dashboard & Custom Order detail without internal costs
        $this->actingAs($this->customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee($customOrder->order_code)
            ->assertSee('Lolos QC');

        $this->actingAs($this->customer)
            ->get(route('customer.custom-orders.show', $customOrder))
            ->assertOk()
            ->assertSee('Pelacakan Produksi & QC Workshop')
            ->assertSee('Lolos Pemeriksaan:')
            ->assertSee('Bordir presisi dan bersih dari sisa benang.')
            ->assertDontSee('1.469.000')
            ->assertDontSee('1469000');

        // RBAC enforcement: Customer blocked (403) from Staff & Admin production endpoints
        $this->actingAs($this->customer)->get(route('staff.productions.index'))->assertForbidden();
        $this->actingAs($this->customer)->get(route('staff.productions.show', $production))->assertForbidden();
        $this->actingAs($this->customer)->patch(route('staff.productions.stage.update', $production), [])->assertForbidden();
        $this->actingAs($this->customer)->post(route('staff.productions.qc.store', $production), [])->assertForbidden();
        $this->actingAs($this->customer)->get(route('admin.productions.index'))->assertForbidden();

        // RBAC enforcement: Staff blocked (403) from Admin production monitoring endpoints
        $this->actingAs($this->staff)->get(route('admin.productions.index'))->assertForbidden();
        $this->actingAs($this->staff)->get(route('admin.productions.show', $production))->assertForbidden();
        $this->actingAs($this->staff)->patch(route('admin.productions.stage.update', $production), [])->assertForbidden();

        // Guest redirected to login
        auth()->logout();
        $this->get(route('staff.productions.index'))->assertRedirect(route('login'));
        $this->get(route('admin.productions.index'))->assertRedirect(route('login'));
    }

    private function submitCustomOrder(string $productType, int $qty): CustomOrder
    {
        $file = UploadedFile::fake()->image('mockup-produksi.png', 800, 800);

        $this->actingAs($this->customer)->post(route('customer.custom-orders.store'), [
            'product_type' => $productType,
            'color' => 'Navy Gelap',
            'size_breakdown' => [
                'L' => $qty,
            ],
            'printing_type' => 'Bordir Komputer Presisi',
            'quantity' => $qty,
            'specification' => 'Spesifikasi standar produksi seragam workshop Gress Collection.',
            'design_files' => [$file],
        ]);

        return CustomOrder::where('user_id', $this->customer->id)->latest('id')->firstOrFail();
    }

    private function createApprovedCustomProduction(string $productType, int $quantity, float $estimatedCost): Production
    {
        $customOrder = $this->submitCustomOrder($productType, $quantity);

        $this->actingAs($this->admin)->post(route('admin.custom-orders.quotation.send', $customOrder), [
            'estimated_cost' => $estimatedCost,
            'valid_until' => now()->addDays(7)->toDateString(),
            'note' => 'Estimasi resmi Gress Collection',
        ]);

        $this->actingAs($this->customer)->post(route('customer.custom-orders.quotation.respond', $customOrder), [
            'decision' => 'approve',
        ]);
        $this->flushSession();

        return Production::with('reference')->latest('id')->firstOrFail();
    }
}
