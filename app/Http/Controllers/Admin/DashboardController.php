<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CustomOrderStatus;
use App\Enums\PageStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductionStatus;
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
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products_count' => Product::count(),
            'orders_count' => Order::count(),
            'pending_payments_count' => Payment::where('status', PaymentStatus::PENDING->value)->count(),
            'custom_orders_count' => CustomOrder::count(),
            'pending_custom_orders_count' => CustomOrder::where('status', CustomOrderStatus::PENDING_REVIEW->value)->count(),
            'active_productions_count' => Production::where('status', '!=', ProductionStatus::COMPLETED->value)->count(),
            'low_stock_count' => Inventory::lowStock()->count(),
            'published_pages_count' => Page::where('status', PageStatus::PUBLISHED->value)->count(),
            'services_count' => Service::count(),
            'portfolios_count' => Portfolio::count(),
        ];

        $lowStockItems = Inventory::lowStock()
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'lowStockItems'));
    }
}
