@extends('layouts.public')

@section('title', 'Lokasi Workshop')

@section('content')
    {{-- Figma Node 2:3993 — Lokasi Workshop Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-start justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Lokasi Workshop</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">LOKASI WORKSHOP</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Kunjungi Workshop Gress Collection.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Temukan lokasi usaha Gress Collection Kaos &amp; Sablon di jalur utama Gunungjati, Kabupaten Cirebon untuk melihat sampel kain, sablon, maupun pengambilan pesanan langsung.
                </p>
            </div>

            <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase pt-6">
                LOKASI / 06
            </span>
        </div>
    </section>

    {{-- Map + Address Details --}}
    <section class="bg-white py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 rounded-2xl bg-surface-tint border border-border-subtle p-7 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">ALAMAT RESMI</span>
                </div>

                <h2 class="font-display font-semibold text-2xl text-brand-900">
                    Gress Collection, Wanakaya &mdash; Cirebon.
                </h2>

                <div class="space-y-4 text-sm text-brand-600">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Alamat Lengkap</p>
                        <p class="mt-1 font-medium text-brand-900 leading-relaxed">
                            Jl. Raya Sunan Gunung Jati No. 05 (No. 347/04), Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Koordinat GPS</p>
                        <p class="mt-1 font-mono text-xs text-brand-800">-6.665346, 108.539367</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Pemilik Usaha</p>
                        <p class="mt-1 font-medium text-brand-900">Bapak Selamet Riyadi</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Kontak WhatsApp</p>
                        <p class="mt-1 space-x-2">
                            <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary-600 hover:underline">081214700434</a>
                            <span>&bull;</span>
                            <a href="https://wa.me/6282127883011" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary-600 hover:underline">082127883011</a>
                            <span>&bull;</span>
                            <a href="https://wa.me/62898655318" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary-600 hover:underline">0898655318</a>
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <a
                        href="https://www.google.com/maps/dir/?api=1&destination=-6.665346,108.539367"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                    >
                        Petunjuk Arah Google Maps &rarr;
                    </a>
                    <a
                        href="https://wa.me/6281214700434"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle bg-white text-brand-800 text-[13.5px] font-semibold hover:bg-slate-50 transition"
                    >
                        Konfirmasi Kedatangan
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 rounded-2xl overflow-hidden border border-border-subtle shadow-sm bg-slate-100 h-[460px]">
                <iframe
                    title="Peta Lokasi Workshop Gress Collection Kaos & Sablon Cirebon"
                    src="https://maps.google.com/maps?q=-6.665346,108.539367&z=16&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </section>
@endsection
