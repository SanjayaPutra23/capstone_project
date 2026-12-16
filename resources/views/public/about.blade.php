@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
    {{-- Figma Node 2:1204 — Tentang Kami Page Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-start justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Tentang Kami</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">TENTANG KAMI</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Mitra Konveksi &amp; Percetakan yang Mengutamakan Kualitas.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Mengenal lebih dekat Gress Collection Kaos &amp; Sablon di Desa Wanakaya, Kecamatan Gunungjati, Kabupaten Cirebon.
                </p>
            </div>

            <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase pt-6">
                PROFIL / 01
            </span>
        </div>
    </section>

    {{-- Company Story & Dynamic CMS Content (Figma Node 2:1286) --}}
    <section class="bg-white py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-6 relative">
                    <div class="rounded-[18px] overflow-hidden shadow-lg max-w-[490px]">
                        <img src="{{ asset('images/figma/workshop-sablon.png') }}" alt="Proses sablon di workshop Gress Collection" class="w-full h-[420px] object-cover">
                    </div>
                    <div class="hidden sm:block sm:w-64 sm:h-52 rounded-xl overflow-hidden border-8 border-white shadow-2xl sm:-mt-32 sm:ml-auto">
                        <img src="{{ asset('images/figma/kaos-promosi.png') }}" alt="Area workshop konveksi Gress Collection" class="size-full object-cover">
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-5">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">PROFIL PERUSAHAAN</span>
                    </div>

                    <h2 class="font-display font-semibold text-3xl sm:text-[38px] leading-tight text-brand-900">
                        {{ $page?->title ?? 'Gress Collection Kaos & Sablon' }}
                    </h2>

                    <div class="space-y-4 text-[15.5px] leading-[28px] text-brand-500">
                        @if ($page)
                            @foreach (preg_split('/\R+/', $page->content) ?: [] as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        @else
                            <p>
                                Gress Collection Kaos &amp; Sablon merupakan usaha yang bergerak di bidang konveksi, sablon, bordir, dan percetakan milik Bapak Selamet Riyadi di Desa Wanakaya, Kecamatan Gunungjati, Kabupaten Cirebon.
                            </p>
                        @endif
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">01</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Pelayanan Terbuka &amp; Terukur</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Setiap pesanan custom dilengkapi rincian penawaran harga sebelum masuk tahap produksi.</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">02</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Proses Terintegrasi</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Menggabungkan konveksi, sablon, bordir, dan percetakan dalam satu sistem pengelolaan.</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">03</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Komitmen Ketepatan Waktu &amp; QC</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Setiap pekerjaan dipantau secara bertahap hingga melalui pengendalian kualitas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision, Mission & Additional Published CMS Pages --}}
    <section class="bg-brand-900 text-white py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-brand-800 border border-white/10 p-7 space-y-3">
                    <span class="text-[11px] font-bold tracking-[1.6px] uppercase text-primary-300">VISI USAHA</span>
                    <h3 class="font-display text-2xl font-semibold">Mitra Produksi Pakaian &amp; Sablon Terpercaya di Cirebon Raya</h3>
                    <p class="text-sm leading-relaxed text-[#c8c8c8]">
                        Menghadirkan kualitas jahitan konveksi, ketajaman sablon manual &amp; DTF, serta kerapian bordir komputer dengan pelayanan yang transparan dan tepat waktu bagi seluruh lapisan pelanggan.
                    </p>
                </div>

                <div class="rounded-2xl bg-brand-800 border border-white/10 p-7 space-y-3">
                    <span class="text-[11px] font-bold tracking-[1.6px] uppercase text-primary-300">MISI PELAYANAN</span>
                    <h3 class="font-display text-2xl font-semibold">Standar Bahan Terbaik &amp; Kontrol Kualitas Ketat</h3>
                    <p class="text-sm leading-relaxed text-[#c8c8c8]">
                        Menyediakan kemudahan belanja ready stock maupun pengajuan custom order dengan estimasi biaya terukur, pencatatan tahapan produksi terstruktur, serta pemeriksaan QC sebelum serah terima.
                    </p>
                </div>
            </div>

            @if ($extraPages->isNotEmpty())
                <div class="pt-4">
                    <h3 class="font-display text-xl font-semibold text-white mb-4">Informasi &amp; Panduan Resmi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($extraPages as $extra)
                            <a href="{{ route('public.page', $extra->slug) }}" class="rounded-xl bg-brand-800/80 border border-white/10 p-6 hover:border-primary-400 transition block">
                                <h4 class="font-display font-semibold text-lg text-white">{{ $extra->title }}</h4>
                                <p class="mt-2 text-xs text-[#c8c8c8] line-clamp-2">{{ $extra->content }}</p>
                                <span class="mt-3 inline-block text-xs font-semibold text-primary-300">Baca Selengkapnya &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
