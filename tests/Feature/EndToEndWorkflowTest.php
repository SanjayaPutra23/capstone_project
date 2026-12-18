<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CustomOrderStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductionStatus;
use App\Enums\QcResult;
use App\Enums\QuotationStatus;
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
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            CompanyProfileSeeder::class,
            CatalogAndInventorySeeder::class,
        ]);
    }

    public function test_complete_end_to_end_business_lifecycle_across_all_three_roles(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@gresscollection.id')->firstOrFail();
        $staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();

        // 1. Public Company Profile & New Customer Registration
        $this->get(route('home'))->assertOk()->assertSee('GRESS COLLECTION');
        $this->get(route('public.products'))->assertOk();

        $this->post(route('register.store'), [
            'name' => 'Rizky Pratama Komunitas Cirebon',
            'email' => 'rizky.e2e@cirebon.id',
            'phone' => '081322334455',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $customer = User::where('email', 'rizky.e2e@cirebon.id')->firstOrFail();
        $this->assertTrue($customer->isCustomer());

        // 2. Ready-Stock Flow: Cart -> Checkout -> Payment Proof -> Atomic Verification & Stock Deduction
        $variant = ProductVariant::with('product')
            ->where('stock', '>=', 10)
            ->whereNotNull('inventory_id')
            ->firstOrFail();
        $inventory = Inventory::findOrFail($variant->inventory_id);

        $initialVariantStock = $variant->stock;
        $initialInventoryStock = $inventory->stock;
        $readyQty = 3;

        $this->actingAs($customer)
            ->post(route('customer.cart.items.store'), [
                'variant_id' => $variant->id,
                'quantity' => $readyQty,
            ])
            ->assertRedirect(route('customer.cart.index'));

        $this->actingAs($customer)
            ->post(route('customer.checkout.store'), [
                'delivery_method' => 'delivery',
                'shipping_address' => 'Jl. Siliwangi No. 45, Kejaksan, Kota Cirebon',
                'notes' => 'Kirim jam kerja kantor',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame(OrderStatus::PENDING_PAYMENT, $order->status);

        $paymentProof = UploadedFile::fake()->image('bukti-transfer-e2e.jpg', 800, 1000);
        $this->actingAs($customer)
            ->post(route('customer.orders.payment.upload', $order), [
                'proof' => $paymentProof,
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertSame(OrderStatus::WAITING_VERIFICATION, $order->fresh()->status);

        // Admin verifies payment -> atomic stock deduction + movement log
        $this->actingAs($admin)
            ->post(route('admin.orders.payment.verify', $order))
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::PROCESSING, $order->status);
        $this->assertSame(PaymentStatus::VERIFIED, $order->latestPayment->status);
        $this->assertSame($initialVariantStock - $readyQty, $variant->fresh()->stock);
        $this->assertSame($initialInventoryStock - $readyQty, $inventory->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', [
            'inventory_id' => $inventory->id,
            'type' => InventoryMovementType::OUT->value,
            'quantity' => $readyQty,
            'reference_type' => 'order',
            'reference_id' => $order->id,
        ]);

        // Admin completes ready-stock order fulfillment
        $this->actingAs($admin)->patch(route('admin.orders.status.update', $order), [
            'status' => OrderStatus::READY_FOR_PICKUP->value,
        ]);
        $this->actingAs($admin)->patch(route('admin.orders.status.update', $order), [
            'status' => OrderStatus::COMPLETED->value,
        ]);
        $this->assertSame(OrderStatus::COMPLETED, $order->fresh()->status);

        // 3. Custom Order Flow: Submission -> Admin Revision Request -> Customer Revision -> Quotation -> Verification Gate
        $initialDesign = UploadedFile::fake()->image('desain-awal.png', 900, 900);

        $this->actingAs($customer)
            ->post(route('customer.custom-orders.store'), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Navy Dongker',
                'size_breakdown' => ['M' => 10, 'L' => 15, 'XL' => 5],
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 30,
                'specification' => 'Sablon logo dada kiri 8cm dan punggung A3 4 warna.',
                'design_files' => [$initialDesign],
            ])
            ->assertRedirect();

        $customOrder = CustomOrder::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame(CustomOrderStatus::PENDING_REVIEW, $customOrder->status);
        $this->assertSame(0, Production::count());

        // Admin requests revision -> Customer uploads revised PDF vector
        $this->actingAs($admin)
            ->post(route('admin.custom-orders.request-revision', $customOrder), [
                'admin_revision_note' => 'Mohon lampirkan file PDF vektor untuk bagian punggung A3.',
            ])
            ->assertRedirect(route('admin.custom-orders.show', $customOrder));

        $this->assertSame(CustomOrderStatus::NEEDS_REVISION, $customOrder->fresh()->status);

        $vectorPdf = UploadedFile::fake()->create('desain-punggung-vektor.pdf', 1200, 'application/pdf');
        $this->actingAs($customer)
            ->put(route('customer.custom-orders.revise', $customOrder), [
                'product_type' => 'Kaos Custom (Combed 24s / 30s)',
                'color' => 'Navy Dongker',
                'size_breakdown' => ['M' => 10, 'L' => 15, 'XL' => 5],
                'printing_type' => 'Sablon Plastisol Manual',
                'quantity' => 30,
                'specification' => 'Sablon logo dada kiri 8cm dan punggung A3 4 warna (file PDF terlampir).',
                'design_files' => [$vectorPdf],
            ])
            ->assertRedirect(route('customer.custom-orders.show', $customOrder));

        $this->assertSame(CustomOrderStatus::PENDING_REVIEW, $customOrder->fresh()->status);

        // Admin sends official Quotation (Rp 3.450.000)
        $customRevenue = 3450000.0;
        $this->actingAs($admin)
            ->post(route('admin.custom-orders.quotation.send', $customOrder), [
                'estimated_cost' => $customRevenue,
                'valid_until' => now()->addDays(7)->toDateString(),
                'note' => 'Termasuk Combed 24s grade A, sablon plastisol 4 warna, kemas satuan.',
            ])
            ->assertRedirect(route('admin.custom-orders.show', $customOrder));

        // Still blocked from Production before Customer approval
        $this->assertSame(0, Production::count());

        // Customer approves Quotation -> Strict Verification Gate opens Production Queue
        $this->actingAs($customer)
            ->post(route('customer.custom-orders.quotation.respond', $customOrder), [
                'decision' => 'approve',
            ])
            ->assertRedirect(route('customer.custom-orders.show', $customOrder));
        $this->flushSession();

        $customOrder->refresh();
        $this->assertSame(CustomOrderStatus::IN_PRODUCTION, $customOrder->status);
        $this->assertSame(QuotationStatus::APPROVED, $customOrder->latestQuotation->status);

        $production = Production::firstOrFail();
        $this->assertSame(ProductionStatus::QUEUED, $production->status);

        // 4. Staff Workshop Execution (Zero Financial Exposure) & QC Revision Loop
        $this->actingAs($staff)
            ->get(route('staff.productions.show', $production))
            ->assertOk()
            ->assertSee($customOrder->order_code)
            ->assertDontSee('Rp ')
            ->assertDontSee('3.450.000')
            ->assertDontSee('3450000');

        // Staff downloads authorized design file
        $designFile = $customOrder->files()->firstOrFail();
        $this->actingAs($staff)->get(route('custom-order-files.download', $designFile))->assertOk();

        // Advance stages: cutting -> printing_embroidery -> sewing_finishing -> qc
        foreach ([
            ProductionStatus::CUTTING,
            ProductionStatus::PRINTING_EMBROIDERY,
            ProductionStatus::SEWING_FINISHING,
            ProductionStatus::QC,
        ] as $stage) {
            $this->actingAs($staff)
                ->patch(route('staff.productions.stage.update', $production), [
                    'status' => $stage->value,
                    'note' => 'Tahap '.$stage->label().' selesai.',
                ])
                ->assertRedirect(route('staff.productions.show', $production));
        }

        // First QC check fails -> triggers `revision` loop
        $this->actingAs($staff)
            ->post(route('staff.productions.qc.store', $production), [
                'passed_qty' => 28,
                'failed_qty' => 2,
                'result' => QcResult::FAILED->value,
                'note' => '2 pcs sablon punggung kurang rata, perlu curing ulang.',
            ])
            ->assertRedirect(route('staff.productions.show', $production));

        $this->assertSame(ProductionStatus::REVISION, $production->fresh()->status);

        // Rework & Pass QC -> completes Production & CustomOrder
        $this->actingAs($staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::PRINTING_EMBROIDERY->value,
            'note' => 'Perbaikan sablon 2 pcs selesai.',
        ]);
        $this->actingAs($staff)->patch(route('staff.productions.stage.update', $production), [
            'status' => ProductionStatus::QC->value,
            'note' => 'Inspeksi QC akhir pasca perbaikan.',
        ]);
        $this->actingAs($staff)
            ->post(route('staff.productions.qc.store', $production), [
                'passed_qty' => 30,
                'failed_qty' => 0,
                'result' => QcResult::PASSED->value,
                'note' => 'Seluruh 30 pcs lolos standar kualitas Gress Collection.',
            ])
            ->assertRedirect(route('staff.productions.show', $production));

        $this->assertSame(ProductionStatus::COMPLETED, $production->fresh()->status);
        $this->assertSame(CustomOrderStatus::COMPLETED, $customOrder->fresh()->status);

        // Customer tracks live completed production & QC status
        $this->actingAs($customer)
            ->get(route('customer.custom-orders.show', $customOrder))
            ->assertOk()
            ->assertSee('Lolos QC')
            ->assertSee('Seluruh 30 pcs lolos standar kualitas Gress Collection.');

        // 5. Production Cost (HPP), Executive Dashboard, Report Snapshot & Exports + RBAC Checks
        $this->actingAs($admin)
            ->put(route('admin.costs.update', $production), [
                'material_cost' => 1400000,
                'labor_cost' => 600000,
                'other_cost' => 100000,
                'note' => 'HPP penuh 30 pcs kaos Combed 24s sablon plastisol.',
            ])
            ->assertRedirect(route('admin.costs.index'));

        $recordedCost = ProductionCost::where('production_id', $production->id)->firstOrFail();
        $this->assertEquals(2100000.00, (float) $recordedCost->total_cost);

        $expectedTotalSales = round((float) $order->total_amount + $customRevenue, 2);
        $expectedEstimatedProfit = round($expectedTotalSales - 2100000.00, 2);

        $periodStart = now()->startOfMonth()->toDateString();
        $periodEnd = now()->endOfMonth()->toDateString();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(number_format($expectedTotalSales, 0, ',', '.'));

        $this->actingAs($admin)
            ->post(route('admin.reports.snapshots.store'), [
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ])
            ->assertRedirect();

        $snapshot = Report::latest('id')->firstOrFail();
        $this->assertEquals($expectedTotalSales, (float) $snapshot->total_sales);
        $this->assertEquals(2100000.00, (float) $snapshot->total_production_cost);
        $this->assertEquals($expectedEstimatedProfit, (float) $snapshot->estimated_profit);

        $this->actingAs($admin)
            ->get(route('admin.reports.export.csv', ['period_start' => $periodStart, 'period_end' => $periodEnd]))
            ->assertOk();

        $pdfExport = $this->actingAs($admin)
            ->get(route('admin.reports.export.pdf', ['period_start' => $periodStart, 'period_end' => $periodEnd]));
        $pdfExport->assertOk();
        $this->assertStringStartsWith('%PDF-', (string) $pdfExport->getContent());

        // Cross-role RBAC boundary verification
        $this->actingAs($staff)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('staff.productions.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.costs.index'))->assertForbidden();
    }
}
