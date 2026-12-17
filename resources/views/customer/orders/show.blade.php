@extends('layouts.customer')

@section('title', 'Detail Pesanan '.$order->order_code)
@section('breadcrumb', $order->order_code)
@section('page_title', 'Pesanan '.$order->order_code)
@section('page_subtitle', 'Dibuat pada '.$order->created_at?->format('d M Y, H:i').' WIB')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Rejection Alert Banner --}}
    @if ($order->status === \App\Enums\OrderStatus::REJECTED && $order->latestPayment?->rejection_note)
        <div class="rounded-2xl border border-rose-300 bg-rose-50 p-5 space-y-1.5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-rose-800">Bukti Pembayaran Ditolak Admin</p>
            <p class="text-sm text-rose-900">
                Alasan: <strong>{{ $order->latestPayment->rejection_note }}</strong>
            </p>
            <p class="text-xs text-rose-700">Silakan unggah ulang bukti pembayaran yang valid melalui formulir di samping kanan.</p>
        </div>
    @endif

    {{-- Order Progression Steps --}}
    @php
        $steps = [
            \App\Enums\OrderStatus::PENDING_PAYMENT->value => '1. Pembayaran',
            \App\Enums\OrderStatus::WAITING_VERIFICATION->value => '2. Verifikasi Admin',
            \App\Enums\OrderStatus::PROCESSING->value => '3. Diproses',
            \App\Enums\OrderStatus::READY_FOR_PICKUP->value => '4. Siap Diambil/Dikirim',
            \App\Enums\OrderStatus::COMPLETED->value => '5. Selesai',
        ];
        $orderedKeys = array_keys($steps);
        $currentIndex = array_search($order->status->value, $orderedKeys, true);
    @endphp
    <div class="rounded-2xl bg-white border border-border-subtle p-5">
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
            @foreach ($steps as $key => $label)
                @php
                    $stepIndex = array_search($key, $orderedKeys, true);
                    $isReached = $currentIndex !== false && $stepIndex <= $currentIndex;
                @endphp
                <div class="rounded-xl px-3.5 py-2.5 border text-xs font-semibold {{ $isReached ? 'border-primary-600 bg-primary-50 text-primary-800' : 'border-border-subtle bg-surface-tint text-brand-400' }}">
                    {{ $label }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Order Items & Delivery Info --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
                <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                    <h2 class="font-display font-semibold text-base text-brand-900">Rincian Produk Dipesan</h2>
                    <span class="text-xs font-bold text-primary-600">{{ $order->status->label() }}</span>
                </div>

                <div class="divide-y divide-border-subtle">
                    @foreach ($order->items as $item)
                        <div class="px-6 py-4 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-brand-900">{{ $item->variant?->product?->name ?? 'Produk' }}</p>
                                <p class="text-xs text-brand-400">
                                    Varian: {{ $item->variant?->size }} / {{ $item->variant?->color }}
                                    &bull; Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }} &times; {{ $item->quantity }} pcs
                                </p>
                            </div>
                            <span class="font-bold text-brand-900 shrink-0">
                                Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 bg-surface-tint border-t border-border-subtle flex items-center justify-between">
                    <span class="text-sm font-bold text-brand-700">Total Pembayaran</span>
                    <span class="font-display text-xl font-bold text-primary-600">
                        Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-3 text-sm shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Informasi Pengambilan / Pengiriman</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-brand-400">Metode</p>
                        <p class="font-bold text-brand-900 mt-0.5">
                            {{ $order->delivery_method === 'delivery' ? 'Kirim ke Alamat Tujuan' : 'Ambil Langsung di Workshop Gunungjati' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-brand-400">Alamat Tujuan / Lokasi</p>
                        <p class="font-medium text-brand-800 mt-0.5">
                            {{ $order->delivery_method === 'delivery' ? ($order->shipping_address ?: '-') : 'Jl. Raya Sunan Gunung Jati No. 05, Gunungjati, Cirebon' }}
                        </p>
                    </div>
                </div>
                @if ($order->notes)
                    <div class="pt-2 border-t border-border-subtle text-xs">
                        <p class="text-brand-400">Catatan Pelanggan</p>
                        <p class="text-brand-800 mt-0.5">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment Proof Upload & History --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Status &amp; Bukti Pembayaran</h2>

                @if ($order->latestPayment)
                    @php
                        $latest = $order->latestPayment;
                        $isPdf = $latest->proof && str_ends_with(strtolower($latest->proof), '.pdf');
                    @endphp
                    <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Status Verifikasi</span>
                            <span class="font-bold text-brand-900">{{ $latest->status->label() }}</span>
                        </div>

                        @if ($latest->proof)
                            @if ($isPdf)
                                <a
                                    href="{{ Storage::disk('public')->url($latest->proof) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-border-subtle font-semibold text-primary-600 hover:bg-primary-50"
                                >
                                    Lihat Dokumen PDF Bukti Pembayaran &rarr;
                                </a>
                            @else
                                <a href="{{ Storage::disk('public')->url($latest->proof) }}" target="_blank" rel="noopener noreferrer" class="block">
                                    <img
                                        src="{{ Storage::disk('public')->url($latest->proof) }}"
                                        alt="Bukti pembayaran {{ $order->order_code }}"
                                        class="w-full max-h-60 object-contain rounded-lg border border-border-subtle bg-white"
                                    >
                                </a>
                            @endif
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
                @else
                    <p class="text-xs text-brand-400">Belum ada berkas bukti pembayaran yang diunggah untuk pesanan ini.</p>
                @endif

                @can('uploadPayment', $order)
                    <form
                        method="POST"
                        action="{{ route('customer.orders.payment.upload', $order) }}"
                        enctype="multipart/form-data"
                        class="pt-3 border-t border-border-subtle space-y-3"
                    >
                        @csrf
                        <div>
                            <label for="proof" class="block text-xs font-semibold text-brand-700 mb-1">
                                {{ $order->latestPayment ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran' }}
                                <span class="font-normal text-brand-400">(JPG, JPEG, PNG, PDF maks. 10 MB)</span>
                            </label>
                            <input
                                id="proof"
                                type="file"
                                name="proof"
                                required
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                class="w-full rounded-[10px] border border-[#d0d5dd] bg-white px-3 py-2 text-xs text-brand-700"
                            >
                        </div>
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center min-h-[43px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                        >
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                @endcan
            </div>

            @if ($order->productions->isNotEmpty())
                @php
                    $production = $order->productions->first();
                    $latestQc = $production->latestQualityControl;
                @endphp
                <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display font-semibold text-base text-brand-900">Progres Workshop &amp; QC</h2>
                        <span class="px-2.5 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold">
                            {{ $production->status->label() }}
                        </span>
                    </div>

                    @if ($latestQc)
                        <div class="rounded-xl bg-surface-tint border border-border-subtle p-3 text-xs">
                            <p class="font-bold text-brand-900">Status QC: {{ $latestQc->result->label() }}</p>
                            <p class="text-brand-600 mt-0.5">Lolos: {{ $latestQc->passed_qty }} pcs &bull; Revisi: {{ $latestQc->failed_qty }} pcs</p>
                        </div>
                    @endif

                    <div class="space-y-2 text-xs">
                        @foreach ($production->logs as $log)
                            @php
                                $stepEnum = \App\Enums\ProductionStatus::tryFrom($log->step);
                            @endphp
                            <div class="rounded-lg bg-surface-tint border border-border-subtle p-2.5">
                                <div class="flex items-center justify-between font-semibold text-brand-900">
                                    <span>{{ $stepEnum ? $stepEnum->label() : strtoupper($log->step) }}</span>
                                    <span class="text-[11px] text-brand-400">{{ $log->created_at?->format('d M Y, H:i') }}</span>
                                </div>
                                @if ($log->note)
                                    <p class="text-brand-600 mt-0.5">{{ $log->note }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <a
                href="{{ route('customer.orders.index') }}"
                class="inline-flex items-center text-xs font-semibold text-brand-500 hover:text-brand-900"
            >
                &larr; Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>
@endsection
