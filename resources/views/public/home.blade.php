@extends('layouts.public')

@section('title', 'Konveksi, Sablon, Bordir & Percetakan Cirebon')

@section('content')
    {{-- 1. Interactive Hero Slider — 5 Slides (Figma Page 1 Node 2:57 + Page 2 Node 8:34907 HeroSlider) --}}
    <section data-hero-slider class="relative overflow-hidden bg-brand-900 text-white">
        {{-- SLIDE 01: Brand Overview (Figma Node 2:57) --}}
        <div
            data-hero-slide
            class="relative min-h-[640px] lg:min-h-[690px] flex items-center"
            style="background-image: linear-gradient(154deg, #171c28 0%, #16264e 55%, #173b8f 100%);"
        >
            <div class="max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[86px] pt-14 pb-20 lg:pt-20 lg:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">
                                KONVEKSI &bull; SABLON &bull; BORDIR &bull; PERCETAKAN
                            </span>
                        </div>

                        <h1 class="font-display font-bold text-4xl sm:text-5xl xl:text-[62px] xl:leading-[68px] tracking-[-1.5px] text-white">
                            Setiap Ide, Kami Wujudkan Menjadi Karya.
                        </h1>

                        <p class="text-base sm:text-[16.5px] leading-[28px] text-[#cfcfcb] max-w-[560px]">
                            Solusi konveksi, sablon, bordir, dan percetakan untuk kebutuhan personal, komunitas, maupun bisnis di Cirebon dan sekitarnya.
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a
                                href="{{ route('public.products') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[50px] px-[26px] rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-700 transition"
                            >
                                <span>Jelajahi Produk</span>
                                <span>&rarr;</span>
                            </a>
                            <a
                                href="{{ route('public.custom-order') }}"
                                class="inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition"
                            >
                                Pesan Custom
                            </a>
                        </div>

                        <div class="pt-7 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl">
                            <div>
                                <p class="text-[11px] font-bold text-primary-300">01</p>
                                <p class="text-[13.5px] font-bold text-white mt-1">Konveksi &amp; Sablon</p>
                                <p class="text-[12px] text-[#9e9e9a] mt-0.5">Kaos, jaket, dan seragam rapi</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-primary-300">02</p>
                                <p class="text-[13.5px] font-bold text-white mt-1">Bordir &amp; Percetakan</p>
                                <p class="text-[12px] text-[#9e9e9a] mt-0.5">Detail identitas visual tahan lama</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-primary-300">03</p>
                                <p class="text-[13.5px] font-bold text-white mt-1">Wanakaya, Cirebon</p>
                                <p class="text-[12px] text-[#9e9e9a] mt-0.5">Workshop produksi langsung</p>
                            </div>
                        </div>
                    </div>

                    {{-- Hero Collage --}}
                    <div class="hidden lg:block lg:col-span-5 relative h-[480px]">
                        <div class="absolute right-4 top-4 w-[80%] h-[390px] rounded-[20px] border border-primary-600/45 bg-primary-600/10"></div>
                        <figure class="relative w-[84%] h-[410px] mt-8 rounded-[18px] overflow-hidden border border-white/15 shadow-2xl">
                            <img src="{{ asset('images/figma/workshop-sablon.png') }}" alt="Workshop Sablon & Konveksi Gress Collection" class="size-full object-cover">
                            <figcaption class="absolute top-4 left-4 backdrop-blur-md bg-brand-900/85 border border-white/15 px-3.5 py-2 rounded-[10px] flex items-center gap-2.5 text-xs font-bold">
                                <span class="text-primary-400">01</span>
                                <span>Workshop Sablon &amp; Konveksi</span>
                            </figcaption>
                        </figure>
                        <figure class="absolute right-0 top-0 w-44 h-36 rounded-[14px] overflow-hidden border-4 border-brand-900 shadow-xl">
                            <img src="{{ asset('images/figma/bordir-komputer.png') }}" alt="Bordir Komputer Presisi" class="size-full object-cover">
                            <span class="absolute bottom-2.5 left-2.5 px-2 py-1 rounded bg-primary-600 text-[9.5px] font-bold tracking-wider uppercase">BORDIR PRESISI</span>
                        </figure>
                        <figure class="absolute right-2 bottom-0 w-56 h-44 rounded-[14px] overflow-hidden border-4 border-brand-900 shadow-2xl">
                            <img src="{{ asset('images/figma/kaos-combed.png') }}" alt="Kaos Cotton Combed Ready Stock" class="size-full object-cover">
                        </figure>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 02: Ready Stock Shop Highlight --}}
        <div data-hero-slide class="hidden relative min-h-[640px] lg:min-h-[690px] flex items-center">
            <img src="{{ asset('images/figma/kaos-combed.png') }}" alt="Koleksi Pakaian Siap Pakai Gress Collection" class="absolute inset-0 size-full object-cover">
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(100deg, rgba(23,28,40,0.95) 4%, rgba(23,42,87,0.88) 38%, rgba(23,59,143,0.75) 68%, rgba(23,28,40,0.58) 96%);"
            ></div>
            <p class="hidden xl:block absolute right-16 top-4 font-display font-extrabold text-[180px] leading-none text-white/5 select-none">02</p>

            <div class="relative z-10 max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[86px] pt-14 pb-20 lg:pt-20 lg:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">TOKO ONLINE READY STOCK</span>
                        </div>
                        <h2 class="font-display font-bold text-4xl sm:text-5xl xl:text-[60px] xl:leading-[66px] tracking-[-1.5px] text-white">
                            Koleksi Pilihan Siap Pesan Tanpa Minimum Order.
                        </h2>
                        <p class="text-base leading-[28px] text-[#d6e0f5] max-w-[540px]">
                            Kaos Cotton Combed 24s/30s, jaket varsity, polo shirt, dan aksesoris berkualitas konveksi dengan stok real-time serta opsi ambil langsung di workshop Gunungjati.
                        </p>
                        <div class="pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('public.products') }}" class="inline-flex items-center justify-center gap-2 min-h-[50px] px-[26px] rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-700 transition">
                                <span>Jelajahi Produk</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('public.location') }}" class="inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Lihat Lokasi Workshop
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 lg:justify-self-end w-full max-w-[390px] rounded-[18px] backdrop-blur-md bg-brand-900/85 border border-[#c5d6ff]/25 border-t-2 border-t-primary-400 p-5 space-y-4 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-primary-600/35 text-[10.5px] font-bold tracking-[1.4px] uppercase text-[#c5d6ff]">KATALOG SIAP PAKAI</span>
                            <span class="font-display font-bold text-lg text-primary-300">02</span>
                        </div>
                        <div class="h-36 rounded-xl overflow-hidden border border-white/15">
                            <img src="{{ asset('images/figma/jaket-varsity.png') }}" alt="Koleksi pakaian ready stock Gress Collection" class="size-full object-cover">
                        </div>
                        <div class="space-y-2.5 text-[13px] text-[#e4ecff]">
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">01</span>
                                <span>Stok ukuran &amp; warna terpantau akurat</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">02</span>
                                <span>Verifikasi pembayaran cepat &amp; aman</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">03</span>
                                <span>Ambil di workshop atau kirim alamat</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 03: Custom Order Slide (Exact Figma Page 2 Node 8:34907 HeroSlider) --}}
        <div data-hero-slide class="hidden relative min-h-[640px] lg:min-h-[690px] flex items-center">
            <img src="{{ asset('images/figma/workshop-sablon.png') }}" alt="Proses sablon manual di workshop Gress Collection" class="absolute inset-0 size-full object-cover">
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(100deg, rgba(23,28,40,0.94) 4%, rgba(23,42,87,0.86) 35%, rgba(23,59,143,0.76) 65%, rgba(23,28,40,0.55) 96%);"
            ></div>
            <p class="hidden xl:block absolute right-16 top-4 font-display font-extrabold text-[180px] leading-none text-white/5 select-none">03</p>

            <div class="relative z-10 max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[86px] pt-14 pb-20 lg:pt-20 lg:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">LAYANAN PESANAN CUSTOM</span>
                        </div>
                        <h2 class="font-display font-bold text-4xl sm:text-5xl xl:text-[60px] xl:leading-[66px] tracking-[-1.5px] text-white">
                            Desain Pilihanmu, Kami Wujudkan.
                        </h2>
                        <p class="text-base leading-[28px] text-[#d6e0f5] max-w-[540px]">
                            Mulai dari ide, desain, spesifikasi, hingga proses produksi. Wujudkan produk sesuai kebutuhan bersama Gress Collection.
                        </p>
                        <div class="pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('public.custom-order') }}" class="inline-flex items-center justify-center gap-2 min-h-[50px] px-[26px] rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-700 transition">
                                <span>Mulai Pesanan Custom</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('public.services') }}" class="inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Pelajari Prosesnya
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 lg:justify-self-end w-full max-w-[390px] rounded-[18px] backdrop-blur-md bg-brand-900/85 border border-[#c5d6ff]/25 border-t-2 border-t-primary-400 p-5 space-y-4 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-primary-600/35 text-[10.5px] font-bold tracking-[1.4px] uppercase text-[#c5d6ff]">PRODUKSI CUSTOM</span>
                            <span class="font-display font-bold text-lg text-primary-300">03</span>
                        </div>
                        <div class="h-36 rounded-xl overflow-hidden border border-white/15">
                            <img src="{{ asset('images/figma/percetakan-bisnis.png') }}" alt="Hasil cetak dan kemasan custom Gress Collection" class="size-full object-cover">
                        </div>
                        <div class="space-y-2.5 text-[13px] text-[#e4ecff]">
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">01</span>
                                <span>Spesifikasi &amp; unggah desain mandiri</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">02</span>
                                <span>Penawaran harga resmi &amp; transparan</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">03</span>
                                <span>Produksi workshop hingga lolos QC</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 04: Konveksi Seragam & Bordir Komputer --}}
        <div data-hero-slide class="hidden relative min-h-[640px] lg:min-h-[690px] flex items-center">
            <img src="{{ asset('images/figma/konveksi-seragam.png') }}" alt="Konveksi Seragam dan Bordir Komputer Gress Collection" class="absolute inset-0 size-full object-cover">
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(100deg, rgba(23,28,40,0.95) 4%, rgba(23,42,87,0.87) 38%, rgba(23,59,143,0.75) 68%, rgba(23,28,40,0.58) 96%);"
            ></div>
            <p class="hidden xl:block absolute right-16 top-4 font-display font-extrabold text-[180px] leading-none text-white/5 select-none">04</p>

            <div class="relative z-10 max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[86px] pt-14 pb-20 lg:pt-20 lg:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">KONVEKSI SERAGAM &amp; BORDIR KOMPUTER</span>
                        </div>
                        <h2 class="font-display font-bold text-4xl sm:text-5xl xl:text-[60px] xl:leading-[66px] tracking-[-1.5px] text-white">
                            Seragam &amp; Bordir Presisi untuk Identitas Tim.
                        </h2>
                        <p class="text-base leading-[28px] text-[#d6e0f5] max-w-[540px]">
                            Pembuatan kemeja PDH/PDL, jaket almamater, rompi lapangan, dan bordir komputer berkerapatan tinggi untuk perusahaan, instansi, sekolah, maupun komunitas.
                        </p>
                        <div class="pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('public.services') }}" class="inline-flex items-center justify-center gap-2 min-h-[50px] px-[26px] rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-700 transition">
                                <span>Lihat Layanan Kami</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('public.gallery') }}" class="inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Lihat Galeri Karya
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 lg:justify-self-end w-full max-w-[390px] rounded-[18px] backdrop-blur-md bg-brand-900/85 border border-[#c5d6ff]/25 border-t-2 border-t-primary-400 p-5 space-y-4 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-primary-600/35 text-[10.5px] font-bold tracking-[1.4px] uppercase text-[#c5d6ff]">STANDAR KONVEKSI</span>
                            <span class="font-display font-bold text-lg text-primary-300">04</span>
                        </div>
                        <div class="h-36 rounded-xl overflow-hidden border border-white/15">
                            <img src="{{ asset('images/figma/bordir-komputer.png') }}" alt="Detail bordir komputer presisi Gress Collection" class="size-full object-cover">
                        </div>
                        <div class="space-y-2.5 text-[13px] text-[#e4ecff]">
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">01</span>
                                <span>Pola ukuran lengkap &amp; jahitan rapi</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">02</span>
                                <span>Bordir komputer tajam &amp; tahan lama</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">03</span>
                                <span>Pemeriksaan Quality Control berlapis</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 05: Sablon Promosi, Percetakan & Workshop Gunungjati Cirebon --}}
        <div data-hero-slide class="hidden relative min-h-[640px] lg:min-h-[690px] flex items-center">
            <img src="{{ asset('images/figma/area-workshop.png') }}" alt="Area Workshop Gress Collection Gunungjati Cirebon" class="absolute inset-0 size-full object-cover">
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(100deg, rgba(23,28,40,0.95) 6%, rgba(23,42,87,0.88) 42%, rgba(23,59,143,0.74) 70%, rgba(23,28,40,0.60) 96%);"
            ></div>
            <p class="hidden xl:block absolute right-16 top-4 font-display font-extrabold text-[180px] leading-none text-white/5 select-none">05</p>

            <div class="relative z-10 max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[86px] pt-14 pb-20 lg:pt-20 lg:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">PERCETAKAN &amp; WORKSHOP CIREBON</span>
                        </div>
                        <h2 class="font-display font-bold text-4xl sm:text-5xl xl:text-[60px] xl:leading-[66px] tracking-[-1.5px] text-white">
                            Produksi Terintegrasi Langsung dari Gunungjati.
                        </h2>
                        <p class="text-base leading-[28px] text-[#d6e0f5] max-w-[540px]">
                            Kaos promosi acara, sablon Plastisol &amp; DTF, hingga percetakan spanduk, baliho, dan media branding bisnis dikerjakan langsung di workshop Wanakaya, Cirebon.
                        </p>
                        <div class="pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('public.contact') }}" class="inline-flex items-center justify-center gap-2 min-h-[50px] px-[26px] rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-700 transition">
                                <span>Konsultasi Pesanan</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="{{ route('public.location') }}" class="inline-flex items-center justify-center min-h-[50px] px-[26px] rounded-[10px] bg-[#dce8ff] border border-[#c5d6ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Kunjungi Workshop
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 lg:justify-self-end w-full max-w-[390px] rounded-[18px] backdrop-blur-md bg-brand-900/85 border border-[#c5d6ff]/25 border-t-2 border-t-primary-400 p-5 space-y-4 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-primary-600/35 text-[10.5px] font-bold tracking-[1.4px] uppercase text-[#c5d6ff]">WORKSHOP LANGSUNG</span>
                            <span class="font-display font-bold text-lg text-primary-300">05</span>
                        </div>
                        <div class="h-36 rounded-xl overflow-hidden border border-white/15">
                            <img src="{{ asset('images/figma/kaos-promosi.png') }}" alt="Kaos promosi dan percetakan Gress Collection" class="size-full object-cover">
                        </div>
                        <div class="space-y-2.5 text-[13px] text-[#e4ecff]">
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">01</span>
                                <span>Sablon manual Plastisol, Rubber &amp; DTF</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">02</span>
                                <span>Spanduk, baliho &amp; media promosi bisnis</span>
                            </div>
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] bg-white/10">
                                <span class="font-bold text-xs text-primary-300">03</span>
                                <span>Jl. Raya Sunan Gunung Jati, Cirebon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Figma Hero Controls: Bottom-left 5 dot indicators + Bottom-right 2 square arrow buttons (no wrapper bar) --}}
        <div class="absolute bottom-6 inset-x-0 z-20 max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-center justify-between pointer-events-none">
            <div class="flex items-center gap-2 pointer-events-auto" role="tablist" aria-label="Indikator slide hero">
                <button type="button" data-hero-dot aria-label="Slide 1" aria-current="true" class="h-2.5 w-8 rounded-full bg-primary-600 cursor-pointer transition-all duration-300"></button>
                <button type="button" data-hero-dot aria-label="Slide 2" aria-current="false" class="h-2.5 w-2.5 rounded-full bg-brand-300/50 hover:bg-brand-200/75 cursor-pointer transition-all duration-300"></button>
                <button type="button" data-hero-dot aria-label="Slide 3" aria-current="false" class="h-2.5 w-2.5 rounded-full bg-brand-300/50 hover:bg-brand-200/75 cursor-pointer transition-all duration-300"></button>
                <button type="button" data-hero-dot aria-label="Slide 4" aria-current="false" class="h-2.5 w-2.5 rounded-full bg-brand-300/50 hover:bg-brand-200/75 cursor-pointer transition-all duration-300"></button>
                <button type="button" data-hero-dot aria-label="Slide 5" aria-current="false" class="h-2.5 w-2.5 rounded-full bg-brand-300/50 hover:bg-brand-200/75 cursor-pointer transition-all duration-300"></button>
            </div>
            <div class="flex items-center gap-2 pointer-events-auto">
                <button type="button" data-hero-prev aria-label="Slide sebelumnya" class="size-9 rounded-lg bg-white/10 border border-white/20 text-white hover:bg-primary-600 hover:border-primary-600 cursor-pointer transition flex items-center justify-center text-sm leading-none">&larr;</button>
                <button type="button" data-hero-next aria-label="Slide berikutnya" class="size-9 rounded-lg bg-white/10 border border-white/20 text-white hover:bg-primary-600 hover:border-primary-600 cursor-pointer transition flex items-center justify-center text-sm leading-none">&rarr;</button>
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
