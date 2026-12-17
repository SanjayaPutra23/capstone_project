@extends('layouts.admin')

@section('title', 'Manajemen Pesanan Custom & Quotation')
@section('breadcrumb', 'Pesanan Custom')
@section('page_title', 'Manajemen Pesanan Custom & Penawaran Harga')
@section('page_subtitle', 'Tinjau spesifikasi konveksi/sablon pelanggan, minta revisi desain, dan terbitkan Quotation resmi sebelum pesanan masuk antrean produksi.')

@section('content')
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3.5">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Total Pengajuan</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">{{ $summary['total'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border {{ $summary['pending_review'] > 0 ? 'border-amber-300' : 'border-border-subtle' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Perlu Review</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-amber-600">{{ $summary['pending_review'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-orange-700">Menunggu Revisi</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-orange-600">{{ $summary['needs_revision'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Quotation Dikirim</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-indigo-700">{{ $summary['quoted'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Dalam Produksi</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-primary-600">{{ $summary['in_production'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-emerald-700">{{ $summary['completed'] }}</p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.custom-orders.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua
            </a>
            @foreach (\App\Enums\CustomOrderStatus::cases() as $statusCase)
                <a
                    href="{{ route('admin.custom-orders.index', ['status' => $statusCase->value, 'q' => $search]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $statusCase->label() }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.custom-orders.index') }}" class="flex items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari CST-..., jenis produk, atau pelanggan..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-60 sm:w-72"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Custom Orders Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode Custom</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Produk &amp; Metode</th>
                        <th class="px-5 py-3.5">Kuantitas</th>
                        <th class="px-5 py-3.5">Quotation</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($customOrders as $customOrder)
                        @php
                            $badgeClass = match ($customOrder->status) {
                                \App\Enums\CustomOrderStatus::COMPLETED => 'bg-emerald-100 text-emerald-800',
                                \App\Enums\CustomOrderStatus::IN_PRODUCTION, \App\Enums\CustomOrderStatus::APPROVED => 'bg-blue-100 text-blue-800',
                                \App\Enums\CustomOrderStatus::QUOTED => 'bg-indigo-100 text-indigo-800',
                                \App\Enums\CustomOrderStatus::NEEDS_REVISION => 'bg-orange-100 text-orange-800',
                                \App\Enums\CustomOrderStatus::PENDING_REVIEW => 'bg-amber-100 text-amber-800',
                                \App\Enums\CustomOrderStatus::REJECTED => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ $customOrder->status === \App\Enums\CustomOrderStatus::PENDING_REVIEW ? 'bg-amber-50/35' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $customOrder->order_code }}</p>
                                <p class="text-xs text-brand-400">{{ $customOrder->created_at?->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $customOrder->user?->name ?? '-' }}</p>
                                <p class="text-xs text-brand-400">{{ $customOrder->user?->email ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $customOrder->product_type }}</p>
                                <p class="text-xs text-brand-400">
                                    {{ $customOrder->printing_type ?: 'Standar' }}
                                    &bull; {{ $customOrder->files->count() }} file desain
                                </p>
                            </td>
                            <td class="px-5 py-4 font-bold text-brand-900">
                                {{ $customOrder->quantity }} pcs
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if ($customOrder->latestQuotation)
                                    <p class="font-bold text-brand-900">
                                        Rp {{ number_format((float) $customOrder->latestQuotation->estimated_cost, 0, ',', '.') }}
                                    </p>
                                    <p class="text-brand-400">{{ $customOrder->latestQuotation->status->label() }}</p>
                                @else
                                    <span class="text-brand-400">Belum dikirim</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $customOrder->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.custom-orders.show', $customOrder) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                >
                                    Tinjau &amp; Quotation
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-brand-400">Belum ada pengajuan pesanan custom yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customOrders->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $customOrders->links() }}
            </div>
        @endif
    </div>
@endsection
