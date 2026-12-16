<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly CmsService $cmsService
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Page::class);

        $pages = Page::orderBy('id')->get();

        return view('admin.cms.pages.index', compact('pages'));
    }

    public function create(): View
    {
        Gate::authorize('create', Page::class);

        return view('admin.cms.pages.form', [
            'page' => new Page,
            'isEdit' => false,
        ]);
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        Gate::authorize('create', Page::class);

        $page = $this->cmsService->createPage($request->validated());

        return redirect()->route('admin.cms.pages.index')
            ->with('success', 'Halaman "'.$page->title.'" berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);

        return view('admin.cms.pages.form', [
            'page' => $page,
            'isEdit' => true,
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        $updated = $this->cmsService->updatePage($page, $request->validated());

        return redirect()->route('admin.cms.pages.index')
            ->with('success', 'Halaman "'.$updated->title.'" berhasil diperbarui.');
    }

    public function toggleStatus(Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        $updated = $this->cmsService->togglePageStatus($page);

        return redirect()->route('admin.cms.pages.index')
            ->with('success', 'Status halaman "'.$updated->title.'" diubah menjadi '.$updated->status->label().'.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('delete', $page);

        $title = $page->title;
        $this->cmsService->deletePage($page);

        return redirect()->route('admin.cms.pages.index')
            ->with('success', 'Halaman "'.$title.'" berhasil dihapus.');
    }
}
