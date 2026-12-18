<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductionCostRequest;
use App\Models\Production;
use App\Models\ProductionCost;
use App\Services\ProductionCostService;
use App\Services\ProductionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductionCostController extends Controller
{
    public function __construct(
        private readonly ProductionCostService $costService,
        private readonly ProductionService $productionService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ProductionCost::class);

        $costFilter = is_string($request->query('cost_status')) ? trim($request->query('cost_status')) : null;
        $productionStatus = is_string($request->query('status')) ? trim($request->query('status')) : null;
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $productions = $this->costService->paginateProductionsWithCosts($costFilter, $productionStatus, $search, 15);
        $summary = $this->costService->getCostSummary();

        $briefs = [];
        $revenues = [];
        foreach ($productions->getCollection() as $prod) {
            /** @var Production $prod */
            $briefs[$prod->id] = $this->productionService->buildOperationalBrief($prod, false);
            $revenues[$prod->id] = $this->costService->resolveReferenceRevenue($prod);
        }

        return view('admin.costs.index', compact(
            'productions',
            'summary',
            'briefs',
            'revenues',
            'costFilter',
            'productionStatus',
            'search'
        ));
    }

    public function edit(Production $production): View
    {
        Gate::authorize('manage', ProductionCost::class);

        $production = $this->productionService->loadForAdmin($production);
        $production->loadMissing('cost');

        $brief = $this->productionService->buildOperationalBrief($production, false);
        $referenceRevenue = $this->costService->resolveReferenceRevenue($production);
        $cost = $production->cost ?? new ProductionCost([
            'material_cost' => 0,
            'labor_cost' => 0,
            'other_cost' => 0,
            'total_cost' => 0,
        ]);

        return view('admin.costs.form', compact('production', 'brief', 'cost', 'referenceRevenue'));
    }

    public function store(StoreProductionCostRequest $request, Production $production): RedirectResponse
    {
        return $this->persistCost($request, $production);
    }

    public function update(StoreProductionCostRequest $request, Production $production): RedirectResponse
    {
        return $this->persistCost($request, $production);
    }

    private function persistCost(StoreProductionCostRequest $request, Production $production): RedirectResponse
    {
        Gate::authorize('manage', ProductionCost::class);

        $savedCost = $this->costService->saveForProduction($production, $request->validated());

        return redirect()->route('admin.costs.index')
            ->with(
                'success',
                sprintf(
                    'Biaya produksi untuk tiket #%d berhasil disimpan (Total HPP: Rp %s).',
                    $production->id,
                    number_format((float) $savedCost->total_cost, 0, ',', '.')
                )
            );
    }
}
