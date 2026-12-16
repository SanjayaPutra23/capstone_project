@extends('layouts.public')

@section('title', 'Layanan Produksi')

@section('content')
    {{-- Figma Node 2:2364 — Layanan Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-start justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Layanan</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">LAYANAN WORKSHOP</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Dikerjakan Presisi dari Konsep Hingga Selesai.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Layanan terintegrasi di workshop Gress Collection Cirebon untuk menghasilkan pakaian dan media promosi yang konsisten.
                </p>
            </div>

            <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase pt-6">
                LAYANAN / 03
            </span>
        </div>
    </section>

    {{-- Dynamic Services List --}}
    <section class="bg-white py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] space-y-10">
            @php
                $servicePhotos = [
                    asset('images/figma/konveksi-seragam.png'),
                    asset('images/figma/workshop-sablon.png'),
                    asset('images/figma/bordir-komputer.png'),
                    asset('images/figma/jaket-varsity.png'),
                    asset('images/figma/percetakan-bisnis.png'),
                ];
            @endphp

            @forelse ($services as $index => $service)
                <article class="rounded-2xl border border-border-subtle bg-white p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-2xs">
                    <div class="lg:col-span-5 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}">
                        <div class="h-64 sm:h-72 rounded-xl overflow-hidden bg-slate-100">
                            <img src="{{ $servicePhotos[$index % count($servicePhotos)] }}" alt="{{ $service->name }}" class="size-full object-cover">
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-4 {{ $index % 2 === 1 ? 'lg:order-1' : '' }}">
                        <p class="text-[11px] font-bold uppercase tracking-[1.6px] text-primary-600">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} &middot; LAYANAN GRESS COLLECTION
                        </p>
                        <h2 class="font-display font-semibold text-2xl sm:text-3xl text-brand-900">{{ $service->name }}</h2>
                        <p class="text-[15px] leading-[27px] text-brand-500">{{ $service->description }}</p>

                        <div class="pt-2 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs font-medium text-brand-600">
                            <div class="rounded-lg bg-surface-tint px-3.5 py-2.5 border border-border-subtle">Pemilihan bahan sesuai anggaran</div>
                            <div class="rounded-lg bg-surface-tint px-3.5 py-2.5 border border-border-subtle">Ukuran lengkap S s.d. ukuran khusus</div>
                            <div class="rounded-lg bg-surface-tint px-3.5 py-2.5 border border-border-subtle">Pemeriksaan kualitas akhir (QC)</div>
                        </div>

                        <div class="pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ route('public.custom-order') }}" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold hover:bg-primary-700 transition">
                                Ajukan Pesanan Custom &rarr;
                            </a>
                            <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] border border-border-subtle text-brand-700 text-[13.5px] font-semibold hover:bg-slate-50 transition">
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-border-subtle p-10 text-center text-brand-400">
                    Belum ada layanan yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </section>
@endsection
