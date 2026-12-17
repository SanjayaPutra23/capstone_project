<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = is_string($request->query('kategori')) ? trim($request->query('kategori')) : '';
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $products = Product::with(['category', 'variants', 'primaryImage'])
            ->where('status', ProductStatus::ACTIVE->value)
            ->when(
                $selectedCategory !== '',
                fn ($query) => $query->whereHas('category', fn ($cq) => $cq->where('slug', $selectedCategory))
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'ilike', '%'.$search.'%')
                        ->orWhere('description', 'ilike', '%'.$search.'%');
                })
            )
            ->latest()
            ->get();

        return view('public.products', compact('categories', 'products', 'selectedCategory', 'search'));
    }

    public function show(Product $product): View
    {
        abort_if($product->status !== ProductStatus::ACTIVE, 404);

        $product->load([
            'category',
            'variants' => fn ($query) => $query->orderBy('id'),
            'images',
            'primaryImage',
        ]);

        $relatedProducts = Product::with(['category', 'variants', 'primaryImage'])
            ->where('status', ProductStatus::ACTIVE->value)
            ->where('id', '!=', $product->id)
            ->when(
                $product->category_id !== null,
                fn ($query) => $query->where('category_id', $product->category_id)
            )
            ->latest()
            ->limit(4)
            ->get();

        return view('public.product-detail', compact('product', 'relatedProducts'));
    }
}
