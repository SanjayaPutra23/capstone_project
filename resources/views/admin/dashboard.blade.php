@extends('layouts.admin')

@section('title', 'Dasbor Eksekutif Bisnis')
@section('breadcrumb', 'Dasbor Eksekutif')
@section('page_title', 'Ringkasan Eksekutif Bisnis Gress Collection')
@section('page_subtitle', 'Pantau kinerja penjualan terverifikasi, tren pendapatan harian, pesanan custom, produksi workshop, dan stok kritis Gunungjati Cirebon.')

@section('page_actions')
    <a href="{{ route('admin.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Review Custom ({{ $stats['pending_custom_orders_count'] }})
    </a>
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Verifikasi Bayar ({{ $stats['pending_payments_count'] }})
    </a>
    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        Laporan &amp; Ekspor PDF/CSV &rarr;
    </a>
@endsection

@section('content')
    {{-- 5 Executive KPI Cards (FR-REP-01) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <a href="{{ route('admin.reports.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Total Penjualan</p>
            <p class="mt-2 font-display text-2xl font-bold text-brand-900">
                Rp {{ number_format((float) $stats['total_sales'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-emerald-700 font-semibold">
                Estimasi Keuntungan Bln Ini: Rp {{ number_format((float) $stats['monthly_estimated_profit'], 0, ',', '.') }}
            </p>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Jumlah Transaksi</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">
                {{ $stats['valid_transactions_count'] }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                Transaksi valid &bull; {{ $stats['pending_payments_count'] }} menunggu verifikasi
            </p>
        </a>

        <a href="{{ route('admin.custom-orders.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Custom Order Aktif</p>
            <p class="mt-2 font-display text-3xl font-bold text-indigo-700">
                {{ $stats['active_custom_orders_count'] }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                {{ $stats['pending_custom_orders_count'] }} pengajuan baru perlu review &rarr;
            </p>
        </a>

        <a href="{{ route('admin.productions.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-500">Pesanan dalam Produksi</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">
                {{ $stats['active_productions_count'] }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                {{ $stats['unrecorded_costs_count'] }} tiket belum dicatat HPP &rarr;
            </p>
        </a>

        <a href="{{ route('admin.inventories.index', ['low_stock' => 1]) }}" class="rounded-2xl bg-white border {{ $stats['low_stock_count'] > 0 ? 'border-amber-300' : 'border-border-subtle' }} p-5 shadow-2xs hover:border-amber-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Peringatan Stok Menipis</p>
            <p class="mt-2 font-display text-3xl font-bold text-amber-600">{{ $stats['low_stock_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Item inventaris &le; batas minimum &rarr;</p>
        </a>
    </div>

    {{-- Chart.js Sales Trend + Low Stock Alerts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-lg font-semibold text-brand-900">Grafik Tren Penjualan (14 Hari Terakhir)</h2>
                    <p class="text-xs text-brand-400">Pendapatan harian Ready Stock terverifikasi dan Custom Order disetujui.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">
                    Analisis Rentang Tanggal &rarr;
                </a>
            </div>

            <div class="h-72 w-full">
                <canvas
                    id="executive-sales-chart"
                    data-sales-chart
                    data-chart-labels="{{ json_encode($salesTrend['labels']) }}"
                    data-chart-ready="{{ json_encode($salesTrend['ready_stock']) }}"
                    data-chart-custom="{{ json_encode($salesTrend['custom_order']) }}"
                ></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-brand-900">Pantauan Stok Menipis</h2>
                    <p class="text-xs text-brand-400">Deteksi dini bahan baku &amp; produk kritis.</p>
                </div>
                <a href="{{ route('admin.inventories.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Gudang &rarr;</a>
            </div>

            @if ($lowStockItems->isEmpty())
                <p class="text-sm text-brand-400 py-4">Seluruh stok inventaris berada pada batas aman.</p>
            @else
                <ul class="divide-y divide-border-subtle">
                    @foreach ($lowStockItems as $item)
                        <li class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="font-semibold text-brand-900 truncate">{{ $item->name }}</p>
                                <p class="text-xs text-brand-400">{{ $item->category->label() }} &bull; Min: {{ $item->min_stock }} {{ $item->unit }}</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                                Sisa {{ $item->stock }} {{ $item->unit }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Operational & CMS Quick Access Modules --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.costs.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-xs font-bold text-primary-600 uppercase">Biaya Produksi (HPP)</p>
            <p class="mt-2 font-display text-xl font-bold text-brand-900">
                Rp {{ number_format((float) $stats['monthly_production_cost'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-brand-400">Akumulasi HPP bulan berjalan &rarr;</p>
        </a>

        <a href="{{ route('admin.staff.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-xs font-bold text-primary-600 uppercase">Staf Produksi Workshop</p>
            <p class="mt-2 font-display text-xl font-bold text-brand-900">{{ $stats['staff_count'] }} Akun</p>
            <p class="mt-1 text-xs text-brand-400">Kelola operator produksi &amp; QC &rarr;</p>
        </a>

        <a href="{{ route('admin.products.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-xs font-bold text-primary-600 uppercase">Katalog Toko Online</p>
            <p class="mt-2 font-display text-xl font-bold text-brand-900">{{ $stats['products_count'] }} Produk</p>
            <p class="mt-1 text-xs text-brand-400">Kelola produk, foto &amp; varian ukuran &rarr;</p>
        </a>

        <a href="{{ route('admin.cms.pages.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-xs font-bold text-primary-600 uppercase">Konten Website (CMS)</p>
            <p class="mt-2 font-display text-xl font-bold text-brand-900">
                {{ $stats['published_pages_count'] + $stats['services_count'] + $stats['portfolios_count'] }} Konten
            </p>
            <p class="mt-1 text-xs text-brand-400">{{ $stats['published_pages_count'] }} Halaman &bull; {{ $stats['services_count'] }} Layanan &bull; {{ $stats['portfolios_count'] }} Galeri &rarr;</p>
        </a>
    </div>
@endsection
