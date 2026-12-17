@extends('layouts.admin')

@section('title', 'Riwayat Mutasi Stok')
@section('breadcrumb', 'Riwayat Mutasi Stok')
@section('page_title', 'Riwayat Pergerakan Stok Inventaris')
@section('page_subtitle', 'Jejak audit lengkap seluruh transaksi stok masuk (restock) maupun stok keluar (penjualan & pemakaian produksi).')

@section('page_actions')
    <a href="{{ route('admin.inventories.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        &larr; Kembali ke Inventaris
    </a>
@endsection

@section('content')
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.inventories.movements') }}" class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-wrap items-center gap-3">
        <select name="type" class="h-10 px-3.5 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
            <option value="">Semua Jenis Mutasi</option>
            @foreach (\App\Enums\InventoryMovementType::cases() as $typeCase)
                <option value="{{ $typeCase->value }}" {{ $type === $typeCase->value ? 'selected' : '' }}>
                    {{ $typeCase->label() }}
                </option>
            @endforeach
        </select>

        <select name="inventory_id" class="h-10 px-3.5 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800 max-w-xs">
            <option value="">Semua Item Inventaris</option>
            @foreach ($inventoryList as $inv)
                <option value="{{ $inv->id }}" {{ (string) $inventoryId === (string) $inv->id ? 'selected' : '' }}>
                    {{ $inv->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="h-10 px-4 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700 transition">
            Terapkan Filter
        </button>

        @if ($type || $inventoryId)
            <a href="{{ route('admin.inventories.movements') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-900">
                Reset
            </a>
        @endif
    </form>

    {{-- Movement Log Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Item Inventaris</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Catatan / Referensi</th>
                        <th class="px-5 py-3.5">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($movements as $mv)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-xs text-brand-500 whitespace-nowrap">
                                {{ $mv->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-brand-900">{{ $mv->inventory?->name ?? '-' }}</p>
                                <p class="text-xs text-brand-400">{{ $mv->inventory?->category?->label() }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($mv->type === \App\Enums\InventoryMovementType::IN)
                                    <span class="inline-flex items-center rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">
                                        Stok Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                        Stok Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-bold {{ $mv->type === \App\Enums\InventoryMovementType::IN ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $mv->type === \App\Enums\InventoryMovementType::IN ? '+' : '-' }}{{ $mv->quantity }} {{ $mv->inventory?->unit }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-brand-600">
                                <p>{{ $mv->note ?: '-' }}</p>
                                @if ($mv->reference_type && $mv->reference_id)
                                    <p class="font-mono text-[11px] text-primary-700 mt-0.5">
                                        Ref: {{ $mv->reference_type }} #{{ $mv->reference_id }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-brand-700">
                                {{ $mv->creator?->name ?? 'Sistem' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-brand-400">Belum ada catatan pergerakan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($movements->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
@endsection
