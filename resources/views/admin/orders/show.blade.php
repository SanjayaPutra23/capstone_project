@extends('layouts.admin')

@section('title', 'Verifikasi Pesanan '.$order->order_code)
@section('breadcrumb', $order->order_code)
@section('page_title', 'Detail & Verifikasi Pesanan '.$order->order_code)
@section('page_subtitle', 'Pelanggan: '.($order->user?->name ?? '-').' • Dibuat pada '.$order->created_at?->format('d M Y, H:i').' WIB')

@section('page_actions')
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        &larr; Kembali ke Daftar Pesanan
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Order Items, Stock Availability, & Customer Details --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
                <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                    <h2 class="font-display font-semibold text-base text-brand-900">Rincian Item &amp; Ketersediaan Stok</h2>
                    <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold">
                        {{ $order->status->label() }}
                    </span>
                </div>

                <div class="divide-y divide-border-subtle">
                    @foreach ($order->items as $item)
                        @php
                            $variant = $item->variant;
                            $inventory = $variant?->inventory;
                        @endphp
                        <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                            <div class="space-y-1">
                                <p class="font-semibold text-brand-900">{{ $variant?->product?->name ?? 'Produk' }}</p>
                                <p class="text-xs text-brand-500">
                                    Varian: <strong>{{ $variant?->size }} / {{ $variant?->color }}</strong>
                                    &bull; Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }} &times; <strong>{{ $item->quantity }} pcs</strong>
                                </p>
                                <p class="text-[11.5px] text-brand-400">
                                    Stok Varian Saat Ini: <strong class="{{ ($variant?->stock ?? 0) >= $item->quantity ? 'text-emerald-700' : 'text-rose-600' }}">{{ $variant?->stock ?? 0 }} pcs</strong>
                                    @if ($inventory)
                                        &bull; Gudang ({{ $inventory->name }}): <strong class="{{ $inventory->stock >= $item->quantity ? 'text-emerald-700' : 'text-rose-600' }}">{{ $inventory->stock }} {{ $inventory->unit }}</strong>
                                    @endif
                                </p>
                            </div>
                            <span class="font-bold text-brand-900 shrink-0">
                                Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 bg-surface-tint border-t border-border-subtle flex items-center justify-between">
                    <span class="text-sm font-bold text-brand-700">Total Tagihan Pesanan</span>
                    <span class="font-display text-xl font-bold text-primary-600">
                        Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs text-xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Data Pelanggan &amp; Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-brand-400">Nama Pelanggan</p>
                        <p class="font-bold text-brand-900 text-sm mt-0.5">{{ $order->user?->name ?? '-' }}</p>
                        <p class="text-brand-500">{{ $order->user?->email }} {{ $order->user?->phone ? '• '.$order->user->phone : '' }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Metode Pengambilan / Pengiriman</p>
                        <p class="font-bold text-brand-900 text-sm mt-0.5">
                            {{ $order->delivery_method === 'delivery' ? 'Kirim ke Alamat Tujuan' : 'Ambil di Workshop Gunungjati' }}
                        </p>
                        <p class="text-brand-600 mt-0.5">
                            {{ $order->delivery_method === 'delivery' ? ($order->shipping_address ?: '-') : 'Jl. Raya Sunan Gunung Jati No. 05, Cirebon' }}
                        </p>
                    </div>
                </div>

                @if ($order->notes)
                    <div class="pt-3 border-t border-border-subtle">
                        <p class="text-brand-400">Catatan Pelanggan</p>
                        <p class="text-brand-800 mt-0.5">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Payment Proof Verification & Order Status Progression --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Verifikasi Bukti Pembayaran</h2>

                @if ($order->latestPayment)
                    @php
                        $latest = $order->latestPayment;
                        $isPdf = $latest->proof && str_ends_with(strtolower($latest->proof), '.pdf');
                    @endphp
                    <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Status Pembayaran</span>
                            <span class="font-bold text-brand-900">{{ $latest->status->label() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Nominal Tercatat</span>
                            <span class="font-bold text-brand-900">Rp {{ number_format((float) $latest->amount, 0, ',', '.') }}</span>
                        </div>

                        @if ($latest->proof)
                            @if ($isPdf)
                                <a
                                    href="{{ Storage::disk('public')->url($latest->proof) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-border-subtle font-semibold text-primary-600 hover:bg-primary-50"
                                >
                                    Buka Dokumen PDF Bukti Transfer &rarr;
                                </a>
                            @else
                                <a href="{{ Storage::disk('public')->url($latest->proof) }}" target="_blank" rel="noopener noreferrer" class="block">
                                    <img
                                        src="{{ Storage::disk('public')->url($latest->proof) }}"
                                        alt="Bukti pembayaran {{ $order->order_code }}"
                                        class="w-full max-h-64 object-contain rounded-lg border border-border-subtle bg-white"
                                    >
                                </a>
                            @endif
                        @endif

                        @if ($latest->rejection_note)
                            <div class="rounded-lg bg-rose-50 border border-rose-200 p-2.5 text-rose-800">
                                <strong>Catatan Penolakan:</strong> {{ $latest->rejection_note }}
                            </div>
                        @endif

                        @if ($latest->verified_at)
                            <p class="text-brand-400">
                                Diperiksa pada {{ $latest->verified_at->format('d M Y, H:i') }}
                                @if ($latest->verifier)
                                    oleh <strong>{{ $latest->verifier->name }}</strong>
                                @endif
                            </p>
                        @endif
                    </div>

                    @if (
                        in_array($order->status, [\App\Enums\OrderStatus::WAITING_VERIFICATION, \App\Enums\OrderStatus::PENDING_PAYMENT], true)
                        && $latest->status === \App\Enums\PaymentStatus::PENDING
                        && ! empty($latest->proof)
                    )
                        <div class="pt-3 border-t border-border-subtle space-y-4">
                            <form method="POST" action="{{ route('admin.orders.payment.verify', $order) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition"
                                >
                                    Verifikasi Pembayaran Valid &amp; Potong Stok
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.orders.payment.reject', $order) }}" class="space-y-2.5">
                                @csrf
                                <label for="rejection_note" class="block text-xs font-semibold text-brand-700">
                                    Tolak Bukti Pembayaran (Tanpa Memotong Stok)
                                </label>
                                <textarea
                                    id="rejection_note"
                                    name="rejection_note"
                                    rows="2"
                                    required
                                    placeholder="Tuliskan alasan penolakan (contoh: nominal tidak sesuai atau foto buram)..."
                                    class="w-full p-2.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900"
                                >{{ old('rejection_note') }}</textarea>
                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center min-h-[40px] px-4 rounded-[10px] bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition"
                                >
                                    Tolak Pembayaran
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <p class="text-xs text-brand-400">Pelanggan belum mengunggah berkas bukti pembayaran untuk pesanan ini.</p>
                @endif
            </div>

            {{-- Fulfillment Status Progression --}}
            @if (in_array($order->status, [
                \App\Enums\OrderStatus::PROCESSING,
                \App\Enums\OrderStatus::READY_FOR_PICKUP,
                \App\Enums\OrderStatus::COMPLETED,
            ], true))
                <form
                    method="POST"
                    action="{{ route('admin.orders.status.update', $order) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    @method('PATCH')
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Perbarui Status Pemenuhan Pesanan</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Ubah progres pemenuhan setelah pembayaran terverifikasi.</p>
                    </div>

                    <select name="status" class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-900">
                        <option value="{{ \App\Enums\OrderStatus::PROCESSING->value }}" {{ $order->status === \App\Enums\OrderStatus::PROCESSING ? 'selected' : '' }}>
                            {{ \App\Enums\OrderStatus::PROCESSING->label() }}
                        </option>
                        <option value="{{ \App\Enums\OrderStatus::READY_FOR_PICKUP->value }}" {{ $order->status === \App\Enums\OrderStatus::READY_FOR_PICKUP ? 'selected' : '' }}>
                            {{ \App\Enums\OrderStatus::READY_FOR_PICKUP->label() }}
                        </option>
                        <option value="{{ \App\Enums\OrderStatus::COMPLETED->value }}" {{ $order->status === \App\Enums\OrderStatus::COMPLETED ? 'selected' : '' }}>
                            {{ \App\Enums\OrderStatus::COMPLETED->label() }}
                        </option>
                        <option value="{{ \App\Enums\OrderStatus::CANCELLED->value }}">
                            {{ \App\Enums\OrderStatus::CANCELLED->label() }}
                        </option>
                    </select>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700 transition"
                    >
                        Simpan Status Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
