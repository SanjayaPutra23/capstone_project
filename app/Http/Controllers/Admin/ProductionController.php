<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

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
        Gate::authorize('manageSchedule', Production::class);

        $status = is_string($request->query('status')) ? trim($request->query('status')) : null;
        $priority = is_string($request->query('priority')) ? trim($request->query('priority')) : null;
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $productions = $this->productionService->paginateForAdmin($status, $search, $priority, 15);
        $workshopStats = $this->productionService->getWorkshopStats();

        $briefs = [];
        foreach ($productions->getCollection() as $prod) {
            /** @var Production $prod */
            $briefs[$prod->id] = $this->productionService->buildOperationalBrief($prod, false);
        }

        return view('admin.productions.index', compact(
            'productions',
            'briefs',
            'workshopStats',
            'status',
            'priority',
            'search'
        ));
    }

    public function show(Production $production): View
    {
        Gate::authorize('manageSchedule', $production);

        $production = $this->productionService->loadForAdmin($production);
        $brief = $this->productionService->buildOperationalBrief($production, false);
        $operationalStages = ProductionService::operationalStages();
        $priorityOptions = ProductionService::priorityOptions();

        return view('admin.productions.show', compact(
            'production',
            'brief',
            'operationalStages',
            'priorityOptions'
        ));
    }

    public function updateStage(UpdateProductionStageRequest $request, Production $production): RedirectResponse
    {
        Gate::authorize('updateStage', $production);

        /** @var User $admin */
        $admin = $request->user();

        $updated = $this->productionService->updateStage(
            $production,
            $request->validated(),
            $admin
        );

        return redirect()->route('admin.productions.show', $updated)
            ->with(
                'success',
                'Jadwal & tahapan produksi #'.$updated->id.' berhasil diperbarui menjadi "'.$updated->status->label().'".'
            );
    }

    public function storeQualityControl(StoreQualityControlRequest $request, Production $production): RedirectResponse
    {
        Gate::authorize('recordQc', $production);

        /** @var User $admin */
        $admin = $request->user();

        $qc = $this->productionService->recordQualityControl(
            $production,
            $request->validated(),
            $admin
        );

        $message = $qc->result === QcResult::PASSED
            ? 'Pemeriksaan QC dinyatakan LOLOS. Pekerjaan produksi #'.$production->id.' telah diselesaikan.'
            : 'Pemeriksaan QC mencatat cacat produksi. Status produksi #'.$production->id.' dikembalikan ke Revisi Produksi.';

        return redirect()->route('admin.productions.show', $production)
            ->with('success', $message);
    }
}
