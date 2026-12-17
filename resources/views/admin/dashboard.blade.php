@extends('layouts.admin')

@section('title', 'Ringkasan Bisnis')
@section('breadcrumb', 'Dasbor')
@section('page_title', 'Ringkasan Bisnis Gress Collection')
@section('page_subtitle', 'Pantau kinerja katalog, konten Company Profile, pesanan, dan stok workshop Gunungjati Cirebon.')

@section('page_actions')
    <a href="{{ route('admin.productions.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Produksi Aktif ({{ $stats['active_productions_count'] }})
    </a>
    <a href="{{ route('admin.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Review Custom Order ({{ $stats['pending_custom_orders_count'] }})
    </a>
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Verifikasi Pesanan ({{ $stats['pending_payments_count'] }})
    </a>
    <a href="{{ route('admin.inventories.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        Inventaris Gudang
    </a>
@endsection

@section('content')
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('admin.products.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Produk Ready Stock</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $stats['products_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Kelola produk &amp; varian ukuran/warna &rarr;</p>
        </a>

        <div class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Konten Website (CMS)</p>
            <p class="mt-2 font-display text-3xl font-bold text-primary-600">
                {{ $stats['published_pages_count'] + $stats['services_count'] + $stats['portfolios_count'] }}
            </p>
            <p class="mt-1 text-xs text-brand-400">
                {{ $stats['published_pages_count'] }} Halaman &bull; {{ $stats['services_count'] }} Layanan &bull; {{ $stats['portfolios_count'] }} Portofolio
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Pesanan &amp; Pembayaran</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">
                {{ $stats['orders_count'] + $stats['custom_orders_count'] }}
            </p>
            <p class="mt-1 text-xs text-brand-400">{{ $stats['pending_payments_count'] }} bukti bayar menunggu verifikasi &rarr;</p>
        </a>

        <a href="{{ route('admin.inventories.index', ['low_stock' => 1]) }}" class="rounded-2xl bg-white border {{ $stats['low_stock_count'] > 0 ? 'border-amber-300' : 'border-border-subtle' }} p-5 shadow-2xs hover:border-amber-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Peringatan Stok Minimum</p>
            <p class="mt-2 font-display text-3xl font-bold text-amber-600">{{ $stats['low_stock_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Item inventaris di bawah batas minimum &rarr;</p>
        </a>
    </div>

    {{-- CMS Quick Access + Low Stock Preview --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-brand-900">Modul Konten Website (CMS)</h2>
                    <p class="text-xs text-brand-400">Perubahan langsung tersinkronisasi dengan website publik Gress Collection.</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Pratinjau Web &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <a href="{{ route('admin.cms.pages.index') }}" class="rounded-xl border border-border-subtle bg-surface-tint p-4 hover:border-primary-500 transition">
                    <p class="text-xs font-bold text-primary-600 uppercase">Halaman Profil</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand-900">{{ $stats['published_pages_count'] }}</p>
                    <p class="mt-1 text-xs text-brand-400">Kelola Tentang Kami &amp; halaman informasi</p>
                </a>

                <a href="{{ route('admin.cms.services.index') }}" class="rounded-xl border border-border-subtle bg-surface-tint p-4 hover:border-primary-500 transition">
                    <p class="text-xs font-bold text-primary-600 uppercase">Layanan Usaha</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand-900">{{ $stats['services_count'] }}</p>
                    <p class="mt-1 text-xs text-brand-400">Konveksi, Sablon, Bordir &amp; Percetakan</p>
                </a>

                <a href="{{ route('admin.cms.portfolios.index') }}" class="rounded-xl border border-border-subtle bg-surface-tint p-4 hover:border-primary-500 transition">
                    <p class="text-xs font-bold text-primary-600 uppercase">Galeri Portofolio</p>
                    <p class="mt-2 font-display text-2xl font-bold text-brand-900">{{ $stats['portfolios_count'] }}</p>
                    <p class="mt-1 text-xs text-brand-400">Unggah &amp; kurasi foto hasil produksi</p>
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 rounded-2xl bg-white border border-border-subtle p-6 space-y-4">
            <div>
                <h2 class="font-display text-lg font-semibold text-brand-900">Pantauan Stok Menipis</h2>
                <p class="text-xs text-brand-400">Deteksi dini bahan baku &amp; kaos polos workshop.</p>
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
@endsection
