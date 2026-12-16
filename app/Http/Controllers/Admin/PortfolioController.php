<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePortfolioRequest;
use App\Http\Requests\Admin\UpdatePortfolioRequest;
use App\Models\Portfolio;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly CmsService $cmsService
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Portfolio::class);

        $portfolios = Portfolio::latest()->get();

        return view('admin.cms.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        Gate::authorize('create', Portfolio::class);

        return view('admin.cms.portfolios.form', [
            'portfolio' => new Portfolio,
            'isEdit' => false,
        ]);
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        Gate::authorize('create', Portfolio::class);

        $portfolio = $this->cmsService->createPortfolio(
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.cms.portfolios.index')
            ->with('success', 'Portofolio "'.$portfolio->title.'" berhasil diunggah dan dipublikasikan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        Gate::authorize('update', $portfolio);

        return view('admin.cms.portfolios.form', [
            'portfolio' => $portfolio,
            'isEdit' => true,
        ]);
    }

    public function update(UpdatePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        Gate::authorize('update', $portfolio);

        $updated = $this->cmsService->updatePortfolio(
            $portfolio,
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.cms.portfolios.index')
            ->with('success', 'Portofolio "'.$updated->title.'" berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        Gate::authorize('delete', $portfolio);

        $title = $portfolio->title;
        $this->cmsService->deletePortfolio($portfolio);

        return redirect()->route('admin.cms.portfolios.index')
            ->with('success', 'Portofolio "'.$title.'" beserta file gambarnya berhasil dihapus.');
    }
}
