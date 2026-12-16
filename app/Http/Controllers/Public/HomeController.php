<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\PageStatus;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $aboutPage = Page::where('slug', 'tentang-kami')
            ->where('status', PageStatus::PUBLISHED->value)
            ->first();

        $services = Service::orderBy('id')->get();

        $featuredProducts = Product::with(['category', 'variants', 'primaryImage'])
            ->where('status', ProductStatus::ACTIVE->value)
            ->latest()
            ->take(4)
            ->get();

        $portfolios = Portfolio::latest()
            ->take(6)
            ->get();

        return view('public.home', compact('aboutPage', 'services', 'featuredProducts', 'portfolios'));
    }

    public function about(): View
    {
        $page = Page::where('slug', 'tentang-kami')
            ->where('status', PageStatus::PUBLISHED->value)
            ->first();

        $extraPages = Page::where('slug', '!=', 'tentang-kami')
            ->where('status', PageStatus::PUBLISHED->value)
            ->orderBy('title')
            ->get();

        $services = Service::orderBy('id')->get();

        return view('public.about', compact('page', 'extraPages', 'services'));
    }

    public function showPage(string $slug): View
    {
        $page = Page::where('slug', $slug)
            ->where('status', PageStatus::PUBLISHED->value)
            ->firstOrFail();

        return view('public.page', compact('page'));
    }

    public function services(): View
    {
        $services = Service::orderBy('id')->get();

        return view('public.services', compact('services'));
    }

    public function gallery(): View
    {
        $portfolios = Portfolio::latest()->get();
        $categories = $portfolios->pluck('category')->filter()->unique()->values();

        return view('public.gallery', compact('portfolios', 'categories'));
    }

    public function contact(): View
    {
        $contactPage = Page::where('slug', 'kontak-workshop')
            ->where('status', PageStatus::PUBLISHED->value)
            ->first();

        return view('public.contact', compact('contactPage'));
    }

    public function sendContactMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'topic' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'topic.required' => 'Topik pesan wajib diisi.',
            'message.required' => 'Isi pesan konsultasi wajib diisi.',
        ]);

        return redirect()->route('public.contact')
            ->with('success', 'Terima kasih, '.$validated['name'].'! Pesan konsultasi mengenai "'.$validated['topic'].'" telah kami terima. Tim Gress Collection siap merespons Anda.');
    }

    public function location(): View
    {
        return view('public.location');
    }

    public function products(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('kategori');

        $products = Product::with(['category', 'variants', 'primaryImage'])
            ->where('status', ProductStatus::ACTIVE->value)
            ->when(
                is_string($selectedCategory) && $selectedCategory !== '',
                fn ($query) => $query->whereHas('category', fn ($cq) => $cq->where('slug', $selectedCategory))
            )
            ->latest()
            ->get();

        return view('public.products', compact('categories', 'products', 'selectedCategory'));
    }

    public function customOrder(): View
    {
        $orderGuidePage = Page::where('slug', 'cara-pemesanan')
            ->where('status', PageStatus::PUBLISHED->value)
            ->first();

        return view('public.custom-order', compact('orderGuidePage'));
    }
}
