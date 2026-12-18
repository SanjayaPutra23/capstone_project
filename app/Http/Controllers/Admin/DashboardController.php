<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CustomOrderStatus;
use App\Enums\PageStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductionStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Production;
use App\Models\Service;
use App\Models\User;
use App\Services\ReportService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function index(): View
    {
        $monthStart = CarbonImmutable::now()->startOfMonth();
        $monthEnd = CarbonImmutable::now()->endOfMonth();
        $monthlyReport = $this->reportService->buildBusinessReport($monthStart, $monthEnd);

        // Also compute all-time verified financial overview for executive headline accuracy
        $allTimeReport = $this->reportService->buildBusinessReport(
            CarbonImmutable::create(2020, 1, 1)->startOfDay(),
            CarbonImmutable::now()->addYear()->endOfDay()
        );

        // Last 14 days sales trend for interactive Chart.js dashboard widget
        $trendEnd = CarbonImmutable::now()->endOfDay();
        $trendStart = $trendEnd->subDays(13)->startOfDay();
        $trendReport = $this->reportService->buildBusinessReport($trendStart, $trendEnd);

        $stats = [
            'total_sales' => $allTimeReport['total_sales'],
            'monthly_sales' => $monthlyReport['total_sales'],
            'monthly_production_cost' => $monthlyReport['total_production_cost'],
            'monthly_estimated_profit' => $monthlyReport['estimated_profit'],
            'valid_transactions_count' => $allTimeReport['total_transactions_count'],
            'products_count' => Product::count(),
            'orders_count' => Order::count(),
            'pending_payments_count' => Payment::where('status', PaymentStatus::PENDING->value)->count(),
            'custom_orders_count' => CustomOrder::count(),
            'active_custom_orders_count' => CustomOrder::whereIn('status', [
                CustomOrderStatus::PENDING_REVIEW->value,
                CustomOrderStatus::NEEDS_REVISION->value,
                CustomOrderStatus::QUOTED->value,
                CustomOrderStatus::APPROVED->value,
                CustomOrderStatus::IN_PRODUCTION->value,
            ])->count(),
            'pending_custom_orders_count' => CustomOrder::where('status', CustomOrderStatus::PENDING_REVIEW->value)->count(),
            'active_productions_count' => Production::where('status', '!=', ProductionStatus::COMPLETED->value)->count(),
            'unrecorded_costs_count' => Production::whereDoesntHave('cost')->count(),
            'staff_count' => User::whereHas('role', fn ($q) => $q->where('name', UserRole::STAFF->value))->count(),
            'low_stock_count' => Inventory::lowStock()->count(),
            'published_pages_count' => Page::where('status', PageStatus::PUBLISHED->value)->count(),
            'services_count' => Service::count(),
            'portfolios_count' => Portfolio::count(),
        ];

        $salesTrend = $trendReport['sales_trend'];

        $lowStockItems = Inventory::lowStock()
            ->orderBy('stock')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'salesTrend', 'lowStockItems'));
    }
}
