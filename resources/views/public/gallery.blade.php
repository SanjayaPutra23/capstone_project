@extends('layouts.public')

@section('title', 'Galeri & Portofolio')

@section('content')
    {{-- Figma Node 2:3052 — Galeri & Portofolio Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-start justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Galeri &amp; Portofolio</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">GALERI &amp; PORTOFOLIO</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Karya yang Berbicara Lewat Detail.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Eksplorasi visual berbagai kategori pakaian, sablon, bordir komputer, dan percetakan hasil workshop Gress Collection Cirebon.
                </p>
            </div>

            <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase pt-6">
                GALERI / 04
            </span>
        </div>
    </section>

    {{-- Category Filter Tabs & Portfolio Grid --}}
    <section class="bg-white py-16 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] space-y-8">
            {{-- Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="button"
                    data-gallery-filter="all"
                    class="px-4 py-2 rounded-full border border-primary-600 bg-primary-600 text-white text-[13px] font-semibold transition"
                >
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        data-gallery-filter="{{ $category }}"
                        class="px-4 py-2 rounded-full border border-border-subtle bg-white text-brand-500 text-[13px] font-semibold hover:border-primary-500 transition"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            @if ($portfolios->isEmpty())
                <div class="rounded-2xl border border-border-subtle p-12 text-center text-brand-400">
                    Belum ada karya portofolio yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($portfolios as $portfolio)
                        <article
                            data-gallery-category="{{ $portfolio->category }}"
                            class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs flex flex-col group"
                        >
                            <button
                                type="button"
                                data-lightbox-open
                                data-image="{{ $portfolio->imageUrl() }}"
                                data-title="{{ $portfolio->title }}"
                                data-category="{{ $portfolio->category }}"
                                data-description="{{ $portfolio->description ?? '' }}"
                                class="relative h-60 w-full overflow-hidden bg-slate-100 text-left cursor-pointer"
                            >
                                <img
                                    src="{{ $portfolio->imageUrl() }}"
                                    alt="{{ $portfolio->title }}"
                                    class="size-full object-cover group-hover:scale-105 transition duration-500"
                                >
                                <span class="absolute bottom-3 right-3 px-3 py-1 rounded-lg bg-brand-900/80 text-white text-xs font-semibold opacity-0 group-hover:opacity-100 transition">
                                    Perbesar Foto
                                </span>
                            </button>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary-600">{{ $portfolio->category }}</span>
                                    <h2 class="mt-1 font-display font-semibold text-lg text-brand-900">{{ $portfolio->title }}</h2>
                                    @if ($portfolio->description)
                                        <p class="mt-2 text-[13.5px] leading-relaxed text-brand-400">{{ $portfolio->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Accessible Portfolio Lightbox Modal --}}
    <div
        id="portfolio-lightbox"
        class="hidden fixed inset-0 z-50 bg-brand-950/85 backdrop-blur-xs items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
    >
        <div class="relative max-w-3xl w-full rounded-2xl bg-white overflow-hidden shadow-2xl">
            <button
                type="button"
                data-lightbox-close
                class="absolute top-3 right-3 z-10 size-9 rounded-full bg-brand-900/80 text-white font-bold text-sm hover:bg-brand-900"
                aria-label="Tutup pratinjau"
            >
                &times;
            </button>
            <div class="bg-brand-950 max-h-[65vh] flex items-center justify-center overflow-hidden">
                <img id="lightbox-image" src="" alt="" class="max-h-[65vh] w-auto object-contain">
            </div>
            <div class="p-6 space-y-1.5">
                <p id="lightbox-category" class="text-[11px] font-bold uppercase tracking-wider text-primary-600"></p>
                <h3 id="lightbox-title" class="font-display font-semibold text-xl text-brand-900"></h3>
                <p id="lightbox-description" class="text-sm text-brand-500"></p>
            </div>
        </div>
    </div>
@endsection
