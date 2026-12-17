@extends('layouts.admin')

@section('title', 'Pesanan & Verifikasi Pembayaran')
@section('breadcrumb', 'Pesanan & Pembayaran')
@section('page_title', 'Manajemen Pesanan & Verifikasi Pembayaran')
@section('page_subtitle', 'Verifikasi bukti transfer pelanggan untuk memotong stok varian & gudang secara atomik, serta kelola pemenuhan pesanan.')

@section('content')
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3.5">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Total Pesanan</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">{{ $summary['total'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border {{ $summary['waiting_verification'] > 0 ? 'border-amber-300' : 'border-border-subtle' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Perlu Verifikasi</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-amber-600">{{ $summary['waiting_verification'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Diproses</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-primary-600">{{ $summary['processing'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Siap Diambil/Kirim</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-indigo-700">{{ $summary['ready_for_pickup'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-emerald-700">{{ $summary['completed'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Ditolak</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-rose-600">{{ $summary['rejected'] }}</p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.orders.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua
            </a>
            @foreach (\App\Enums\OrderStatus::cases() as $statusCase)
                <a
                    href="{{ route('admin.orders.index', ['status' => $statusCase->value, 'q' => $search]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $statusCase->label() }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari kode ORD-... atau nama pelanggan..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-60 sm:w-72"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Metode</th>
                        <th class="px-5 py-3.5">Total Tagihan</th>
                        <th class="px-5 py-3.5">Bukti Bayar</th>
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
                                \App\Enums\OrderStatus::WAITING_VERIFICATION => 'bg-amber-100 text-amber-800',
                                \App\Enums\OrderStatus::REJECTED => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ $order->status === \App\Enums\OrderStatus::WAITING_VERIFICATION ? 'bg-amber-50/35' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $order->order_code }}</p>
                                <p class="text-xs text-brand-400">{{ $order->created_at?->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $order->user?->name ?? '-' }}</p>
                                <p class="text-xs text-brand-400">{{ $order->user?->email ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-brand-700">
                                {{ $order->delivery_method === 'delivery' ? 'Kirim Alamat' : 'Ambil Workshop' }}
                            </td>
                            <td class="px-5 py-4 font-bold text-brand-900">
                                Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if ($order->latestPayment)
                                    <span class="font-semibold text-brand-800">{{ $order->latestPayment->status->label() }}</span>
                                @else
                                    <span class="text-brand-400">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.orders.show', $order) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                >
                                    Tinjau &amp; Verifikasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-brand-400">Belum ada data pesanan ready stock yang sesuai dengan filter.</td>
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
