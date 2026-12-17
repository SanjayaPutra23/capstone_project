@extends('layouts.staff')

@section('title', 'Antrean & Progres Produksi Workshop')
@section('page_title', 'Antrean & Progres Produksi Workshop')
@section('page_subtitle', 'Kelola tahapan pemotongan bahan, sablon/bordir, penjahitan, hingga pemeriksaan kualitas (QC) akhir.')

@section('content')
    {{-- Non-Financial Workshop Counters --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Dalam Antrean</p>
            <p class="mt-1 font-display text-2xl font-bold text-brand-900">{{ $workshopStats['queued_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Lini Produksi</p>
            <p class="mt-1 font-display text-2xl font-bold text-primary-600">{{ $workshopStats['in_progress_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Tahap QC</p>
            <p class="mt-1 font-display text-2xl font-bold text-indigo-600">{{ $workshopStats['qc_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border {{ $workshopStats['revision_count'] > 0 ? 'border-rose-300' : 'border-border-subtle' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Revisi Cacat</p>
            <p class="mt-1 font-display text-2xl font-bold text-rose-600">{{ $workshopStats['revision_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai QC</p>
            <p class="mt-1 font-display text-2xl font-bold text-emerald-600">{{ $workshopStats['completed_count'] }}</p>
        </div>
    </div>

    {{-- Stage Filter Pills & Search --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('staff.productions.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($status) && empty($group) ? 'bg-brand-900 text-white border-brand-900' : 'bg-white text-brand-600 border-border-subtle hover:border-brand-900' }}"
            >
                Semua Pekerjaan
            </a>
            @foreach (\App\Enums\ProductionStatus::cases() as $statusCase)
                <a
                    href="{{ route('staff.productions.index', ['status' => $statusCase->value, 'q' => $search]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $status === $statusCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-600 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $statusCase->label() }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('staff.productions.index') }}" class="flex items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            @if ($group)
                <input type="hidden" name="group" value="{{ $group }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari kode CST-... atau jenis pakaian..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-60 sm:w-72"
            >
            <button type="submit" class="h-9 px-4 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Workshop Production Queue Table (Strictly Zero Financial Columns) --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pekerjaan</th>
                        <th class="px-5 py-3.5">Spesifikasi Produk &amp; Metode</th>
                        <th class="px-5 py-3.5">Kuantitas</th>
                        <th class="px-5 py-3.5">Prioritas &amp; Target</th>
                        <th class="px-5 py-3.5">Tahap Saat Ini</th>
                        <th class="px-5 py-3.5 text-right">Aksi Workshop</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($productions as $prod)
                        @php
                            $brief = $briefs[$prod->id];
                            $priorityBadge = match ($prod->priority) {
                                'urgent' => 'bg-rose-100 text-rose-800',
                                'high' => 'bg-amber-100 text-amber-800',
                                'low' => 'bg-slate-100 text-slate-600',
                                default => 'bg-blue-50 text-blue-700',
                            };
                            $stageBadge = match ($prod->status) {
                                \App\Enums\ProductionStatus::COMPLETED => 'bg-emerald-100 text-emerald-800',
                                \App\Enums\ProductionStatus::REVISION => 'bg-rose-100 text-rose-800',
                                \App\Enums\ProductionStatus::QC => 'bg-indigo-100 text-indigo-800',
                                \App\Enums\ProductionStatus::QUEUED => 'bg-slate-100 text-slate-700',
                                default => 'bg-primary-100 text-primary-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ $prod->status === \App\Enums\ProductionStatus::REVISION ? 'bg-rose-50/35' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-mono font-bold text-brand-900">{{ $brief['order_code'] }}</p>
                                <p class="text-xs text-brand-400">Tiket #{{ $prod->id }} &bull; {{ $brief['type_label'] }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $brief['product_title'] }}</p>
                                <p class="text-xs text-brand-500">
                                    {{ $brief['printing_type'] }}
                                    @if ($brief['color'] !== '-')
                                        &bull; Warna: {{ $brief['color'] }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-4 font-bold text-brand-900">
                                {{ $brief['quantity'] }} pcs
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-bold uppercase {{ $priorityBadge }}">
                                    {{ \App\Services\ProductionService::priorityLabel($prod->priority) }}
                                </span>
                                <p class="text-brand-500 mt-1">
                                    Target: <strong>{{ $prod->due_date ? $prod->due_date->format('d M Y') : 'Sesuai antrean' }}</strong>
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $stageBadge }}">
                                    {{ $prod->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('staff.productions.show', $prod) }}"
                                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition"
                                >
                                    Detail &amp; Update Tahap
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-brand-400">
                                Tidak ada pekerjaan produksi yang sesuai dengan filter saat ini.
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
