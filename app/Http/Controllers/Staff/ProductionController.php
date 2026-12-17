<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\QcResult;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQualityControlRequest;
use App\Http\Requests\UpdateProductionStageRequest;
use App\Models\Production;
use App\Models\User;
use App\Services\ProductionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductionController extends Controller
{
    public function __construct(
        private readonly ProductionService $productionService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Production::class);

        $status = is_string($request->query('status')) ? trim($request->query('status')) : null;
        $group = is_string($request->query('group')) ? trim($request->query('group')) : null;
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $productions = $this->productionService->paginateForStaff($status, $search, $group, 15);
        $workshopStats = $this->productionService->getWorkshopStats();

        $briefs = [];
        foreach ($productions->getCollection() as $prod) {
            /** @var Production $prod */
            $briefs[$prod->id] = $this->productionService->buildOperationalBrief($prod, true);
        }

        return view('staff.productions.index', compact(
            'productions',
            'briefs',
            'workshopStats',
            'status',
            'group',
            'search'
        ));
    }

    public function show(Production $production): View
    {
        Gate::authorize('view', $production);

        $production = $this->productionService->loadForStaff($production);
        $brief = $this->productionService->buildOperationalBrief($production, true);
        $operationalStages = ProductionService::operationalStages();

        return view('staff.productions.show', compact('production', 'brief', 'operationalStages'));
    }

    public function updateStage(UpdateProductionStageRequest $request, Production $production): RedirectResponse
    {
        Gate::authorize('updateStage', $production);

        /** @var User $staff */
        $staff = $request->user();

        $updated = $this->productionService->updateStage(
            $production,
            $request->validated(),
            $staff
        );

        return redirect()->route('staff.productions.show', $updated)
            ->with(
                'success',
                'Tahapan produksi #'.$updated->id.' berhasil diperbarui menjadi "'.$updated->status->label().'".'
            );
    }

    public function storeQualityControl(StoreQualityControlRequest $request, Production $production): RedirectResponse
    {
        Gate::authorize('recordQc', $production);

        /** @var User $staff */
        $staff = $request->user();

        $qc = $this->productionService->recordQualityControl(
            $production,
            $request->validated(),
            $staff
        );

        $message = $qc->result === QcResult::PASSED
            ? 'Pemeriksaan QC dinyatakan LOLOS ('.$qc->passed_qty.' pcs). Pekerjaan produksi #'.$production->id.' telah diselesaikan.'
            : 'Pemeriksaan QC mencatat '.$qc->failed_qty.' pcs perlu perbaikan. Status produksi #'.$production->id.' diubah menjadi Revisi Produksi.';

        return redirect()->route('staff.productions.show', $production)
            ->with('success', $message);
    }
}
