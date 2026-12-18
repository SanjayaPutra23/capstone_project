<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CustomOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Enums\QuotationStatus;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductionCost;
use App\Models\Quotation;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    /**
     * Normalize user-supplied date strings into a valid [start, end] CarbonImmutable pair (default: current month).
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function resolvePeriod(?string $startInput, ?string $endInput): array
    {
        $defaultStart = CarbonImmutable::now()->startOfMonth();
        $defaultEnd = CarbonImmutable::now()->endOfMonth();

        try {
            $start = $startInput ? CarbonImmutable::parse($startInput)->startOfDay() : $defaultStart;
        } catch (\Throwable) {
            $start = $defaultStart;
        }

        try {
            $end = $endInput ? CarbonImmutable::parse($endInput)->endOfDay() : $defaultEnd;
        } catch (\Throwable) {
            $end = $defaultEnd;
        }

        if ($start->greaterThan($end)) {
            return [$end->startOfDay(), $start->endOfDay()];
        }

        return [$start->startOfDay(), $end->endOfDay()];
    }

    /**
     * Build comprehensive financial & operational analytics for `[periodStart, periodEnd]`.
     *
     * Strictly includes ONLY verified Ready-Stock orders and approved Custom Orders with approved Quotations.
     *
     * @return array<string, mixed>
     */
    public function buildBusinessReport(CarbonInterface $periodStart, CarbonInterface $periodEnd): array
    {
        $startAt = CarbonImmutable::instance($periodStart)->startOfDay();
        $endAt = CarbonImmutable::instance($periodEnd)->endOfDay();

        // 1. Verified Ready-Stock Orders in period
        $verifiedOrders = Order::query()
            ->with([
                'user:id,name',
                'payments' => fn ($q) => $q->where('status', PaymentStatus::VERIFIED->value)->latest('id'),
            ])
            ->where('type', OrderType::READY_STOCK->value)
            ->whereNotIn('status', [
                OrderStatus::REJECTED->value,
                OrderStatus::CANCELLED->value,
                OrderStatus::PENDING_PAYMENT->value,
                OrderStatus::WAITING_VERIFICATION->value,
            ])
            ->whereRaw(
                "COALESCE((SELECT MAX(payments.verified_at) FROM payments WHERE payments.order_id = orders.id AND payments.status = ?), orders.created_at) BETWEEN ? AND ?",
                [PaymentStatus::VERIFIED->value, $startAt->toDateTimeString(), $endAt->toDateTimeString()]
            )
            ->orderBy('id')
            ->get();

        // Also capture any edge-case order that has a verified payment record even if status wasn't advanced yet
        $extraVerifiedOrders = Order::query()
            ->with([
                'user:id,name',
                'payments' => fn ($q) => $q->where('status', PaymentStatus::VERIFIED->value)->latest('id'),
            ])
            ->where('type', OrderType::READY_STOCK->value)
            ->whereNotIn('status', [
                OrderStatus::REJECTED->value,
                OrderStatus::CANCELLED->value,
            ])
            ->whereNotIn('id', $verifiedOrders->pluck('id'))
            ->whereHas('payments', fn ($q) => $q->where('status', PaymentStatus::VERIFIED->value))
            ->whereRaw(
                "COALESCE((SELECT MAX(payments.verified_at) FROM payments WHERE payments.order_id = orders.id AND payments.status = ?), orders.created_at) BETWEEN ? AND ?",
                [PaymentStatus::VERIFIED->value, $startAt->toDateTimeString(), $endAt->toDateTimeString()]
            )
            ->get();

        $allValidOrders = $verifiedOrders->concat($extraVerifiedOrders)->values();
        $readyStockSales = round((float) $allValidOrders->sum(fn (Order $o): float => (float) $o->total_amount), 2);

        // 2. Approved Custom Orders (`approved`, `in_production`, `completed`) with Approved Quotation
        $approvedCustomOrders = CustomOrder::query()
            ->with([
                'user:id,name',
                'quotations' => fn ($q) => $q->where('status', QuotationStatus::APPROVED->value)->latest('id'),
            ])
            ->whereIn('status', [
                CustomOrderStatus::APPROVED->value,
                CustomOrderStatus::IN_PRODUCTION->value,
                CustomOrderStatus::COMPLETED->value,
            ])
            ->whereHas('quotations', fn ($q) => $q->where('status', QuotationStatus::APPROVED->value))
            ->whereRaw(
                "COALESCE((SELECT MAX(quotations.approved_at) FROM quotations WHERE quotations.custom_order_id = custom_orders.id AND quotations.status = ?), custom_orders.created_at) BETWEEN ? AND ?",
                [QuotationStatus::APPROVED->value, $startAt->toDateTimeString(), $endAt->toDateTimeString()]
            )
            ->orderBy('id')
            ->get();

        $customOrderSales = round((float) $approvedCustomOrders->sum(function (CustomOrder $co): float {
            /** @var Quotation|null $approvedQuote */
            $approvedQuote = $co->quotations->first();

            return (float) ($approvedQuote?->estimated_cost ?? 0);
        }), 2);

        $totalSales = round($readyStockSales + $customOrderSales, 2);

        // 3. Production Costs recorded in period
        $costAggregate = ProductionCost::query()
            ->whereBetween('created_at', [$startAt->toDateTimeString(), $endAt->toDateTimeString()])
            ->selectRaw('
                COUNT(*) as costs_count,
                COALESCE(SUM(material_cost), 0) as sum_material,
                COALESCE(SUM(labor_cost), 0) as sum_labor,
                COALESCE(SUM(other_cost), 0) as sum_other,
                COALESCE(SUM(total_cost), 0) as sum_total
            ')
            ->first();

        $materialCostTotal = round((float) ($costAggregate?->sum_material ?? 0), 2);
        $laborCostTotal = round((float) ($costAggregate?->sum_labor ?? 0), 2);
        $otherCostTotal = round((float) ($costAggregate?->sum_other ?? 0), 2);
        $totalProductionCost = round((float) ($costAggregate?->sum_total ?? 0), 2);

        $estimatedProfit = round($totalSales - $totalProductionCost, 2);

        // 4. Top-Selling Ready-Stock Products
        $validOrderIds = $allValidOrders->pluck('id')->all();
        $topProducts = ! empty($validOrderIds)
            ? OrderItem::query()
                ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
                ->join('products', 'products.id', '=', 'product_variants.product_id')
                ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                ->whereIn('order_items.order_id', $validOrderIds)
                ->groupBy('products.id', 'products.name', 'categories.name')
                ->selectRaw('
                    products.id as product_id,
                    products.name as product_name,
                    COALESCE(categories.name, \'Tanpa Kategori\') as category_name,
                    COUNT(DISTINCT order_items.order_id) as orders_count,
                    SUM(order_items.quantity) as qty_sold,
                    SUM(order_items.subtotal) as revenue
                ')
                ->orderByDesc('qty_sold')
                ->orderByDesc('revenue')
                ->limit(10)
                ->get()
                ->map(fn ($row): array => [
                    'product_id' => (int) $row->product_id,
                    'product_name' => (string) $row->product_name,
                    'category_name' => (string) $row->category_name,
                    'orders_count' => (int) $row->orders_count,
                    'qty_sold' => (int) $row->qty_sold,
                    'revenue' => round((float) $row->revenue, 2),
                ])
                ->all()
            : [];

        // 5. Top Custom Order Product Types / Categories
        $topCustomCategories = $approvedCustomOrders
            ->groupBy('product_type')
            ->map(function (Collection $group, string $productType): array {
                $groupRevenue = $group->sum(function (CustomOrder $co): float {
                    /** @var Quotation|null $approvedQuote */
                    $approvedQuote = $co->quotations->first();

                    return (float) ($approvedQuote?->estimated_cost ?? 0);
                });

                return [
                    'product_type' => $productType,
                    'orders_count' => $group->count(),
                    'total_quantity' => (int) $group->sum('quantity'),
                    'revenue' => round((float) $groupRevenue, 2),
                ];
            })
            ->sortByDesc('revenue')
            ->values()
            ->all();

        // 6. Sales Trend Series (Daily for <= 45 days, Monthly for > 45 days)
        $salesTrend = $this->buildSalesTrendSeries($startAt, $endAt, $allValidOrders, $approvedCustomOrders);

        return [
            'period_start' => $startAt->toDateString(),
            'period_end' => $endAt->toDateString(),
            'period_label' => $startAt->format('d M Y').' – '.$endAt->format('d M Y'),
            'ready_stock_orders_count' => $allValidOrders->count(),
            'ready_stock_sales' => $readyStockSales,
            'custom_orders_count' => $approvedCustomOrders->count(),
            'custom_order_sales' => $customOrderSales,
            'total_transactions_count' => $allValidOrders->count() + $approvedCustomOrders->count(),
            'total_sales' => $totalSales,
            'costs_count' => (int) ($costAggregate?->costs_count ?? 0),
            'material_cost_total' => $materialCostTotal,
            'labor_cost_total' => $laborCostTotal,
            'other_cost_total' => $otherCostTotal,
            'total_production_cost' => $totalProductionCost,
            'estimated_profit' => $estimatedProfit,
            'top_products' => $topProducts,
            'top_custom_categories' => $topCustomCategories,
            'sales_trend' => $salesTrend,
            'verified_orders' => $allValidOrders,
            'approved_custom_orders' => $approvedCustomOrders,
        ];
    }

    /**
     * Persist an immutable Report snapshot into the `reports` table.
     */
    public function saveSnapshot(CarbonInterface $periodStart, CarbonInterface $periodEnd, int $adminId): Report
    {
        return DB::transaction(function () use ($periodStart, $periodEnd, $adminId): Report {
            $reportData = $this->buildBusinessReport($periodStart, $periodEnd);

            return Report::create([
                'period_start' => $reportData['period_start'],
                'period_end' => $reportData['period_end'],
                'total_sales' => $reportData['total_sales'],
                'total_production_cost' => $reportData['total_production_cost'],
                'estimated_profit' => $reportData['estimated_profit'],
                'generated_by' => $adminId,
            ]);
        });
    }

    /**
     * Stream an Excel-compatible UTF-8 BOM CSV export of the Business Report.
     *
     * @param  array<string, mixed>  $reportData
     */
    public function exportCsv(array $reportData): StreamedResponse
    {
        $filename = sprintf(
            'laporan-bisnis-gress-collection_%s_sd_%s.csv',
            $reportData['period_start'],
            $reportData['period_end']
        );

        return response()->streamDownload(function () use ($reportData): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            // Write UTF-8 BOM so Microsoft Excel renders Indonesian text & currency accurately
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN BISNIS & ESTIMASI KEUNTUNGAN — GRESS COLLECTION KAOS & SABLON CIREBON']);
            fputcsv($handle, ['Periode Laporan', $reportData['period_start'].' s.d. '.$reportData['period_end']]);
            fputcsv($handle, ['Dicetak Pada', now()->format('d M Y H:i:s').' WIB']);
            fputcsv($handle, []);

            fputcsv($handle, ['I. RINGKASAN PENJUALAN, BIAYA PRODUKSI & ESTIMASI KEUNTUNGAN']);
            fputcsv($handle, ['Komponen', 'Jumlah Transaksi / Tiket', 'Nominal (Rp)']);
            fputcsv($handle, [
                'Penjualan Ready Stock Terverifikasi',
                $reportData['ready_stock_orders_count'],
                number_format((float) $reportData['ready_stock_sales'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Penjualan Custom Order Disetujui',
                $reportData['custom_orders_count'],
                number_format((float) $reportData['custom_order_sales'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Total Penjualan',
                $reportData['total_transactions_count'],
                number_format((float) $reportData['total_sales'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Biaya Bahan Baku Produksi',
                $reportData['costs_count'],
                number_format((float) $reportData['material_cost_total'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Biaya Tenaga Kerja Produksi',
                $reportData['costs_count'],
                number_format((float) $reportData['labor_cost_total'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Biaya Operasional Lainnya',
                $reportData['costs_count'],
                number_format((float) $reportData['other_cost_total'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Total Biaya Produksi (HPP)',
                $reportData['costs_count'],
                number_format((float) $reportData['total_production_cost'], 2, '.', ''),
            ]);
            fputcsv($handle, [
                'Estimasi Keuntungan',
                '-',
                number_format((float) $reportData['estimated_profit'], 2, '.', ''),
            ]);
            fputcsv($handle, []);

            fputcsv($handle, ['II. PRODUK READY STOCK TERLARIS']);
            fputcsv($handle, ['Nama Produk', 'Kategori', 'Jumlah Pesanan', 'Kuantitas Terjual (pcs)', 'Pendapatan (Rp)']);
            if (empty($reportData['top_products'])) {
                fputcsv($handle, ['Belum ada transaksi produk ready stock pada periode ini']);
            } else {
                foreach ($reportData['top_products'] as $prod) {
                    fputcsv($handle, [
                        $prod['product_name'],
                        $prod['category_name'],
                        $prod['orders_count'],
                        $prod['qty_sold'],
                        number_format((float) $prod['revenue'], 2, '.', ''),
                    ]);
                }
            }
            fputcsv($handle, []);

            fputcsv($handle, ['III. KATEGORI PESANAN CUSTOM TERPOPULER']);
            fputcsv($handle, ['Jenis Produk Custom', 'Jumlah Pengajuan Disetujui', 'Total Kuantitas (pcs)', 'Nilai Quotation Disetujui (Rp)']);
            if (empty($reportData['top_custom_categories'])) {
                fputcsv($handle, ['Belum ada pesanan custom disetujui pada periode ini']);
            } else {
                foreach ($reportData['top_custom_categories'] as $cat) {
                    fputcsv($handle, [
                        $cat['product_type'],
                        $cat['orders_count'],
                        $cat['total_quantity'],
                        number_format((float) $cat['revenue'], 2, '.', ''),
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Render and return a downloadable A4 PDF document (`application/pdf`) using Dompdf.
     *
     * @param  array<string, mixed>  $reportData
     */
    public function exportPdf(array $reportData): Response
    {
        $filename = sprintf(
            'laporan-bisnis-gress-collection_%s_sd_%s.pdf',
            $reportData['period_start'],
            $reportData['period_end']
        );

        return Pdf::loadView('admin.reports.pdf', [
            'report' => $reportData,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    /**
     * @param  Collection<int, Order>  $validOrders
     * @param  Collection<int, CustomOrder>  $approvedCustomOrders
     * @return array{
     *     granularity: string,
     *     labels: list<string>,
     *     ready_stock: list<float>,
     *     custom_order: list<float>,
     *     total: list<float>
     * }
     */
    private function buildSalesTrendSeries(
        CarbonImmutable $startAt,
        CarbonImmutable $endAt,
        Collection $validOrders,
        Collection $approvedCustomOrders
    ): array {
        $useDaily = $startAt->diffInDays($endAt) <= 45;
        $buckets = [];

        if ($useDaily) {
            $cursor = $startAt->startOfDay();
            $limit = $endAt->startOfDay();
            while ($cursor->lessThanOrEqualTo($limit)) {
                $key = $cursor->format('Y-m-d');
                $buckets[$key] = [
                    'label' => $cursor->format('d M'),
                    'ready_stock' => 0.0,
                    'custom_order' => 0.0,
                ];
                $cursor = $cursor->addDay();
            }
        } else {
            $cursor = $startAt->startOfMonth();
            $limit = $endAt->startOfMonth();
            while ($cursor->lessThanOrEqualTo($limit)) {
                $key = $cursor->format('Y-m');
                $buckets[$key] = [
                    'label' => $cursor->format('M Y'),
                    'ready_stock' => 0.0,
                    'custom_order' => 0.0,
                ];
                $cursor = $cursor->addMonth();
            }
        }

        foreach ($validOrders as $order) {
            $verifiedPayment = $order->payments->first();
            $effectiveAt = $verifiedPayment?->verified_at ?? $order->created_at;
            if (! $effectiveAt) {
                continue;
            }
            $bucketKey = $effectiveAt->format($useDaily ? 'Y-m-d' : 'Y-m');
            if (isset($buckets[$bucketKey])) {
                $buckets[$bucketKey]['ready_stock'] += (float) $order->total_amount;
            }
        }

        foreach ($approvedCustomOrders as $customOrder) {
            /** @var Quotation|null $approvedQuote */
            $approvedQuote = $customOrder->quotations->first();
            $effectiveAt = $approvedQuote?->approved_at ?? $customOrder->created_at;
            if (! $effectiveAt) {
                continue;
            }
            $bucketKey = $effectiveAt->format($useDaily ? 'Y-m-d' : 'Y-m');
            if (isset($buckets[$bucketKey])) {
                $buckets[$bucketKey]['custom_order'] += (float) ($approvedQuote?->estimated_cost ?? 0);
            }
        }

        $labels = [];
        $readySeries = [];
        $customSeries = [];
        $totalSeries = [];

        foreach ($buckets as $bucket) {
            $labels[] = $bucket['label'];
            $r = round($bucket['ready_stock'], 2);
            $c = round($bucket['custom_order'], 2);
            $readySeries[] = $r;
            $customSeries[] = $c;
            $totalSeries[] = round($r + $c, 2);
        }

        return [
            'granularity' => $useDaily ? 'daily' : 'monthly',
            'labels' => $labels,
            'ready_stock' => $readySeries,
            'custom_order' => $customSeries,
            'total' => $totalSeries,
        ];
    }
}
