<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\ProductionStatus;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Production;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Strictly operational non-financial data only (no price, revenue, or cost columns exposed)
        $workshopStats = [
            'queued_count' => Production::where('status', ProductionStatus::QUEUED->value)->count(),
            'in_progress_count' => Production::whereIn('status', [
                ProductionStatus::CUTTING->value,
                ProductionStatus::PRINTING_EMBROIDERY->value,
                ProductionStatus::SEWING_FINISHING->value,
                ProductionStatus::REVISION->value,
            ])->count(),
            'qc_count' => Production::where('status', ProductionStatus::QC->value)->count(),
            'completed_count' => Production::where('status', ProductionStatus::COMPLETED->value)->count(),
        ];

        $lowStockMaterials = Inventory::lowStock()
            ->select(['id', 'name', 'category', 'unit', 'stock', 'min_stock'])
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentProductions = Production::query()
            ->select(['id', 'reference_type', 'reference_id', 'priority', 'due_date', 'status', 'updated_at'])
            ->latest()
            ->limit(5)
            ->get();

        return view('staff.dashboard', compact('workshopStats', 'lowStockMaterials', 'recentProductions'));
    }
}
