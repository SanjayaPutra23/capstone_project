<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly CmsService $cmsService
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Service::class);

        $services = Service::orderBy('id')->get();

        return view('admin.cms.services.index', compact('services'));
    }

    public function create(): View
    {
        Gate::authorize('create', Service::class);

        return view('admin.cms.services.form', [
            'service' => new Service,
            'isEdit' => false,
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        Gate::authorize('create', Service::class);

        $service = $this->cmsService->createService($request->validated());

        return redirect()->route('admin.cms.services.index')
            ->with('success', 'Layanan "'.$service->name.'" berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        Gate::authorize('update', $service);

        return view('admin.cms.services.form', [
            'service' => $service,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        Gate::authorize('update', $service);

        $updated = $this->cmsService->updateService($service, $request->validated());

        return redirect()->route('admin.cms.services.index')
            ->with('success', 'Layanan "'.$updated->name.'" berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        Gate::authorize('delete', $service);

        $name = $service->name;
        $this->cmsService->deleteService($service);

        return redirect()->route('admin.cms.services.index')
            ->with('success', 'Layanan "'.$name.'" berhasil dihapus.');
    }
}
