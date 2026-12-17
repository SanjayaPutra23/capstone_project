@extends('layouts.customer')

@section('title', 'Checkout Pesanan Ready Stock')
@section('breadcrumb', 'Checkout')
@section('page_title', 'Checkout Pesanan Ready Stock')
@section('page_subtitle', 'Pilih metode pengambilan/pengiriman dan unggah bukti transfer pembayaran pesanan Anda.')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('customer.checkout.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
    >
        @csrf

        {{-- Left Column: Delivery & Payment Details --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs">
                <h2 class="font-display font-semibold text-lg text-brand-900">1. Metode Pengambilan / Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <label class="flex items-start gap-3 rounded-xl border border-border-subtle p-4 cursor-pointer hover:border-primary-500 transition bg-surface-tint/50">
                        <input
                            type="radio"
                            name="delivery_method"
                            value="pickup"
                            {{ old('delivery_method', 'pickup') === 'pickup' ? 'checked' : '' }}
                            class="mt-1 size-4 text-primary-600"
                        >
                        <div>
                            <p class="font-semibold text-sm text-brand-900">Ambil di Workshop</p>
                            <p class="text-xs text-brand-400 mt-0.5">Jl. Raya Sunan Gunung Jati No. 05, Gunungjati, Cirebon.</p>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 rounded-xl border border-border-subtle p-4 cursor-pointer hover:border-primary-500 transition bg-surface-tint/50">
                        <input
                            type="radio"
                            name="delivery_method"
                            value="delivery"
                            {{ old('delivery_method') === 'delivery' ? 'checked' : '' }}
                            class="mt-1 size-4 text-primary-600"
                        >
                        <div>
                            <p class="font-semibold text-sm text-brand-900">Kirim ke Alamat Tujuan</p>
                            <p class="text-xs text-brand-400 mt-0.5">Dikirim melalui kurir ekspedisi ke alamat lengkap Anda.</p>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="shipping_address" class="block text-xs font-semibold text-brand-600 mb-1">
                        Alamat Pengiriman Lengkap <span class="text-brand-400 font-normal">(Wajib diisi bila memilih Kirim ke Alamat)</span>
                    </label>
                    <textarea
                        id="shipping_address"
                        name="shipping_address"
                        rows="3"
                        placeholder="Nama jalan, nomor rumah, RT/RW, desa/kelurahan, kecamatan, kota/kabupaten, kode pos..."
                        class="w-full p-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                    >{{ old('shipping_address', $user->address) }}</textarea>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-brand-600 mb-1">Catatan Pesanan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Catatan tambahan untuk tim admin/gudang Gress Collection..."
                        class="w-full p-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                    >{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div>
                    <h2 class="font-display font-semibold text-lg text-brand-900">2. Pembayaran &amp; Bukti Transfer</h2>
                    <p class="text-xs text-brand-400 mt-0.5">Anda dapat mengunggah bukti pembayaran sekarang atau setelah pesanan dibuat pada halaman Detail Pesanan.</p>
                </div>

                <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-1.5 text-xs text-brand-700">
                    <p class="font-bold text-brand-900 uppercase tracking-wider">Rekening Resmi Gress Collection Cirebon</p>
                    <p>Bank BRI / Mandiri / BCA a.n. <strong>Selamet Riyadi (Gress Collection)</strong></p>
                    <p>Konfirmasi WhatsApp: <strong>0812-1470-0434</strong></p>
                </div>

                <div>
                    <label for="payment_proof" class="block text-xs font-semibold text-brand-600 mb-1">
                        Unggah Bukti Pembayaran (Opsional — Format JPG, JPEG, PNG, PDF maks. 10 MB)
                    </label>
                    <input
                        id="payment_proof"
                        type="file"
                        name="payment_proof"
                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                        class="w-full rounded-[10px] border border-[#d0d5dd] bg-white px-3.5 py-2.5 text-xs text-brand-700"
                    >
                </div>
            </div>
        </div>

        {{-- Right Column: Order Items Summary --}}
        <div class="lg:col-span-5 rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs">
            <h2 class="font-display font-semibold text-lg text-brand-900">Ringkasan Item Pesanan</h2>

            <div class="divide-y divide-border-subtle max-h-96 overflow-y-auto">
                @foreach ($cart->items as $item)
                    @php
                        $unitPrice = (float) ($item->variant?->price ?? $item->price);
                    @endphp
                    <div class="py-3 flex items-start justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-brand-900 truncate">{{ $item->variant?->product?->name }}</p>
                            <p class="text-xs text-brand-400">
                                {{ $item->variant?->size }} / {{ $item->variant?->color }} &times; {{ $item->quantity }} pcs
                            </p>
                        </div>
                        <span class="font-semibold text-brand-900 shrink-0">
                            Rp {{ number_format($unitPrice * $item->quantity, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-border-subtle flex items-center justify-between">
                <span class="text-sm font-bold text-brand-700">Total Tagihan</span>
                <span class="font-display text-2xl font-bold text-primary-600">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </span>
            </div>

            <div class="space-y-2.5">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                >
                    Buat Pesanan Sekarang
                </button>
                <a
                    href="{{ route('customer.cart.index') }}"
                    class="w-full inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle text-xs font-semibold text-brand-600 hover:bg-slate-50 transition"
                >
                    &larr; Kembali ke Keranjang
                </a>
            </div>
        </div>
    </form>
@endsection
