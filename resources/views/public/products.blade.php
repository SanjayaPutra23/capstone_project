@extends('layouts.public')

@section('title', 'Katalog Produk Ready Stock')

@section('content')
    {{-- Figma Node 2:1724 — Produk Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Produk</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">KATALOG TOKO ONLINE</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Produk yang Dirancang untuk Kebutuhan Nyata.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Jelajahi kategori pakaian siap pesan dengan informasi varian ukuran, warna, dan ketersediaan stok langsung dari workshop Gress Collection.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-3">
                <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase">
                    PRODUK / 02
                </span>
                @auth
                    @if (auth()->user()->isCustomer())
                        <a
                            href="{{ route('customer.cart.index') }}"
                            class="inline-flex items-center gap-2 min-h-[44px] px-5 rounded-[10px] bg-brand-900 text-white text-[13px] font-semibold hover:bg-brand-800 transition"
                        >
                            <span>Keranjang Saya ({{ auth()->user()->cart?->items()->sum('quantity') ?? 0 }})</span>
                            <span>&rarr;</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] space-y-8">
            {{-- Category Filter Pills & Search Form --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('public.products', array_filter(['q' => $search ?? null])) }}"
                        class="px-4 py-2 rounded-full border text-[13px] font-semibold transition {{ empty($selectedCategory) ? 'border-primary-600 bg-primary-600 text-white' : 'border-border-subtle bg-white text-brand-500 hover:border-primary-500' }}"
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.products', array_filter(['kategori' => $category->slug, 'q' => $search ?? null])) }}"
                            class="px-4 py-2 rounded-full border text-[13px] font-semibold transition {{ $selectedCategory === $category->slug ? 'border-primary-600 bg-primary-600 text-white' : 'border-border-subtle bg-white text-brand-500 hover:border-primary-500' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('public.products') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    @if (! empty($selectedCategory))
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <input
                        type="search"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari kaos, jaket, polo..."
                        class="h-[42px] w-full lg:w-64 px-3.5 rounded-[10px] border border-[#d0d5dd] bg-surface-tint text-[13px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                    <button type="submit" class="h-[42px] px-4 rounded-[10px] bg-brand-900 text-white text-[13px] font-semibold hover:bg-brand-800 transition shrink-0">
                        Cari
                    </button>
                    @if (! empty($search) || ! empty($selectedCategory))
                        <a href="{{ route('public.products') }}" class="text-xs font-semibold text-brand-500 hover:text-primary-600 px-1">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Product Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($products as $product)
                    @php
                        $totalStock = $product->totalStock();
                    @endphp
                    <article class="rounded-2xl bg-white border border-border-subtle overflow-hidden flex flex-col shadow-2xs hover:shadow-md transition">
                        <a href="{{ route('public.products.show', $product->slug) }}" class="block h-64 overflow-hidden bg-slate-100 group">
                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="size-full object-cover group-hover:scale-105 transition duration-300">
                        </a>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary-600">{{ $product->category?->name }}</span>
                                    @if ($totalStock > 0)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">
                                            Stok {{ $totalStock }} pcs
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700">
                                            Stok Habis
                                        </span>
                                    @endif
                                </div>

                                <h2 class="mt-2 font-display font-semibold text-lg text-brand-900">
                                    <a href="{{ route('public.products.show', $product->slug) }}" class="hover:text-primary-600 transition">
                                        {{ $product->name }}
                                    </a>
                                </h2>
                                <p class="mt-1.5 text-[13px] text-brand-400 line-clamp-2">{{ $product->description }}</p>

                                @if ($product->variants->isNotEmpty())
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach ($product->variants->pluck('size')->unique() as $size)
                                            <span class="px-2 py-0.5 rounded bg-surface-tint border border-border-subtle text-[11px] font-semibold text-brand-700">{{ $size }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[11px] text-brand-400">Mulai dari</p>
                                    <p class="font-bold text-base text-brand-900">Rp {{ number_format((float) $product->base_price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('public.products.show', $product->slug) }}" class="px-3.5 py-2 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700 transition">
                                    Pilih Varian
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-border-subtle p-10 text-center text-brand-400">
                        Belum ada produk aktif yang sesuai dengan pencarian atau kategori ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
