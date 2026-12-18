@extends('layouts.admin')

@section('title', 'Laporan Bisnis & Estimasi Keuntungan')
@section('breadcrumb', 'Laporan Bisnis')
@section('page_title', 'Laporan Penjualan, Biaya Produksi & Estimasi Keuntungan')
@section('page_subtitle', 'Periode Aktif: '.$report['period_label'].' • Hanya mencakup transaksi Ready Stock terverifikasi & Custom Order disetujui.')

@section('page_actions')
    <a
        href="{{ route('admin.reports.export.csv', ['period_start' => $report['period_start'], 'period_end' => $report['period_end']]) }}"
        class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-emerald-600 bg-emerald-50 text-[13px] font-semibold text-emerald-800 hover:bg-emerald-100 transition"
    >
        Unduh CSV (Excel)
    </a>
    <a
        href="{{ route('admin.reports.export.pdf', ['period_start' => $report['period_start'], 'period_end' => $report['period_end']]) }}"
        class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
    >
        Unduh Laporan PDF
    </a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Date Range Filter & Save Snapshot Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4 shadow-2xs">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="period_start" class="block text-xs font-semibold text-brand-600 mb-1">Dari Tanggal</label>
                <input
                    id="period_start"
                    type="date"
                    name="period_start"
                    value="{{ $report['period_start'] }}"
                    required
                    class="h-10 px-3.5 rounded-[10px] border border-[#d0d5dd] text-xs font-semibold text-brand-900"
                >
            </div>
            <div>
                <label for="period_end" class="block text-xs font-semibold text-brand-600 mb-1">Sampai Tanggal</label>
                <input
                    id="period_end"
                    type="date"
                    name="period_end"
                    value="{{ $report['period_end'] }}"
                    required
                    class="h-10 px-3.5 rounded-[10px] border border-[#d0d5dd] text-xs font-semibold text-brand-900"
                >
            </div>
            <button type="submit" class="h-10 px-5 rounded-[10px] bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Tampilkan Laporan
            </button>
        </form>

        <form method="POST" action="{{ route('admin.reports.snapshots.store') }}">
            @csrf
            <input type="hidden" name="period_start" value="{{ $report['period_start'] }}">
            <input type="hidden" name="period_end" value="{{ $report['period_end'] }}">
            <button
                type="submit"
                class="inline-flex items-center justify-center h-10 px-4 rounded-[10px] border border-primary-600 text-primary-700 text-xs font-semibold hover:bg-primary-50 transition"
            >
                Simpan Arsip Snapshot Laporan
            </button>
        </form>
    </div>

    {{-- Financial KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Total Penjualan</p>
            <p class="mt-2 font-display text-2xl font-bold text-brand-900">
                Rp {{ number_format((float) $report['total_sales'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                {{ $report['total_transactions_count'] }} transaksi valid ({{ $report['ready_stock_orders_count'] }} Toko &bull; {{ $report['custom_orders_count'] }} Custom)
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Rincian Kanal Penjualan</p>
            <p class="mt-2 text-sm font-bold text-brand-900">
                Ready Stock: Rp {{ number_format((float) $report['ready_stock_sales'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-sm font-bold text-indigo-700">
                Custom Order: Rp {{ number_format((float) $report['custom_order_sales'], 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Total Biaya Produksi (HPP)</p>
            <p class="mt-2 font-display text-2xl font-bold text-amber-700">
                Rp {{ number_format((float) $report['total_production_cost'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                Bahan Rp {{ number_format((float) $report['material_cost_total'], 0, ',', '.') }} &bull;
                Upah Rp {{ number_format((float) $report['labor_cost_total'], 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-2xl border {{ $report['estimated_profit'] >= 0 ? 'border-emerald-300 bg-emerald-50/40' : 'border-rose-300 bg-rose-50/40' }} p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider {{ $report['estimated_profit'] >= 0 ? 'text-emerald-800' : 'text-rose-800' }}">
                Estimasi Keuntungan
            </p>
            <p class="mt-2 font-display text-2xl font-bold {{ $report['estimated_profit'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                Rp {{ number_format((float) $report['estimated_profit'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-brand-500">Total Penjualan &minus; Total Biaya Produksi</p>
        </div>
    </div>

    {{-- Chart.js Sales Trend Section --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-display text-lg font-semibold text-brand-900">Grafik Tren Penjualan Periode Ini</h2>
                <p class="text-xs text-brand-400">Perbandingan pendapatan Ready Stock terverifikasi dan Custom Order disetujui.</p>
            </div>
            <span class="text-xs font-semibold text-primary-600 uppercase">
                Granularitas: {{ $report['sales_trend']['granularity'] === 'daily' ? 'Harian' : 'Bulanan' }}
            </span>
        </div>

        <div class="h-72 w-full">
            <canvas
                data-sales-chart
                data-chart-labels="{{ json_encode($report['sales_trend']['labels']) }}"
                data-chart-ready="{{ json_encode($report['sales_trend']['ready_stock']) }}"
                data-chart-custom="{{ json_encode($report['sales_trend']['custom_order']) }}"
            ></canvas>
        </div>
    </div>

    {{-- Top Products & Top Custom Categories --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
            <div class="px-6 py-4 border-b border-border-subtle">
                <h2 class="font-display font-semibold text-base text-brand-900">Produk Ready Stock Terlaris</h2>
                <p class="text-xs text-brand-400">Berdasarkan kuantitas terjual dari pesanan terverifikasi.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-tint border-b border-border-subtle font-bold uppercase text-brand-400">
                        <tr>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-4 py-3 text-center">Terjual</th>
                            <th class="px-5 py-3 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($report['top_products'] as $item)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-brand-900">{{ $item['product_name'] }}</p>
                                    <p class="text-[11px] text-brand-400">{{ $item['category_name'] }} &bull; {{ $item['orders_count'] }} pesanan</p>
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold text-brand-900">{{ $item['qty_sold'] }} pcs</td>
                                <td class="px-5 py-3.5 text-right font-bold text-primary-700">
                                    Rp {{ number_format((float) $item['revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-brand-400">Belum ada data produk terjual pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-6 rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
            <div class="px-6 py-4 border-b border-border-subtle">
                <h2 class="font-display font-semibold text-base text-brand-900">Kategori Pesanan Custom Terpopuler</h2>
                <p class="text-xs text-brand-400">Berdasarkan nilai Quotation pesanan custom yang disetujui.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-tint border-b border-border-subtle font-bold uppercase text-brand-400">
                        <tr>
                            <th class="px-5 py-3">Jenis Produk Custom</th>
                            <th class="px-4 py-3 text-center">Volume</th>
                            <th class="px-5 py-3 text-right">Nilai Quotation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($report['top_custom_categories'] as $cat)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-brand-900">{{ $cat['product_type'] }}</p>
                                    <p class="text-[11px] text-brand-400">{{ $cat['orders_count'] }} pengajuan disetujui</p>
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold text-brand-900">{{ $cat['total_quantity'] }} pcs</td>
                                <td class="px-5 py-3.5 text-right font-bold text-indigo-700">
                                    Rp {{ number_format((float) $cat['revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-brand-400">Belum ada pesanan custom disetujui pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Saved Report Snapshots Archive --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
            <div>
                <h2 class="font-display font-semibold text-base text-brand-900">Arsip Snapshot Laporan Tersimpan</h2>
                <p class="text-xs text-brand-400">Rekaman historis hasil perhitungan laporan pada tabel `reports`.</p>
            </div>
            <span class="text-xs font-semibold text-brand-500">{{ $savedSnapshots->count() }} arsip terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-tint border-b border-border-subtle font-bold uppercase text-brand-400">
                    <tr>
                        <th class="px-5 py-3">Periode Laporan</th>
                        <th class="px-5 py-3">Total Penjualan</th>
                        <th class="px-5 py-3">Total Biaya Produksi</th>
                        <th class="px-5 py-3">Estimasi Keuntungan</th>
                        <th class="px-5 py-3">Dibuat Oleh</th>
                        <th class="px-5 py-3 text-right">Tautan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($savedSnapshots as $snap)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-brand-900">
                                {{ $snap->period_start->format('d M Y') }} &ndash; {{ $snap->period_end->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-brand-900">
                                Rp {{ number_format((float) $snap->total_sales, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-amber-700">
                                Rp {{ number_format((float) $snap->total_production_cost, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 font-bold {{ (float) $snap->estimated_profit >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                Rp {{ number_format((float) $snap->estimated_profit, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-brand-500">
                                {{ $snap->generator?->name ?? 'Admin' }} &bull; {{ $snap->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a
                                    href="{{ route('admin.reports.index', ['period_start' => $snap->period_start->toDateString(), 'period_end' => $snap->period_end->toDateString()]) }}"
                                    class="text-primary-600 font-semibold hover:underline"
                                >
                                    Buka Periode &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-brand-400">
                                Belum ada snapshot laporan yang disimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
