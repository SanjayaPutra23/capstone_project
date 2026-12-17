@extends('layouts.customer')

@section('title', 'Daftar Penawaran Harga (Quotation)')
@section('breadcrumb', 'Penawaran Harga')
@section('page_title', 'Penawaran Harga Resmi (Quotation)')
@section('page_subtitle', 'Tinjau dan setujui penawaran biaya produksi dari Admin agar pesanan custom Anda masuk ke antrean produksi workshop.')

@section('content')
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Pesanan Custom</th>
                        <th class="px-5 py-3.5">Estimasi Biaya</th>
                        <th class="px-5 py-3.5">Berlaku Sampai</th>
                        <th class="px-5 py-3.5">Status Quotation</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($quotations as $quotation)
                        @php
                            $isExpired = $quotation->status === \App\Enums\QuotationStatus::SENT
                                && $quotation->valid_until !== null
                                && $quotation->valid_until->copy()->endOfDay()->isPast();
                            $badgeClass = match (true) {
                                $quotation->status === \App\Enums\QuotationStatus::APPROVED => 'bg-emerald-100 text-emerald-800',
                                $quotation->status === \App\Enums\QuotationStatus::REJECTED => 'bg-rose-100 text-rose-800',
                                $isExpired || $quotation->status === \App\Enums\QuotationStatus::EXPIRED => 'bg-slate-100 text-slate-700',
                                default => 'bg-indigo-100 text-indigo-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $quotation->customOrder?->order_code }}</p>
                                <p class="text-xs text-brand-500">{{ $quotation->customOrder?->product_type }} ({{ $quotation->customOrder?->quantity }} pcs)</p>
                            </td>
                            <td class="px-5 py-4 font-display font-bold text-brand-900">
                                Rp {{ number_format((float) $quotation->estimated_cost, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-xs text-brand-600">
                                {{ $quotation->valid_until?->format('d M Y') }}
                                @if ($isExpired)
                                    <span class="block text-rose-600 font-semibold">Lewat masa berlaku</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $isExpired ? 'Kedaluwarsa' : $quotation->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($quotation->customOrder)
                                    <a
                                        href="{{ route('customer.custom-orders.show', $quotation->customOrder) }}"
                                        class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                    >
                                        Tinjau Quotation &rarr;
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-brand-400">
                                Belum ada penawaran harga yang diterbitkan oleh Admin untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($quotations->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>
@endsection
