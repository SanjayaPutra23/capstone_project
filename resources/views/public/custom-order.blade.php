@extends('layouts.public')

@section('title', 'Layanan Pesanan Custom')

@section('content')
    {{-- Figma Node 5:8244 — Pesanan Custom Overview --}}
    <section
        class="text-white py-16 lg:py-24"
        style="background-image: linear-gradient(155deg, #171c28 5%, #173b8f 95%);"
    >
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="h-[2px] w-6 rounded bg-primary-400"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">
                        LAYANAN MANUFAKTUR KREATIF &middot; PESANAN CUSTOM
                    </span>
                </div>

                <h1 class="font-display font-bold text-3xl sm:text-5xl leading-tight">
                    Wujudkan Desainmu Bersama Gress Collection.
                </h1>

                <p class="text-base text-[#d6e0f5] leading-relaxed max-w-2xl">
                    Kirim spesifikasi kaos, jaket, seragam PDH/PDL, maupun jersey komunitas beserta file desain Anda. Tim kami meninjau spesifikasi dan menerbitkan penawaran harga resmi secara transparan sebelum masuk ke lantai produksi.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-500 transition">
                            Buka Dasbor Akun &rarr;
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-500 transition">
                            Daftar Akun Pelanggan &rarr;
                        </a>
                    @endauth
                    <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                        Konsultasi Cepat WhatsApp
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 rounded-2xl bg-brand-900/75 border border-white/15 p-6 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-primary-300">3 Tahap Pemesanan Custom Terukur</p>
                <div class="space-y-3 text-sm">
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">01 &middot; Pengajuan Spesifikasi &amp; Desain</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Pilih jenis pakaian, rincian ukuran (S–XXL), metode sablon/bordir, dan unggah file desain.</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">02 &middot; Review Admin &amp; Quotation Resmi</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Admin memverifikasi kelayakan teknis desain dan mengirimkan estimasi biaya resmi untuk Anda setujui.</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">03 &middot; Produksi Workshop &amp; Quality Control</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Pantau tahapan cutting, sablon/bordir, penjahitan, hingga pemeriksaan kualitas akhir.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($orderGuidePage)
        <section class="bg-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-8 rounded-2xl border border-border-subtle bg-surface-tint p-7 space-y-3">
                <h2 class="font-display font-semibold text-2xl text-brand-900">{{ $orderGuidePage->title }}</h2>
                <p class="text-sm leading-relaxed text-brand-500">{{ $orderGuidePage->content }}</p>
            </div>
        </section>
    @endif
@endsection
