@extends('layouts.customer')

@section('title', 'Dasbor Pelanggan')
@section('breadcrumb', 'Dasbor')

@section('content')
    {{-- Figma Node 5:10948 — Portal Pelanggan Gradient Welcome Banner --}}
    <div
        class="rounded-[18px] px-6 sm:px-9 py-8 text-white flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-[0_10px_20px_rgba(23,28,40,0.14)]"
        style="background-image: linear-gradient(166deg, #171c28 6%, #173b8f 94%);"
    >
        <div class="max-w-xl space-y-2.5">
            <div class="inline-flex items-center gap-2.5">
                <span class="h-[2px] w-6 rounded bg-primary-500"></span>
                <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">PORTAL PELANGGAN GRESS COLLECTION</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold">Halo, {{ $user->name }}!</h1>
            <p class="text-sm text-[#d6e0f5] leading-relaxed">
                Pantau pesanan pakaian siap pakai, ajukan desain custom sablon/konveksi, dan kelola informasi pengiriman akun Anda dari satu tempat.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('public.products') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.35)] hover:bg-primary-500 transition">
                Belanja Ready Stock
            </a>
            <a href="{{ route('customer.custom-orders.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[13.5px] font-semibold hover:bg-white transition">
                Ajukan Custom Order
            </a>
        </div>
    </div>

    {{-- Customer Summary Metrics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('customer.orders.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Pesanan Ready Stock</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $summary['orders_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Lihat riwayat &amp; status pembayaran &rarr;</p>
        </a>

        <a href="{{ route('customer.custom-orders.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Pesanan Custom</p>
            <p class="mt-2 font-display text-3xl font-bold text-primary-600">{{ $summary['custom_orders_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Pengajuan produksi konveksi &amp; sablon &rarr;</p>
        </a>

        <a href="{{ route('customer.quotations.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Penawaran Menunggu</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $summary['active_quotations_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Tinjau &amp; setujui Quotation &rarr;</p>
        </a>

        <a href="{{ route('customer.cart.index') }}" class="rounded-2xl bg-white border border-border-subtle p-5 hover:border-primary-500 transition block">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Item Keranjang</p>
            <p class="mt-2 font-display text-3xl font-bold text-brand-900">{{ $summary['cart_items_count'] }}</p>
            <p class="mt-1 text-xs text-brand-400">Buka keranjang &amp; checkout &rarr;</p>
        </a>
    </div>

    {{-- Active Production & QC Real-Time Tracking Widget --}}
    @if (! empty($activeCustomProductions) && $activeCustomProductions->isNotEmpty())
        <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-brand-900">Pelacakan Produksi Pesanan Custom Anda</h2>
                    <p class="text-xs text-brand-400">Status pengerjaan terkini dari lantai produksi &amp; Quality Control Gress Collection.</p>
                </div>
                <a href="{{ route('customer.custom-orders.index') }}" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Lihat Semua &rarr;</a>
            </div>

            <div class="divide-y divide-border-subtle">
                @foreach ($activeCustomProductions as $co)
                    @php
                        $prod = $co->productions->first();
                    @endphp
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <p class="font-semibold text-brand-900">
                                <span class="font-mono">{{ $co->order_code }}</span> &mdash; {{ $co->product_type }} ({{ $co->quantity }} pcs)
                            </p>
                            <p class="text-xs text-brand-500 mt-0.5">
                                Tahap Workshop: <strong>{{ $prod ? $prod->status->label() : $co->status->label() }}</strong>
                                @if ($prod?->latestQualityControl)
                                    &bull; QC Terakhir: <strong>{{ $prod->latestQualityControl->result->label() }}</strong>
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('customer.custom-orders.show', $co) }}" class="shrink-0 px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                            Lacak Detail &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Featured Ready Stock Recommendations --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display text-lg font-semibold text-brand-900">Rekomendasi Koleksi Siap Pesan</h2>
                <p class="text-xs text-brand-400">Pilihan produk ready stock langsung dari workshop Gress Collection Cirebon.</p>
            </div>
            <a href="{{ route('public.products') }}" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Lihat Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($featuredProducts as $product)
                <article class="rounded-xl border border-border-subtle overflow-hidden flex flex-col">
                    <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-44 w-full object-cover">
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">
                                Stok {{ $product->totalStock() }} pcs
                            </span>
                            <h3 class="mt-2 font-display font-semibold text-base text-brand-900">{{ $product->name }}</h3>
                        </div>
                        <div class="pt-2 border-t border-border-subtle flex items-center justify-between">
                            <span class="font-bold text-sm text-primary-600">Rp {{ number_format((float) $product->base_price, 0, ',', '.') }}</span>
                            <a href="{{ route('public.products.show', $product->slug) }}" class="text-xs font-semibold text-brand-600 hover:text-primary-600">Detail &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
