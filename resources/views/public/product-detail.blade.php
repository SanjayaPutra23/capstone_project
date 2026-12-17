@extends('layouts.public')

@section('title', $product->name.' — Katalog Produk')

@section('content')
    <section class="bg-surface-tint border-b border-border-subtle py-8">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <nav class="flex flex-wrap items-center gap-2 text-[12.5px] text-brand-400">
                <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('public.products') }}" class="font-medium text-brand-500 hover:text-primary-600">Produk</a>
                @if ($product->category)
                    <span>&rsaquo;</span>
                    <a href="{{ route('public.products', ['kategori' => $product->category->slug]) }}" class="font-medium text-brand-500 hover:text-primary-600">
                        {{ $product->category->name }}
                    </a>
                @endif
                <span>&rsaquo;</span>
                <span class="font-semibold text-brand-900">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="bg-white py-12 lg:py-16">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Product Visual --}}
                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-2xl overflow-hidden border border-border-subtle bg-slate-100 aspect-[4/3]">
                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="size-full object-cover">
                    </div>

                    <div class="rounded-2xl bg-surface-tint border border-border-subtle p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <p class="font-bold text-brand-900">Kualitas Workshop</p>
                            <p class="text-brand-500 mt-0.5">Jahitan rantai presisi &amp; lolos QC Gress Collection Cirebon.</p>
                        </div>
                        <div>
                            <p class="font-bold text-brand-900">Ambil / Kirim</p>
                            <p class="text-brand-500 mt-0.5">Bisa ambil langsung di Gunungjati atau kirim ke alamat Anda.</p>
                        </div>
                        <div>
                            <p class="font-bold text-brand-900">Butuh Sablon Custom?</p>
                            <p class="text-brand-500 mt-0.5">
                                <a href="{{ route('public.custom-order') }}" class="text-primary-600 font-semibold hover:underline">Ajukan pesanan custom &rarr;</a>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Product Specification & Variant Selector --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if ($product->category)
                                <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold uppercase tracking-wider">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            @if ($product->totalStock() > 0)
                                <span class="px-3 py-1 rounded-full bg-[#dcfce7] text-[#166534] text-xs font-bold">
                                    Total Stok Tersedia: {{ $product->totalStock() }} pcs
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">
                                    Stok Sedang Habis
                                </span>
                            @endif
                        </div>

                        <h1 class="font-display text-3xl sm:text-4xl font-semibold text-brand-900 tracking-tight">
                            {{ $product->name }}
                        </h1>

                        <p class="font-display text-2xl font-bold text-primary-600">
                            Rp {{ number_format((float) $product->base_price, 0, ',', '.') }}
                            <span class="text-xs font-sans font-normal text-brand-400">/ harga dasar</span>
                        </p>

                        <p class="text-[15px] leading-relaxed text-brand-500">
                            {{ $product->description ?: 'Produk pakaian siap pakai produksi langsung workshop Gress Collection Kaos & Sablon Cirebon.' }}
                        </p>
                    </div>

                    {{-- Variants Selection & Add to Cart --}}
                    <div class="rounded-2xl border border-border-subtle bg-surface-tint p-6 space-y-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-display font-semibold text-base text-brand-900">Pilih Varian Ukuran &amp; Warna</h2>
                            <span class="text-xs text-brand-400">{{ $product->variants->count() }} pilihan varian</span>
                        </div>

                        @if ($product->variants->isEmpty())
                            <p class="text-sm text-brand-400">Varian ukuran dan warna sedang dipersiapkan oleh Admin.</p>
                        @else
                            @auth
                                @if (auth()->user()->isCustomer())
                                    <form method="POST" action="{{ route('customer.cart.items.store') }}" class="space-y-5">
                                        @csrf
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            @php
                                                $firstAvailableId = $product->variants->firstWhere('stock', '>', 0)?->id;
                                            @endphp
                                            @foreach ($product->variants as $variant)
                                                @php
                                                    $isAvailable = $variant->stock > 0;
                                                    $isSelected = (string) old('variant_id', $firstAvailableId) === (string) $variant->id;
                                                @endphp
                                                <label class="relative flex items-start gap-3 rounded-xl border p-3.5 transition {{ $isAvailable ? 'bg-white border-border-subtle hover:border-primary-500 cursor-pointer' : 'bg-slate-100 border-slate-200 opacity-60 cursor-not-allowed' }}">
                                                    <input
                                                        type="radio"
                                                        name="variant_id"
                                                        value="{{ $variant->id }}"
                                                        {{ $isSelected && $isAvailable ? 'checked' : '' }}
                                                        {{ $isAvailable ? '' : 'disabled' }}
                                                        required
                                                        class="mt-1 size-4 text-primary-600 focus:ring-primary-500"
                                                    >
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <span class="font-bold text-sm text-brand-900">{{ $variant->size }} &bull; {{ $variant->color }}</span>
                                                            <span class="text-xs font-semibold {{ $isAvailable ? 'text-emerald-700' : 'text-rose-600' }}">
                                                                {{ $isAvailable ? 'Stok '.$variant->stock : 'Habis' }}
                                                            </span>
                                                        </div>
                                                        <p class="text-xs font-semibold text-primary-600 mt-0.5">
                                                            Rp {{ number_format((float) $variant->price, 0, ',', '.') }}
                                                        </p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>

                                        @if ($product->totalStock() > 0)
                                            <div class="flex flex-col sm:flex-row sm:items-end gap-3 pt-2">
                                                <div class="w-full sm:w-32">
                                                    <label for="quantity" class="block text-xs font-semibold text-brand-600 mb-1">Jumlah (pcs)</label>
                                                    <input
                                                        id="quantity"
                                                        type="number"
                                                        name="quantity"
                                                        min="1"
                                                        value="{{ old('quantity', 1) }}"
                                                        required
                                                        class="w-full h-[46px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm font-bold text-brand-900"
                                                    >
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="flex-1 inline-flex items-center justify-center gap-2 min-h-[46px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                                                >
                                                    <span>+ Tambah ke Keranjang</span>
                                                </button>
                                            </div>
                                        @endif
                                    </form>
                                @else
                                    {{-- Logged in as Admin or Staff --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach ($product->variants as $variant)
                                            <div class="rounded-xl border border-border-subtle bg-white p-3.5">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-bold text-sm text-brand-900">{{ $variant->size }} &bull; {{ $variant->color }}</span>
                                                    <span class="text-xs font-semibold {{ $variant->stock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                                        Stok {{ $variant->stock }} pcs
                                                    </span>
                                                </div>
                                                <p class="text-xs font-semibold text-primary-600 mt-1">
                                                    Rp {{ number_format((float) $variant->price, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if (auth()->user()->isAdmin())
                                        <div class="pt-2">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                                                Kelola Produk &amp; Varian di Panel Admin &rarr;
                                            </a>
                                        </div>
                                    @endif
                                @endif
                            @else
                                {{-- Guest User --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach ($product->variants as $variant)
                                        <div class="rounded-xl border border-border-subtle bg-white p-3.5">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-sm text-brand-900">{{ $variant->size }} &bull; {{ $variant->color }}</span>
                                                <span class="text-xs font-semibold {{ $variant->stock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                                    {{ $variant->stock > 0 ? 'Stok '.$variant->stock.' pcs' : 'Habis' }}
                                                </span>
                                            </div>
                                            <p class="text-xs font-semibold text-primary-600 mt-1">
                                                Rp {{ number_format((float) $variant->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="pt-2 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                                        Masuk untuk Memesan
                                    </a>
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[46px] px-5 rounded-[10px] border border-border-subtle bg-white text-sm font-semibold text-brand-800 hover:bg-slate-50 transition">
                                        Daftar Akun Pelanggan
                                    </a>
                                </div>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>

            {{-- Related Products --}}
            @if ($relatedProducts->isNotEmpty())
                <div class="mt-16 pt-12 border-t border-border-subtle space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-2xl font-semibold text-brand-900">Produk Lainnya di Kategori Ini</h2>
                        <a href="{{ route('public.products') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Lihat Semua &rarr;</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $related)
                            <article class="rounded-2xl bg-white border border-border-subtle overflow-hidden flex flex-col">
                                <a href="{{ route('public.products.show', $related->slug) }}" class="h-48 overflow-hidden bg-slate-100 block">
                                    <img src="{{ $related->primaryImageUrl() }}" alt="{{ $related->name }}" class="size-full object-cover">
                                </a>
                                <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                                    <div>
                                        <span class="text-[11px] font-bold uppercase text-primary-600">{{ $related->category?->name }}</span>
                                        <h3 class="mt-1 font-display font-semibold text-base text-brand-900">
                                            <a href="{{ route('public.products.show', $related->slug) }}" class="hover:text-primary-600">{{ $related->name }}</a>
                                        </h3>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                        <span class="font-bold text-sm text-brand-900">Rp {{ number_format((float) $related->base_price, 0, ',', '.') }}</span>
                                        <a href="{{ route('public.products.show', $related->slug) }}" class="text-xs font-semibold text-primary-600 hover:underline">Detail &rarr;</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
