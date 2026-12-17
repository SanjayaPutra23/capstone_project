<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\InventoryCategory;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\StoreProductVariantRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $categoryId = $request->query('category_id');
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $products = Product::with(['category', 'variants', 'primaryImage'])
            ->when(
                is_numeric($categoryId),
                fn ($query) => $query->where('category_id', (int) $categoryId)
            )
            ->when(
                is_string($status) && in_array($status, ProductStatus::values(), true),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where('name', 'ilike', '%'.$search.'%')
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'categoryId', 'status', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('admin.products.form', [
            'product' => new Product(['status' => ProductStatus::ACTIVE->value]),
            'categories' => Category::orderBy('name')->get(),
            'finishedInventories' => collect(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $product = $this->catalogService->createProduct(
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Produk "'.$product->name.'" berhasil dibuat. Silakan tambahkan varian ukuran & warna di bawah.');
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        $product->load(['variants.inventory', 'images', 'primaryImage']);

        $finishedInventories = Inventory::where('category', InventoryCategory::PRODUK_JADI->value)
            ->orderBy('name')
            ->get();

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'finishedInventories' => $finishedInventories,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $updated = $this->catalogService->updateProduct(
            $product,
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.products.edit', $updated)
            ->with('success', 'Produk "'.$updated->name.'" berhasil diperbarui.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $updated = $this->catalogService->toggleProductStatus($product);

        return back()->with(
            'success',
            'Status produk "'.$updated->name.'" diubah menjadi '.$updated->status->label().'.'
        );
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $name = $product->name;
        $this->catalogService->deleteProduct($product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "'.$name.'" berhasil dihapus.');
    }

    public function storeVariant(StoreProductVariantRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $variant = $this->catalogService->addVariant(
            $product,
            $request->validated(),
            $request->user()?->id
        );

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Varian '.$variant->size.' / '.$variant->color.' berhasil ditambahkan.');
    }

    public function updateVariant(StoreProductVariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        Gate::authorize('update', $product);
        abort_if($variant->product_id !== $product->id, 404);

        $updated = $this->catalogService->updateVariant(
            $variant,
            $request->validated(),
            $request->user()?->id
        );

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Varian '.$updated->size.' / '.$updated->color.' berhasil diperbarui.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant): RedirectResponse
    {
        Gate::authorize('update', $product);
        abort_if($variant->product_id !== $product->id, 404);

        $label = $variant->size.' / '.$variant->color;
        $this->catalogService->deleteVariant($variant);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Varian '.$label.' berhasil dihapus.');
    }
}
