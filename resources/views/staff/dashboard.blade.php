@extends('layouts.staff')

@section('title', 'Dasbor Produksi')
@section('page_title', 'Ruang Kerja Produksi Workshop')
@section('page_subtitle', 'Pantauan operasional antrean kerja, tahapan produksi, pemeriksaan kualitas (QC), dan ketersediaan bahan.')

@section('content')
    {{-- Strictly Operational Workshop Metrics (Zero Financial / Price Columns) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('staff.productions.index', ['status' => 'queued']) }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Menunggu Antrean</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $workshopStats['queued_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Pekerjaan siap dijadwalkan potong/cetak &rarr;</p>
        </a>

        <a href="{{ route('staff.productions.index', ['group' => 'active']) }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Sedang Diproduksi</p>
            <p class="mt-2 font-display text-3xl font-bold text-primary-600">{{ $workshopStats['in_progress_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Cutting, Sablon/Bordir &amp; Penjahitan &rarr;</p>
        </a>

        <a href="{{ route('staff.productions.index', ['group' => 'qc']) }}" class="rounded-2xl bg-white border {{ ($workshopStats['revision_count'] ?? 0) > 0 ? 'border-rose-300' : 'border-border-subtle' }} p-5 hover:border-indigo-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Perlu Revisi / QC</p>
            <p class="mt-2 font-display text-3xl font-bold text-indigo-600">
                {{ ($workshopStats['qc_count'] ?? 0) + ($workshopStats['revision_count'] ?? 0) }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                {{ $workshopStats['qc_count'] ?? 0 }} antre QC &bull; {{ $workshopStats['revision_count'] ?? 0 }} revisi cacat &rarr;
            </p>
        </a>

        <a href="{{ route('staff.productions.index', ['status' => 'completed']) }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-emerald-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai Produksi</p>
            <p class="mt-2 font-display text-3xl font-bold text-emerald-600">{{ $workshopStats['completed_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Lolos QC &amp; siap serah terima &rarr;</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-lg font-semibold text-brand-900">Antrean Pekerjaan Workshop</h2>
                    <p class="text-xs text-brand-400 mt-0.5">Daftar pekerjaan produksi terverifikasi di lantai workshop Gunungjati.</p>
                </div>
                <a href="{{ route('staff.productions.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">
                    Semua Antrean &rarr;
                </a>
            </div>

            @if ($recentProductions->isEmpty())
                <div class="rounded-xl bg-surface-tint border border-border-subtle p-6 text-center">
                    <p class="text-sm font-semibold text-brand-700">Belum ada pekerjaan produksi aktif saat ini.</p>
                    <p class="text-xs text-brand-400 mt-1">Pekerjaan baru otomatis masuk setelah penawaran pesanan custom disetujui pelanggan.</p>
                </div>
            @else
                <ul class="divide-y divide-border-subtle">
                    @foreach ($recentProductions as $prod)
                        @php
                            $brief = $briefs[$prod->id] ?? null;
                        @endphp
                        <li class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-brand-900">{{ $brief['order_code'] ?? 'PRD-'.$prod->id }}</span>
                                    <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded bg-slate-100 text-brand-700">
                                        {{ \App\Services\ProductionService::priorityLabel($prod->priority) }}
                                    </span>
                                </div>
                                <p class="text-xs text-brand-600 mt-0.5 truncate">
                                    {{ $brief['product_title'] ?? '-' }} &bull; <strong>{{ $brief['quantity'] ?? 0 }} pcs</strong>
                                    @if ($prod->due_date)
                                        &bull; Target: {{ $prod->due_date->format('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="px-2.5 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-semibold">
                                    {{ $prod->status->label() }}
                                </span>
                                <a
                                    href="{{ route('staff.productions.show', $prod) }}"
                                    class="px-3 py-1.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition"
                                >
                                    Kerjakan
                                </a>
                            </div>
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
