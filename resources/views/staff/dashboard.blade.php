@extends('layouts.staff')

@section('title', 'Dasbor Produksi')
@section('page_title', 'Ruang Kerja Produksi Workshop')
@section('page_subtitle', 'Pantauan operasional antrean kerja, tahapan produksi, pemeriksaan kualitas (QC), dan ketersediaan bahan.')

@section('content')
    {{-- Strictly Operational Workshop Metrics (Zero Financial / Price Columns) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-border-subtle p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Menunggu Antrean</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $workshopStats['queued_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Pekerjaan siap dijadwalkan potong/cetak</p>
        </div>

        <div class="rounded-2xl bg-white border border-border-subtle p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Sedang Dikerjakan</p>
            <p class="mt-2 font-display text-3xl font-bold text-primary-600">{{ $workshopStats['in_progress_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Cutting, Sablon/Bordir, Jahit &amp; Revisi</p>
        </div>

        <div class="rounded-2xl bg-white border border-border-subtle p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Pemeriksaan Kualitas (QC)</p>
            <p class="mt-2 font-display text-3xl font-bold text-indigo-600">{{ $workshopStats['qc_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Menunggu pengecekan kelayakan hasil</p>
        </div>

        <div class="rounded-2xl bg-white border border-border-subtle p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai Produksi</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-600">{{ $workshopStats['completed_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Lolos QC &amp; siap serah terima</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6">
            <h2 class="font-display text-lg font-semibold text-brand-900">Antrean Pekerjaan Workshop</h2>
            <p class="text-xs text-brand-400 mt-0.5">Daftar pekerjaan produksi terbaru di lantai workshop Gunungjati.</p>

            @if ($recentProductions->isEmpty())
                <div class="mt-5 rounded-xl bg-surface-tint border border-border-subtle p-6 text-center">
                    <p class="text-sm font-semibold text-brand-700">Belum ada pekerjaan produksi aktif saat ini.</p>
                    <p class="text-xs text-brand-400 mt-1">Pekerjaan baru akan otomatis muncul saat pesanan terverifikasi masuk ke antrean produksi (Phase 6).</p>
                </div>
            @else
                <ul class="mt-4 divide-y divide-border-subtle">
                    @foreach ($recentProductions as $prod)
                        <li class="py-3 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-semibold text-brand-900">Produksi #{{ $prod->id }} ({{ $prod->reference_type->label() }})</p>
                                <p class="text-xs text-brand-400">Prioritas: {{ strtoupper($prod->priority) }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-semibold">
                                {{ $prod->status->label() }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-2xl bg-white border border-border-subtle p-6">
            <h2 class="font-display text-lg font-semibold text-brand-900">Ketersediaan Bahan Kritis</h2>
            <p class="text-xs text-brand-400 mt-0.5">Kuantitas stok bahan baku &amp; kaos polos yang mendekati batas minimum.</p>

            @if ($lowStockMaterials->isEmpty())
                <p class="mt-4 text-sm text-brand-400">Stok bahan operasional aman.</p>
            @else
                <ul class="mt-4 divide-y divide-border-subtle">
                    @foreach ($lowStockMaterials as $mat)
                        <li class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="font-semibold text-brand-900 truncate">{{ $mat->name }}</p>
                                <p class="text-xs text-brand-400">{{ $mat->category->label() }} (Min: {{ $mat->min_stock }} {{ $mat->unit }})</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                                {{ $mat->stock }} {{ $mat->unit }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
