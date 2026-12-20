@extends('layouts.public')

@section('title', 'Konveksi, Sablon, Bordir & Percetakan Cirebon')

@section('content')
    {{-- 1. Interactive 5-Slide Hero Slider — Clean Dark-Blue Gradient & 3-Photo Collage (Figma Node 2:57 & 8:34907) --}}
    @php
        $heroSlides = [
            [
                'number' => '01',
                'eyebrow' => 'KONVEKSI • SABLON • BORDIR • PERCETAKAN',
                'heading' => 'Setiap Ide, Kami Wujudkan Menjadi Karya.',
                'description' => 'Solusi konveksi, sablon, bordir, dan percetakan untuk kebutuhan personal, komunitas, maupun bisnis.',
                'primary_cta' => ['label' => 'Jelajahi Produk', 'url' => route('public.products')],
                'secondary_cta' => ['label' => 'Konsultasi Pesanan', 'url' => route('public.contact')],
                'highlights' => [
                    ['num' => '01', 'title' => 'Konveksi & Sablon', 'desc' => 'Kaos, jaket, dan seragam rapi'],
                    ['num' => '02', 'title' => 'Bordir & Percetakan', 'desc' => 'Detail identitas visual tahan lama'],
                    ['num' => '03', 'title' => 'Wanakaya, Cirebon', 'desc' => 'Workshop produksi langsung'],
                ],
                'collage' => [
                    'main_src' => asset('images/figma/workshop-sablon.png'),
                    'main_alt' => 'Ilustrasi pengerjaan sablon kaos di workshop konveksi Gress Collection',
                    'main_badge' => 'Workshop Sablon & Konveksi',
                    'top_src' => asset('images/figma/bordir-komputer.png'),
                    'top_alt' => 'Contoh proses bordir komputer presisi Gress Collection',
                    'top_tag' => 'BORDIR PRESISI',
                    'bottom_src' => asset('images/figma/kaos-combed.png'),
                    'bottom_alt' => 'Contoh produk kaos katun combed Gress Collection',
                ],
            ],
            [
                'number' => '02',
                'eyebrow' => 'KATALOG • TOKO ONLINE READY STOCK',
                'heading' => 'Produk yang Dirancang untuk Kebutuhan Nyata.',
                'description' => 'Jelajahi koleksi kaos Cotton Combed 24s/30s, jaket varsity, dan seragam kerja siap pesan dengan stok varian real-time tanpa minimum order.',
                'primary_cta' => ['label' => 'Jelajahi Produk', 'url' => route('public.products')],
                'secondary_cta' => ['label' => 'Pesan Custom', 'url' => route('public.custom-order')],
                'highlights' => [
                    ['num' => '01', 'title' => 'Stok Varian Akurat', 'desc' => 'Ukuran S–XXL & pilihan warna lengkap'],
                    ['num' => '02', 'title' => 'Harga Transparan', 'desc' => 'Verifikasi pembayaran cepat & aman'],
                    ['num' => '03', 'title' => 'Ambil atau Kirim', 'desc' => 'Ambil di workshop atau kirim alamat'],
                ],
                'collage' => [
                    'main_src' => asset('images/figma/kaos-combed.png'),
                    'main_alt' => 'Koleksi kaos katun combed siap pakai Gress Collection',
                    'main_badge' => 'Koleksi Kaos Cotton Combed',
                    'top_src' => asset('images/figma/jaket-varsity.png'),
                    'top_alt' => 'Koleksi jaket varsity siap pesan Gress Collection',
                    'top_tag' => 'READY STOCK',
                    'bottom_src' => asset('images/figma/konveksi-seragam.png'),
                    'bottom_alt' => 'Koleksi seragam kerja lapangan Gress Collection',
                ],
            ],
            [
                'number' => '03',
                'eyebrow' => 'LAYANAN PESANAN CUSTOM',
                'heading' => 'Desain Pilihanmu, Kami Wujudkan.',
                'description' => 'Mulai dari ide, desain, spesifikasi, hingga proses produksi. Wujudkan produk sesuai kebutuhan bersama Gress Collection.',
                'primary_cta' => ['label' => 'Mulai Pesanan Custom', 'url' => route('public.custom-order')],
                'secondary_cta' => ['label' => 'Pelajari Prosesnya', 'url' => route('public.services')],
                'highlights' => [
                    ['num' => '01', 'title' => 'Unggah Desain Mandiri', 'desc' => 'Spesifikasi bahan, warna & ukuran'],
                    ['num' => '02', 'title' => 'Penawaran Resmi', 'desc' => 'Estimasi biaya transparan & terukur'],
                    ['num' => '03', 'title' => 'Produksi & Lolos QC', 'desc' => 'Pantau tahapan kerja hingga selesai'],
                ],
                'collage' => [
                    'main_src' => asset('images/figma/jaket-varsity.png'),
                    'main_alt' => 'Produksi jaket dan pakaian custom Gress Collection',
                    'main_badge' => 'Produksi Pakaian Custom',
                    'top_src' => asset('images/figma/percetakan-bisnis.png'),
                    'top_alt' => 'Hasil cetak dan kemasan custom Gress Collection',
                    'top_tag' => 'DESAIN CUSTOM',
                    'bottom_src' => asset('images/figma/workshop-sablon.png'),
                    'bottom_alt' => 'Pengerjaan sablon manual custom Gress Collection',
                ],
            ],
            [
                'number' => '04',
                'eyebrow' => 'KONVEKSI SERAGAM • BORDIR KOMPUTER',
                'heading' => 'Dikerjakan Presisi dari Konsep Hingga Selesai.',
                'description' => 'Pembuatan kemeja PDH/PDL, seragam kerja lapangan, jaket komunitas, serta bordir komputer berkerapatan tinggi dengan standar jahitan rapi.',
                'primary_cta' => ['label' => 'Lihat Layanan Kami', 'url' => route('public.services')],
                'secondary_cta' => ['label' => 'Lihat Galeri Karya', 'url' => route('public.gallery')],
                'highlights' => [
                    ['num' => '01', 'title' => 'Pemilihan Bahan', 'desc' => 'Sesuai fungsi kerja & anggaran tim'],
                    ['num' => '02', 'title' => 'Pola Ukuran Lengkap', 'desc' => 'Standar S hingga ukuran khusus'],
                    ['num' => '03', 'title' => 'Pemeriksaan Akhir', 'desc' => 'Jahitan rapi & kontrol kualitas ketat'],
                ],
                'collage' => [
                    'main_src' => asset('images/figma/konveksi-seragam.png'),
                    'main_alt' => 'Layanan konveksi seragam kerja Gress Collection',
                    'main_badge' => 'Konveksi Seragam & Jaket',
                    'top_src' => asset('images/figma/bordir-komputer.png'),
                    'top_alt' => 'Detail mesin bordir komputer Gress Collection',
                    'top_tag' => 'DETAIL BORDIR',
                    'bottom_src' => asset('images/figma/jaket-varsity.png'),
                    'bottom_alt' => 'Hasil produksi jaket custom Gress Collection',
                ],
            ],
            [
                'number' => '05',
                'eyebrow' => 'SABLON PROMOSI • MEDIA PERCETAKAN',
                'heading' => 'Identitas Visual Tajam untuk Acara & Bisnis.',
                'description' => 'Layanan sablon manual Plastisol, Rubber, dan DTF serta percetakan kemasan, spanduk, baliho, hingga ID Card terintegrasi dalam satu alur produksi.',
                'primary_cta' => ['label' => 'Pesan Custom', 'url' => route('public.custom-order')],
                'secondary_cta' => ['label' => 'Lokasi Workshop', 'url' => route('public.location')],
                'highlights' => [
                    ['num' => '01', 'title' => 'Sablon Manual & DTF', 'desc' => 'Warna solid, presisi & tahan cuci'],
                    ['num' => '02', 'title' => 'Percetakan Bisnis', 'desc' => 'Spanduk, baliho, kemasan & ID Card'],
                    ['num' => '03', 'title' => 'Gunungjati, Cirebon', 'desc' => 'Konsultasi & produksi satu pintu'],
                ],
                'collage' => [
                    'main_src' => asset('images/figma/percetakan-bisnis.png'),
                    'main_alt' => 'Layanan percetakan dan identitas bisnis Gress Collection',
                    'main_badge' => 'Sablon & Media Percetakan',
                    'top_src' => asset('images/figma/kaos-promosi.png'),
                    'top_alt' => 'Produksi kaos promosi acara Gress Collection',
                    'top_tag' => 'CETAK PROMOSI',
                    'bottom_src' => asset('images/figma/kaos-combed.png'),
                    'bottom_alt' => 'Detail lipatan kaos produksi Gress Collection',
                ],
            ],
        ];
    @endphp

    <section
        data-hero-slider
        class="relative overflow-hidden bg-brand-900 text-white"
        style="background-image: linear-gradient(153.58deg, #171c28 0%, #16264e 55%, #173b8f 100%);"
    >
        {{-- Subtle Figma Node 2:58 radial cobalt glow & architectural micro-grid (zero background photo) --}}
        <div
            class="pointer-events-none absolute inset-0"
            style="background-image: radial-gradient(circle at 82% 24%, rgba(36, 87, 214, 0.22) 0%, rgba(36, 87, 214, 0) 44%), linear-gradient(180deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px); background-size: 100% 100%, 72px 72px, 72px 72px;"
        ></div>

        @foreach ($heroSlides as $slideIndex => $slide)
            <div
                data-hero-slide
                class="{{ $slideIndex === 0 ? '' : 'hidden' }} relative z-10 min-h-[650px] lg:min-h-[715px] flex items-center"
            >
                <div class="max-w-[1440px] mx-auto w-full px-12 sm:px-[76px] lg:px-[86px] pt-12 pb-20 lg:pt-[72px] lg:pb-[88px]">
                    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,632px)_minmax(0,572px)] lg:justify-between gap-10 xl:gap-16 items-center">
                        {{-- Left Column (Figma Node 2:60) --}}
                        <div class="flex flex-col items-start">
                            <div class="inline-flex items-center gap-[10px]">
                                <span class="h-[2px] w-[24px] rounded-[2px] bg-[#2457d6] shrink-0"></span>
                                <span class="text-[11px] leading-[13.2px] font-bold tracking-[1.76px] uppercase text-[#a5befa]">
                                    {{ $slide['eyebrow'] }}
                                </span>
                            </div>

                            @if ($slideIndex === 0)
                                <h1 class="mt-[22px] font-display font-bold text-4xl sm:text-5xl xl:text-[64px] xl:leading-[69px] tracking-[-1.65px] text-white">
                                    {{ $slide['heading'] }}
                                </h1>
                            @else
                                <h2 class="mt-[22px] font-display font-bold text-4xl sm:text-5xl xl:text-[64px] xl:leading-[69px] tracking-[-1.65px] text-white">
                                    {{ $slide['heading'] }}
                                </h2>
                            @endif

                            <p class="mt-[22px] text-[15.5px] sm:text-[16.5px] leading-[28.8px] text-[#cfcfcb] max-w-[560px]">
                                {{ $slide['description'] }}
                            </p>

                            <div class="mt-8 flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ $slide['primary_cta']['url'] }}"
                                    draggable="false"
                                    class="cursor-pointer inline-flex items-center justify-center gap-[9px] min-h-[50px] px-[26px] rounded-[10px] bg-[#2457d6] text-white text-[14px] font-semibold shadow-[0_8px_16px_rgba(36,87,214,0.45)] hover:bg-primary-700 transition"
                                >
                                    <span>{{ $slide['primary_cta']['label'] }}</span>
                                    <svg class="size-[17px] shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                        <path d="M4.167 10h11.666m0 0L10.833 5m5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                                <a
                                    href="{{ $slide['secondary_cta']['url'] }}"
                                    draggable="false"
                                    class="cursor-pointer inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-[#173b8f] text-[14px] font-semibold hover:bg-white transition"
                                >
                                    {{ $slide['secondary_cta']['label'] }}
                                </a>
                            </div>

                            <div class="mt-10 pt-7 border-t border-white/[0.14] grid grid-cols-1 sm:grid-cols-3 gap-[18px] w-full max-w-[632px]">
                                @foreach ($slide['highlights'] as $highlight)
                                    <div>
                                        <p class="text-[11px] leading-[17.6px] font-bold text-[#a5befa]">{{ $highlight['num'] }}</p>
                                        <p class="text-[13.5px] leading-[21.6px] font-bold text-white mt-1.5">{{ $highlight['title'] }}</p>
                                        <p class="text-[12px] leading-[17.4px] text-[#9e9e9a] mt-0.5">{{ $highlight['desc'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Right Column: Figma 3-Photo Collage (Figma Node 2:116 — 1 Main Featured Photo + 2 Overlapping Corner Photos) --}}
                        <div class="relative h-[340px] sm:h-[440px] lg:h-[540px] w-full max-w-[572px] mx-auto lg:mx-0">
                            {{-- Vertical Rotated Brand Watermark (Figma Node 2:133) --}}
                            <div class="hidden xl:flex absolute -left-[34px] bottom-[24px] h-[216px] w-[16px] items-center justify-center pointer-events-none">
                                <span class="-rotate-90 whitespace-nowrap text-[10px] font-semibold tracking-[2.4px] uppercase text-[#737373]">
                                    GRESS COLLECTION / CIREBON
                                </span>
                            </div>

                            {{-- Decorative Cobalt Outline Frame (Figma Node 2:117) --}}
                            <div
                                class="pointer-events-none absolute left-[24.8%] top-[3.7%] w-[72%] h-[78%] rounded-[20px] border border-[#2457d6]/45"
                                style="background-image: linear-gradient(144.37deg, rgba(36, 87, 214, 0.12) 6.17%, rgba(36, 87, 214, 0) 93.83%);"
                            ></div>

                            {{-- Main Featured Photo with Top-Left Floating Glass Badge (Figma Node 2:118 & 2:120) --}}
                            <figure class="absolute left-0 top-[8.3%] w-[82%] h-[83.3%] rounded-[18px] overflow-hidden border border-white/[0.12] shadow-[0_24px_56px_-20px_rgba(23,28,40,0.55),0_8px_18px_-8px_rgba(23,28,40,0.25)]">
                                <img
                                    src="{{ $slide['collage']['main_src'] }}"
                                    alt="{{ $slide['collage']['main_alt'] }}"
                                    draggable="false"
                                    class="size-full object-cover pointer-events-none select-none"
                                >
                                <figcaption class="absolute top-3.5 left-3.5 sm:top-[18px] sm:left-[18px] backdrop-blur-[8px] bg-[#171c28]/85 border border-white/[0.14] px-3 sm:px-[14px] py-2 sm:py-[10px] rounded-[10px] inline-flex items-center gap-2.5">
                                    <span class="text-[12px] sm:text-[12.5px] leading-[20px] font-bold text-[#2457d6]">{{ $slide['number'] }}</span>
                                    <span class="text-[12px] sm:text-[12.5px] leading-[20px] font-bold text-white">{{ $slide['collage']['main_badge'] }}</span>
                                </figcaption>
                            </figure>

                            {{-- Top-Right Overlapping Accent Photo with Blue Pill Tag (Figma Node 2:128 & 2:130) --}}
                            <figure class="absolute right-[1.8%] top-0 w-[34%] h-[28.7%] rounded-[14px] overflow-hidden border-4 border-[#171c28] shadow-[0_10px_28px_-12px_rgba(23,28,40,0.45)] z-10">
                                <img
                                    src="{{ $slide['collage']['top_src'] }}"
                                    alt="{{ $slide['collage']['top_alt'] }}"
                                    draggable="false"
                                    class="size-full object-cover pointer-events-none select-none"
                                >
                                <span class="absolute left-2 bottom-2 sm:left-[10px] sm:bottom-[10px] px-2 py-1 rounded-[6px] bg-[#2457d6] text-[8.5px] sm:text-[9.5px] leading-[14px] font-bold tracking-[1.14px] uppercase text-white">
                                    {{ $slide['collage']['top_tag'] }}
                                </span>
                            </figure>

                            {{-- Bottom-Right Overlapping Accent Photo (Figma Node 2:126) --}}
                            <figure class="absolute right-0 bottom-[1.5%] w-[45%] h-[41.7%] rounded-[14px] overflow-hidden border-4 sm:border-[4.5px] border-[#171c28] shadow-[0_24px_56px_-20px_rgba(23,28,40,0.55)] z-10">
                                <img
                                    src="{{ $slide['collage']['bottom_src'] }}"
                                    alt="{{ $slide['collage']['bottom_alt'] }}"
                                    draggable="false"
                                    class="size-full object-cover pointer-events-none select-none"
                                >
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Hero Left & Right Edge Arrow Buttons (Vertically Centered) --}}
        <button
            type="button"
            data-hero-prev
            aria-label="Slide sebelumnya"
            class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 size-8 sm:size-11 rounded-full bg-[#0f172a]/65 backdrop-blur-md border border-white/20 text-white shadow-lg shadow-slate-950/40 hover:bg-[#2457d6] hover:border-[#3b82f6] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3b82f6] cursor-pointer transition duration-200 flex items-center justify-center"
        >
            <svg class="size-4 sm:size-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
        </button>
        <button
            type="button"
            data-hero-next
            aria-label="Slide berikutnya"
            class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 size-8 sm:size-11 rounded-full bg-[#0f172a]/65 backdrop-blur-md border border-white/20 text-white shadow-lg shadow-slate-950/40 hover:bg-[#2457d6] hover:border-[#3b82f6] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3b82f6] cursor-pointer transition duration-200 flex items-center justify-center"
        >
            <svg class="size-4 sm:size-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </button>

        {{-- Hero Control Panel: elongated dark glass bar (counter + title | 01–05 clickable progress bars) --}}
        @php
            $heroControlTitles = [
                'Identitas Brand',
                'Katalog Ready Stock',
                'Pesanan Custom',
                'Konveksi & Bordir',
                'Portofolio & Konsultasi',
            ];
            $heroTotalSlides = str_pad((string) count($heroControlTitles), 2, '0', STR_PAD_LEFT);
        @endphp
        <div class="absolute bottom-5 inset-x-0 z-20 max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div
                data-hero-controls
                data-hero-titles='@json($heroControlTitles)'
                class="h-14 lg:h-16 w-full rounded-2xl bg-[#0f172a]/70 backdrop-blur-md border border-white/10 shadow-[0_18px_40px_-18px_rgba(2,6,23,0.7)] px-4 sm:px-6 flex items-center justify-between gap-4 lg:gap-8"
            >
                {{-- Left: active counter + current slide title --}}
                <div class="flex items-center gap-3 min-w-0 sm:shrink-0 sm:w-[220px] md:w-[260px] lg:w-[300px]" aria-live="polite">
                    <p class="flex items-baseline gap-1.5 shrink-0 leading-none">
                        <span data-hero-counter class="font-display font-bold text-[22px] lg:text-[26px] text-[#3b82f6] tabular-nums">01</span>
                        <span class="text-[13px] font-semibold text-white/50 tabular-nums">/ {{ $heroTotalSlides }}</span>
                    </p>
                    <span class="h-6 w-px bg-white/15 shrink-0" aria-hidden="true"></span>
                    <p data-hero-title class="truncate text-[13px] lg:text-[13.5px] font-semibold text-white">{{ $heroControlTitles[0] }}</p>
                </div>

                {{-- Right/Center: 5 clickable progress bars (01–05) --}}
                <div class="hidden sm:flex flex-1 items-end gap-3 lg:gap-4">
                    @foreach ($heroControlTitles as $barIndex => $barTitle)
                        <button
                            type="button"
                            data-hero-bar
                            data-hero-goto="{{ $barIndex }}"
                            aria-label="Slide {{ str_pad((string) ($barIndex + 1), 2, '0', STR_PAD_LEFT) }}: {{ $barTitle }}"
                            aria-current="{{ $barIndex === 0 ? 'true' : 'false' }}"
                            class="flex-1 flex flex-col gap-1.5 text-left cursor-pointer"
                        >
                            <span data-hero-bar-label class="text-[10.5px] leading-none font-bold tabular-nums {{ $barIndex === 0 ? 'text-white' : 'text-white/45' }}">
                                {{ str_pad((string) ($barIndex + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span data-hero-bar-fill class="block h-1 w-full rounded-full transition-colors duration-300 {{ $barIndex === 0 ? 'bg-[#2457d6]' : 'bg-white/20' }}"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. About Section (Figma Node 2:136) --}}
    <section class="bg-surface-tint py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div data-reveal class="lg:col-span-6 relative">
                    <div class="rounded-[18px] overflow-hidden shadow-xl aspect-4/3">
                        <img src="{{ asset('images/figma/area-workshop.png') }}" alt="Area Workshop Gress Collection Cirebon" class="size-full object-cover">
                    </div>
                    <div class="hidden sm:flex absolute -top-5 -right-5 size-28 rotate-6 rounded-full bg-primary-600 text-white flex-col items-center justify-center shadow-[0_16px_24px_rgba(36,87,214,0.45)]">
                        <span class="text-[9px] font-bold tracking-[1.6px] uppercase">WORKSHOP</span>
                        <span class="font-display font-bold text-[17px] leading-tight">CIREBON</span>
                    </div>
                </div>

                <div data-reveal data-reveal-delay="90" class="lg:col-span-6 space-y-5">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">TENTANG GRESS COLLECTION</span>
                    </div>

                    <h2 class="font-display font-semibold text-3xl sm:text-[40px] sm:leading-[48px] tracking-[-1px] text-brand-900">
                        {{ $aboutPage?->title ?? 'Gress Collection Kaos & Sablon' }}
                    </h2>

                    <p class="text-[15.5px] leading-[28px] text-brand-500">
                        {{ $aboutPage ? \Illuminate\Support\Str::limit($aboutPage->content, 310) : 'Gress Collection Kaos & Sablon merupakan usaha yang bergerak di bidang konveksi, sablon, bordir, dan percetakan di Desa Wanakaya, Kecamatan Gunungjati, Kabupaten Cirebon.' }}
                    </p>

                    <div class="space-y-3 pt-1">
                        <div class="rounded-xl bg-white border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">01</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Pakaian Siap Pakai</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Stok kaos, jaket, dan seragam yang siap dipesan langsung melalui toko online.</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-white border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">02</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Produksi Pesanan Custom</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Penyesuaian bahan, ukuran, warna, sablon, hingga bordir sesuai desain Anda.</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-white border border-border-subtle p-4 flex items-start gap-3.5">
                            <span class="size-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0">03</span>
                            <div>
                                <p class="text-sm font-bold text-brand-900">Kontrol Kualitas Workshop</p>
                                <p class="text-[13px] text-brand-400 mt-0.5">Setiap tahapan produksi dipantau mulai dari pemotongan bahan hingga pemeriksaan akhir.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 flex flex-wrap items-center gap-3">
                        <a href="{{ route('public.about') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-[10px] bg-brand-900 text-white text-[13.5px] font-semibold hover:bg-brand-800 transition">
                            <span>Tentang Kami</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('public.location') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-primary-600 text-primary-600 text-[13.5px] font-semibold hover:bg-primary-50 transition">
                            Kunjungi Workshop
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Services Summary Section (Figma Node 2:209 — Dynamic from `services` table) --}}
    <section class="bg-brand-900 text-white py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-400">LAYANAN KAMI</span>
                    </div>
                    <h2 class="font-display font-semibold text-3xl sm:text-[44px] sm:leading-[50px] tracking-[-1px]">
                        Lima Pilar Produksi untuk Setiap Kebutuhan.
                    </h2>
                    <p class="text-[15px] text-[#a8a8a3]">
                        Dari konveksi pakaian hingga media percetakan, seluruh proses terintegrasi untuk hasil yang konsisten.
                    </p>
                </div>

                <a href="{{ route('public.services') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[13.5px] font-semibold hover:bg-white transition shrink-0">
                    <span>Lihat Semua Layanan</span>
                    <span>&rarr;</span>
                </a>
            </div>

            @php
                $serviceImages = [
                    asset('images/figma/konveksi-seragam.png'),
                    asset('images/figma/workshop-sablon.png'),
                    asset('images/figma/bordir-komputer.png'),
                    asset('images/figma/jaket-varsity.png'),
                    asset('images/figma/percetakan-bisnis.png'),
                ];
            @endphp

            <div class="mt-11 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($services as $idx => $service)
                    <article data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}" class="relative h-[285px] rounded-[18px] overflow-hidden bg-brand-800 border border-white/10 group {{ $idx === 0 ? 'md:col-span-2' : '' }}">
                        <img
                            src="{{ $serviceImages[$idx % count($serviceImages)] }}"
                            alt="{{ $service->name }}"
                            class="absolute inset-0 size-full object-cover group-hover:scale-105 transition duration-500"
                        >
                        <div class="absolute inset-0 bg-gradient-to-b from-brand-900/25 via-brand-900/55 to-brand-900/92"></div>
                        <div class="relative z-10 h-full p-7 flex flex-col justify-end">
                            <p class="text-[10.5px] font-bold tracking-[1.47px] uppercase text-primary-300">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} &middot; LAYANAN GRESS COLLECTION
                            </p>
                            <h3 class="mt-1.5 font-display font-semibold text-2xl text-white">{{ $service->name }}</h3>
                            <p class="mt-1.5 text-[13.5px] text-[#d4d4d0] max-w-lg line-clamp-2">{{ $service->description }}</p>
                            <a href="{{ route('public.services') }}" class="mt-3 inline-flex items-center gap-1.5 text-[13px] font-semibold text-white hover:text-primary-300">
                                <span>Selengkapnya</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach

                {{-- Custom Order CTA Card (Figma Node 2:304) --}}
                <article
                    data-reveal
                    data-reveal-delay="140"
                    class="h-[285px] rounded-[18px] p-7 flex flex-col justify-end text-white"
                    style="background-image: linear-gradient(149deg, #173b8f 4%, #2457d6 96%);"
                >
                    <p class="text-[10.5px] font-bold tracking-[1.47px] uppercase text-white/80">SESUAI SPESIFIKASI ANDA</p>
                    <h3 class="mt-1.5 font-display font-semibold text-2xl">Pesanan Custom</h3>
                    <p class="mt-1.5 text-[13.5px] text-white/90">
                        Kirim spesifikasi ukuran, bahan, dan file desain Anda. Dapatkan penawaran harga transparan sebelum produksi dimulai.
                    </p>
                    <a href="{{ route('public.custom-order') }}" class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-semibold text-white underline underline-offset-4">
                        <span>Mulai Pesanan Custom &rarr;</span>
                    </a>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. Featured Ready Stock Products (Figma Node 2:321 — Dynamic Eager Loaded) --}}
    <section class="bg-white py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">PRODUK UNGGULAN</span>
                    </div>
                    <h2 class="font-display font-semibold text-3xl sm:text-[44px] sm:leading-[50px] tracking-[-1px] text-brand-900">
                        Koleksi Pilihan Siap Pesan.
                    </h2>
                    <p class="text-[15px] text-brand-400">
                        Produk unggulan dengan harga transparan dan ketersediaan stok langsung dari toko online Gress Collection.
                    </p>
                </div>

                <a href="{{ route('public.products') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-[10px] border border-primary-600 text-primary-600 text-[13.5px] font-semibold hover:bg-primary-50 transition shrink-0">
                    <span>Jelajahi Toko</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="mt-11 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuredProducts as $product)
                    <article data-reveal data-reveal-delay="{{ ($loop->index % 4) * 60 }}" class="rounded-xl bg-white border border-border-subtle overflow-hidden flex flex-col hover:shadow-md transition">
                        <div class="h-64 overflow-hidden bg-slate-100">
                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="size-full object-cover">
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-2.5 py-1 text-[11.5px] font-semibold text-[#166534]">
                                    <span class="size-1.5 rounded-full bg-[#166534]"></span>
                                    <span>Stok {{ $product->totalStock() }} pcs</span>
                                </span>
                                <h3 class="mt-3 font-display font-semibold text-[17px] leading-snug text-brand-900">{{ $product->name }}</h3>
                                <p class="mt-1.5 text-[13px] text-brand-400 line-clamp-2">{{ $product->description }}</p>
                            </div>

                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[11px] text-brand-400">Mulai dari</p>
                                    <p class="font-bold text-sm text-brand-900">Rp {{ number_format((float) $product->base_price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('public.products.show', $product->slug) }}" class="text-[13px] font-semibold text-primary-600 hover:text-primary-700">
                                    Lihat &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Portfolio / Galeri Highlight (Dynamic from `portfolios` table) --}}
    <section class="bg-surface-tint py-20 lg:py-24 border-t border-border-subtle">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">GALERI &amp; PORTOFOLIO</span>
                    </div>
                    <h2 class="font-display font-semibold text-3xl sm:text-[42px] sm:leading-[48px] tracking-[-1px] text-brand-900">
                        Karya yang Berbicara Lewat Detail.
                    </h2>
                    <p class="text-[15px] text-brand-400">
                        Dokumentasi hasil produksi nyata Gress Collection untuk komunitas, sekolah, perusahaan, dan instansi.
                    </p>
                </div>

                <a href="{{ route('public.gallery') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-[10px] bg-brand-900 text-white text-[13.5px] font-semibold hover:bg-brand-800 transition shrink-0">
                    <span>Buka Galeri Lengkap</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="mt-11 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($portfolios as $portfolio)
                    <article data-reveal data-reveal-delay="{{ ($loop->index % 3) * 70 }}" class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs group">
                        <div class="h-56 overflow-hidden bg-slate-100">
                            <img src="{{ $portfolio->imageUrl() }}" alt="{{ $portfolio->title }}" class="size-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-primary-600">{{ $portfolio->category }}</span>
                            <h3 class="mt-1 font-display font-semibold text-base text-brand-900">{{ $portfolio->title }}</h3>
                            @if ($portfolio->description)
                                <p class="mt-1.5 text-[13px] text-brand-400 line-clamp-2">{{ $portfolio->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Quick Contact & Location Preview Banner (Figma Node 2:550) --}}
    <section class="bg-white py-16 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div
                data-reveal
                class="rounded-[22px] px-6 sm:px-12 py-12 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-xl"
                style="background-image: linear-gradient(155deg, #171c28 10%, #173b8f 95%);"
            >
                <div class="max-w-2xl space-y-3">
                    <p class="text-[11px] font-bold uppercase tracking-[1.76px] text-primary-300">KONSULTASI &amp; KUNJUNGAN WORKSHOP</p>
                    <h2 class="font-display font-semibold text-2xl sm:text-4xl leading-tight">
                        Siap Mewujudkan Kebutuhan Pakaian &amp; Sablon Anda di Cirebon?
                    </h2>
                    <p class="text-sm sm:text-[15px] text-[#d6e0f5]">
                        Jl. Raya Sunan Gunung Jati No. 05 (No. 347/04), Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151 &bull; Owner: Bapak Selamet Riyadi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="https://wa.me/6281214700434"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-500 transition"
                    >
                        Hubungi WhatsApp (0812-1470-0434)
                    </a>
                    <a
                        href="{{ route('public.location') }}"
                        class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition"
                    >
                        Peta Lokasi Workshop
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
