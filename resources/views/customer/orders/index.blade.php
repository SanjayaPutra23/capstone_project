@extends('layouts.customer')

@section('title', 'Pesanan Saya')
@section('breadcrumb', 'Pesanan Saya')
@section('page_title', 'Riwayat Pesanan Ready Stock')
@section('page_subtitle', 'Pantau status verifikasi pembayaran, pemrosesan pesanan, hingga kesiapan pengambilan/pengiriman.')

@section('content')
    {{-- Status Filter Pills --}}
    <div class="flex flex-wrap items-center gap-2">
        <a
            href="{{ route('customer.orders.index') }}"
            class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
        >
            Semua Pesanan
        </a>
        @foreach (\App\Enums\OrderStatus::cases() as $statusCase)
            <a
                href="{{ route('customer.orders.index', ['status' => $statusCase->value]) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                {{ $statusCase->label() }}
            </a>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Metode</th>
                        <th class="px-5 py-3.5">Total Tagihan</th>
                        <th class="px-5 py-3.5">Status Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($orders as $order)
                        @php
                            $badgeClass = match ($order->status) {
                                \App\Enums\OrderStatus::COMPLETED => 'bg-emerald-100 text-emerald-800',
                                \App\Enums\OrderStatus::PROCESSING, \App\Enums\OrderStatus::READY_FOR_PICKUP => 'bg-blue-100 text-blue-800',
                                \App\Enums\OrderStatus::WAITING_VERIFICATION, \App\Enums\OrderStatus::PENDING_PAYMENT => 'bg-amber-100 text-amber-800',
                                \App\Enums\OrderStatus::REJECTED => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $order->order_code }}</p>
                                <p class="text-xs text-brand-400">{{ $order->items->sum('quantity') }} pcs ({{ $order->items->count() }} varian)</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-brand-600">
                                {{ $order->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-brand-700">
                                {{ $order->delivery_method === 'delivery' ? 'Kirim Alamat' : 'Ambil di Workshop' }}
                            </td>
                            <td class="px-5 py-4 font-bold text-brand-900">
                                Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('customer.orders.show', $order) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                >
                                    Detail &amp; Pembayaran
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-brand-400">
                                Belum ada transaksi pesanan ready stock.
                                <a href="{{ route('public.products') }}" class="text-primary-600 font-semibold hover:underline ml-1">Mulai belanja &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
