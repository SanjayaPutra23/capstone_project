@extends('layouts.customer')

@section('title', 'Keranjang Belanja')
@section('breadcrumb', 'Keranjang Belanja')
@section('page_title', 'Keranjang Belanja Saya')
@section('page_subtitle', 'Periksa varian ukuran, warna, dan kuantitas produk ready stock sebelum melanjutkan checkout.')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($cart->items->isEmpty())
        <div class="rounded-2xl bg-white border border-border-subtle p-10 text-center space-y-4">
            <p class="font-display text-xl font-semibold text-brand-900">Keranjang Belanja Anda Masih Kosong</p>
            <p class="text-sm text-brand-400 max-w-md mx-auto">
                Jelajahi koleksi pakaian siap pakai dari workshop Gress Collection Cirebon dan pilih varian ukuran serta warna sesuai kebutuhan.
            </p>
            <div>
                <a href="{{ route('public.products') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                    Jelajahi Katalog Produk &rarr;
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Cart Items List --}}
            <div class="lg:col-span-8 rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs divide-y divide-border-subtle">
                @foreach ($cart->items as $item)
                    @php
                        $variant = $item->variant;
                        $product = $variant?->product;
                        $unitPrice = (float) ($variant?->price ?? $item->price);
                        $subtotal = $unitPrice * $item->quantity;
                    @endphp
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            @if ($product)
                                <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="size-20 rounded-xl object-cover border border-border-subtle shrink-0">
                            @endif
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">{{ $product?->category?->name ?? 'Ready Stock' }}</p>
                                <h2 class="font-display font-semibold text-base text-brand-900">
                                    @if ($product)
                                        <a href="{{ route('public.products.show', $product->slug) }}" class="hover:text-primary-600">
                                            {{ $product->name }}
                                        </a>
                                    @else
                                        Produk Tidak Tersedia
                                    @endif
                                </h2>
                                <p class="text-xs text-brand-500">
                                    Varian: <strong class="text-brand-800">{{ $variant?->size }} / {{ $variant?->color }}</strong>
                                    &bull; Stok tersedia: <strong>{{ $variant?->stock ?? 0 }} pcs</strong>
                                </p>
                                <p class="text-xs font-semibold text-brand-700">
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }} / pcs
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap sm:flex-col items-end justify-between gap-3 shrink-0">
                            <p class="font-display font-bold text-base text-brand-900">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('customer.cart.items.update', $item) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        max="{{ max(1, (int) ($variant?->stock ?? 1)) }}"
                                        value="{{ $item->quantity }}"
                                        class="h-9 w-16 px-2.5 rounded-lg border border-[#d0d5dd] text-xs font-bold text-brand-900"
                                    >
                                    <button type="submit" class="h-9 px-3 rounded-lg bg-surface-tint border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-100 transition">
                                        Perbarui
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('customer.cart.items.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="h-9 px-3 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Cart Summary --}}
            <div class="lg:col-span-4 rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs">
                <h2 class="font-display font-semibold text-lg text-brand-900">Ringkasan Belanja</h2>

                <div class="space-y-2.5 text-sm border-b border-border-subtle pb-4">
                    <div class="flex items-center justify-between text-brand-500">
                        <span>Total Varian</span>
                        <span class="font-semibold text-brand-900">{{ $cart->items->count() }} item</span>
                    </div>
                    <div class="flex items-center justify-between text-brand-500">
                        <span>Total Kuantitas</span>
                        <span class="font-semibold text-brand-900">{{ $cart->items->sum('quantity') }} pcs</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-brand-600">Total Pembayaran</span>
                    <span class="font-display text-2xl font-bold text-primary-600">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="space-y-2.5 pt-2">
                    <a
                        href="{{ route('customer.checkout.index') }}"
                        class="w-full inline-flex items-center justify-center min-h-[46px] px-5 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                    >
                        Lanjut ke Checkout &rarr;
                    </a>
                    <a
                        href="{{ route('public.products') }}"
                        class="w-full inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50 transition"
                    >
                        + Tambah Produk Lain
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
