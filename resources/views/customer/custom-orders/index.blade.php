@extends('layouts.customer')

@section('title', 'Pesanan Custom Saya')
@section('breadcrumb', 'Pesanan Custom')
@section('page_title', 'Riwayat Pesanan Custom & Konveksi')
@section('page_subtitle', 'Pantau peninjauan desain, permintaan revisi, penawaran harga (Quotation), hingga status produksi workshop.')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('customer.custom-orders.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua
            </a>
            @foreach (\App\Enums\CustomOrderStatus::cases() as $statusCase)
                <a
                    href="{{ route('customer.custom-orders.index', ['status' => $statusCase->value]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $statusCase->label() }}
                </a>
            @endforeach
        </div>

        <a
            href="{{ route('customer.custom-orders.create') }}"
            class="shrink-0 inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
        >
            + Ajukan Custom Order
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode Custom</th>
                        <th class="px-5 py-3.5">Produk &amp; Metode</th>
                        <th class="px-5 py-3.5">Kuantitas</th>
                        <th class="px-5 py-3.5">Penawaran Terakhir</th>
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
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $customOrder->order_code }}</p>
                                <p class="text-xs text-brand-400">{{ $customOrder->created_at?->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $customOrder->product_type }}</p>
                                <p class="text-xs text-brand-400">
                                    {{ $customOrder->printing_type ?: 'Standar' }}
                                    {{ $customOrder->color ? '• '.$customOrder->color : '' }}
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
                                    <span class="text-brand-400">Menunggu estimasi</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $customOrder->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('customer.custom-orders.show', $customOrder) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                >
                                    Detail &amp; Penawaran
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-brand-400">
                                Belum ada pengajuan pesanan custom.
                                <a href="{{ route('customer.custom-orders.create') }}" class="text-primary-600 font-semibold hover:underline ml-1">Ajukan sekarang &rarr;</a>
                            </td>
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
