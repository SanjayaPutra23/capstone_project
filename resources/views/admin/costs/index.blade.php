@extends('layouts.admin')

@section('title', 'Manajemen Biaya Produksi (HPP)')
@section('breadcrumb', 'Biaya Produksi')
@section('page_title', 'Manajemen Biaya Produksi & HPP Workshop')
@section('page_subtitle', 'Catat komponen biaya bahan baku, tenaga kerja, dan operasional per tiket produksi untuk perhitungan estimasi keuntungan yang akurat.')

@section('page_actions')
    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        Lihat Laporan Bisnis &rarr;
    </a>
@endsection

@section('content')
    {{-- Cost KPI Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3.5">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Tiket Tercatat</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">
                {{ $summary['recorded_count'] }} <span class="text-sm font-normal text-brand-400">/ {{ $summary['total_productions'] }}</span>
            </p>
            <p class="text-xs text-amber-700 mt-0.5">{{ $summary['unrecorded_count'] }} tiket belum dicatat</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-500">Total Biaya Bahan</p>
            <p class="mt-1.5 font-display text-xl font-bold text-brand-900">
                Rp {{ number_format($summary['sum_material_cost'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-500">Total Tenaga Kerja</p>
            <p class="mt-1.5 font-display text-xl font-bold text-brand-900">
                Rp {{ number_format($summary['sum_labor_cost'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-500">Biaya Lainnya</p>
            <p class="mt-1.5 font-display text-xl font-bold text-brand-900">
                Rp {{ number_format($summary['sum_other_cost'], 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-2xl bg-white border border-primary-200 bg-primary-50/40 p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-700">Akumulasi Total HPP</p>
            <p class="mt-1.5 font-display text-xl font-bold text-primary-700">
                Rp {{ number_format($summary['sum_total_cost'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.costs.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($costFilter) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua Tiket ({{ $summary['total_productions'] }})
            </a>
            <a
                href="{{ route('admin.costs.index', array_filter(['cost_status' => 'unrecorded', 'status' => $productionStatus, 'q' => $search])) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $costFilter === 'unrecorded' ? 'bg-amber-600 text-white border-amber-600' : 'bg-amber-50 text-amber-800 border-amber-200 hover:border-amber-400' }}"
            >
                Belum Dicatat ({{ $summary['unrecorded_count'] }})
            </a>
            <a
                href="{{ route('admin.costs.index', array_filter(['cost_status' => 'recorded', 'status' => $productionStatus, 'q' => $search])) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $costFilter === 'recorded' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-brand-500 border-border-subtle hover:border-emerald-500' }}"
            >
                Sudah Dicatat ({{ $summary['recorded_count'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.costs.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($costFilter)
                <input type="hidden" name="cost_status" value="{{ $costFilter }}">
            @endif
            <select name="status" class="h-9 px-3 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
                <option value="">Semua Status Produksi</option>
                @foreach (\App\Enums\ProductionStatus::cases() as $statusCase)
                    <option value="{{ $statusCase->value }}" {{ $productionStatus === $statusCase->value ? 'selected' : '' }}>
                        {{ $statusCase->label() }}
                    </option>
                @endforeach
            </select>
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari CST-... / ORD-... / produk..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-56 sm:w-64"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Productions & Costs Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode &amp; Tiket</th>
                        <th class="px-5 py-3.5">Produk &amp; Pelanggan</th>
                        <th class="px-5 py-3.5">Tahap Produksi</th>
                        <th class="px-5 py-3.5">Nilai Pesanan</th>
                        <th class="px-5 py-3.5">Total Biaya (HPP)</th>
                        <th class="px-5 py-3.5">Estimasi Margin</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($productions as $prod)
                        @php
                            $brief = $briefs[$prod->id];
                            $revenue = $revenues[$prod->id] ?? 0.0;
                            $costRecord = $prod->cost;
                            $totalCost = (float) ($costRecord?->total_cost ?? 0);
                            $margin = $revenue - $totalCost;
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ ! $costRecord ? 'bg-amber-50/30' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $brief['order_code'] }}</p>
                                <p class="text-xs text-brand-400">Tiket #{{ $prod->id }} &bull; {{ $brief['quantity'] }} pcs</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $brief['product_title'] }}</p>
                                <p class="text-xs text-brand-500">{{ $brief['customer_name'] }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full bg-surface-tint border border-border-subtle px-2.5 py-0.5 text-xs font-semibold text-brand-700">
                                    {{ $prod->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-semibold text-brand-900">
                                Rp {{ number_format($revenue, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($costRecord)
                                    <p class="font-bold text-brand-900">Rp {{ number_format($totalCost, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-brand-400">
                                        Bahan Rp {{ number_format((float) $costRecord->material_cost, 0, ',', '.') }} &bull;
                                        Upah Rp {{ number_format((float) $costRecord->labor_cost, 0, ',', '.') }}
                                    </p>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                        Belum dicatat
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($costRecord)
                                    <span class="font-bold {{ $margin >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        Rp {{ number_format($margin, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-xs text-brand-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.costs.edit', $prod) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg {{ $costRecord ? 'bg-primary-50 text-primary-700 hover:bg-primary-100' : 'bg-primary-600 text-white hover:bg-primary-700' }} text-xs font-semibold transition"
                                >
                                    {{ $costRecord ? 'Ubah Biaya' : '+ Input Biaya' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-brand-400">
                                Belum ada tiket produksi yang dapat dicatat biayanya.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($productions->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $productions->links() }}
            </div>
        @endif
    </div>
@endsection
