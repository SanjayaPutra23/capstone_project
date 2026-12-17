<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Production;
use App\Services\ProductionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProductionService $productionService
    ) {}

    public function index(): View
    {
        // Strictly operational non-financial data only (zero price, revenue, quotation, or cost columns)
        $workshopStats = $this->productionService->getWorkshopStats();

        $lowStockMaterials = Inventory::lowStock()
            ->select(['id', 'name', 'category', 'unit', 'stock', 'min_stock'])
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentPaginator = $this->productionService->paginateForStaff(null, '', null, 6);
        $recentProductions = $recentPaginator->getCollection();

        $briefs = [];
        foreach ($recentProductions as $prod) {
            /** @var Production $prod */
            $briefs[$prod->id] = $this->productionService->buildOperationalBrief($prod, true);
        }

        return view('staff.dashboard', compact('workshopStats', 'lowStockMaterials', 'recentProductions', 'briefs'));
    }
}
