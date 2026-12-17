@extends('layouts.admin')

@section('title', 'Pemantauan Produksi & Quality Control')
@section('breadcrumb', 'Produksi & QC')
@section('page_title', 'Pemantauan Produksi Workshop & Quality Control')
@section('page_subtitle', 'Pantau antrean produksi, atur prioritas & target penyelesaian, serta awasi hasil pemeriksaan kualitas (QC).')

@section('content')
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3.5">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Total Tiket</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">{{ $workshopStats['total_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Dalam Antrean</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">{{ $workshopStats['queued_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Sedang Dikerjakan</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-primary-600">{{ $workshopStats['in_progress_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-700">Tahap QC</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-indigo-700">{{ $workshopStats['qc_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border {{ $workshopStats['revision_count'] > 0 ? 'border-rose-300' : 'border-border-subtle' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Revisi QC</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-rose-600">{{ $workshopStats['revision_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai Produksi</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-emerald-700">{{ $workshopStats['completed_count'] }}</p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.productions.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua Tahap
            </a>
            @foreach (\App\Enums\ProductionStatus::cases() as $statusCase)
                <a
                    href="{{ route('admin.productions.index', array_filter(['status' => $statusCase->value, 'priority' => $priority, 'q' => $search])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $statusCase->label() }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.productions.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <select name="priority" class="h-9 px-3 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
                <option value="">Semua Prioritas</option>
                @foreach (\App\Services\ProductionService::priorityOptions() as $pKey => $pLabel)
                    <option value="{{ $pKey }}" {{ $priority === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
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
                Saring
            </button>
        </form>
    </div>

    {{-- Productions Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode &amp; Tiket</th>
                        <th class="px-5 py-3.5">Pelanggan &amp; Produk</th>
                        <th class="px-5 py-3.5">Kuantitas</th>
                        <th class="px-5 py-3.5">Prioritas &amp; Tenggat</th>
                        <th class="px-5 py-3.5">Status Tahap</th>
                        <th class="px-5 py-3.5">QC Terakhir</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($productions as $prod)
                        @php
                            $brief = $briefs[$prod->id];
                            $stageBadge = match ($prod->status) {
                                \App\Enums\ProductionStatus::COMPLETED => 'bg-emerald-100 text-emerald-800',
                                \App\Enums\ProductionStatus::REVISION => 'bg-rose-100 text-rose-800',
                                \App\Enums\ProductionStatus::QC => 'bg-indigo-100 text-indigo-800',
                                \App\Enums\ProductionStatus::QUEUED => 'bg-slate-100 text-slate-700',
                                default => 'bg-blue-100 text-blue-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ $prod->status === \App\Enums\ProductionStatus::REVISION ? 'bg-rose-50/35' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $brief['order_code'] }}</p>
                                <p class="text-xs text-brand-400">Produksi #{{ $prod->id }} &bull; {{ $brief['type_label'] }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $brief['product_title'] }}</p>
                                <p class="text-xs text-brand-500">{{ $brief['customer_name'] }} &bull; {{ $brief['printing_type'] }}</p>
                            </td>
                            <td class="px-5 py-4 font-bold text-brand-900">
                                {{ $brief['quantity'] }} pcs
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <span class="font-bold uppercase text-brand-800">{{ \App\Services\ProductionService::priorityLabel($prod->priority) }}</span>
                                <p class="text-brand-400 mt-0.5">
                                    Target: {{ $prod->due_date ? $prod->due_date->format('d M Y') : '-' }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $stageBadge }}">
                                    {{ $prod->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if ($prod->latestQualityControl)
                                    <span class="font-bold {{ $prod->latestQualityControl->result === \App\Enums\QcResult::PASSED ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $prod->latestQualityControl->result->label() }}
                                    </span>
                                    <p class="text-brand-400">
                                        Lolos {{ $prod->latestQualityControl->passed_qty }} / Cacat {{ $prod->latestQualityControl->failed_qty }}
                                    </p>
                                @else
                                    <span class="text-brand-400">Belum diperiksa</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.productions.show', $prod) }}"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                >
                                    Kelola &amp; QC
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-brand-400">
                                Belum ada tiket produksi yang sesuai dengan filter.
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
