@extends('layouts.admin')

@section('title', 'Manajemen Inventaris')
@section('breadcrumb', 'Inventaris')
@section('page_title', 'Manajemen Inventaris Gudang & Workshop')
@section('page_subtitle', 'Kelola stok produk jadi ready stock, kaos polos bahan dasar, serta bahan sablon & pendukung secara atomik.')

@section('page_actions')
    <a href="{{ route('admin.inventories.movements') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Riwayat Mutasi Stok
    </a>
    <a href="{{ route('admin.inventories.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        + Tambah Item Inventaris
    </a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Low Stock Warning Banner (FR-INV-03) --}}
    @if ($summary['low_stock_count'] > 0)
        <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-amber-800">
                    <span class="size-2 rounded-full bg-amber-600"></span>
                    <span>Peringatan Stok Minimum ({{ $summary['low_stock_count'] }} Item Perlu Restock)</span>
                </div>
                <p class="text-[13.5px] text-amber-900">
                    Terdapat <strong>{{ $summary['low_stock_count'] }}</strong> item dengan stok berada pada atau di bawah batas minimum:
                    <span class="font-semibold">
                        {{ $lowStockAlerts->map(fn ($i) => $i->name.' ('.$i->stock.' '.$i->unit.')')->implode(', ') }}
                    </span>
                </p>
            </div>

            <a
                href="{{ route('admin.inventories.index', ['low_stock' => 1]) }}"
                class="shrink-0 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 transition"
            >
                Filter Stok Kritis
            </a>
        </div>
    @endif

    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-400">Total Item</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-900">{{ $summary['total_items'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Produk Jadi</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-emerald-700">{{ $summary['produk_jadi_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-primary-600">Kaos Polos</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-primary-600">{{ $summary['kaos_polos_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-border-subtle p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-600">Bahan Sablon</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-brand-800">{{ $summary['bahan_sablon_count'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border {{ $summary['low_stock_count'] > 0 ? 'border-amber-300' : 'border-border-subtle' }} p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Stok Menipis</p>
            <p class="mt-1.5 font-display text-2xl font-bold text-amber-600">{{ $summary['low_stock_count'] }}</p>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.inventories.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($category) && ! $onlyLowStock ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
            >
                Semua Kategori
            </a>
            @foreach (\App\Enums\InventoryCategory::cases() as $catCase)
                <a
                    href="{{ route('admin.inventories.index', ['category' => $catCase->value, 'q' => $search]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $category === $catCase->value ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-brand-500 border-border-subtle hover:border-primary-500' }}"
                >
                    {{ $catCase->label() }}
                </a>
            @endforeach
            <a
                href="{{ route('admin.inventories.index', ['low_stock' => 1]) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $onlyLowStock ? 'bg-amber-600 text-white border-amber-600' : 'bg-amber-50 text-amber-800 border-amber-200 hover:border-amber-400' }}"
            >
                Stok Menipis ({{ $summary['low_stock_count'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.inventories.index') }}" class="flex items-center gap-2">
            @if ($category)
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            @if ($onlyLowStock)
                <input type="hidden" name="low_stock" value="1">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama item inventaris..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-56 sm:w-64"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Master Inventory Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Nama Item</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Stok Saat Ini</th>
                        <th class="px-5 py-3.5">Batas Min.</th>
                        <th class="px-5 py-3.5">Harga Satuan</th>
                        <th class="px-5 py-3.5">Mutasi Cepat (In/Out)</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($inventories as $item)
                        <tr class="hover:bg-slate-50/70 {{ $item->isLowStock() ? 'bg-amber-50/35' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $item->name }}</p>
                                @if ($item->isLowStock())
                                    <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                        Stok Kritis (&le; Min. {{ $item->min_stock }})
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-lg bg-surface-tint border border-border-subtle px-2.5 py-1 text-xs font-semibold text-brand-700">
                                    {{ $item->category->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-bold {{ $item->isLowStock() ? 'text-amber-700' : 'text-brand-900' }}">
                                {{ $item->stock }} {{ $item->unit }}
                            </td>
                            <td class="px-5 py-4 text-brand-500">
                                {{ $item->min_stock }} {{ $item->unit }}
                            </td>
                            <td class="px-5 py-4 text-brand-700 font-medium">
                                Rp {{ number_format((float) $item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.inventories.adjust', $item) }}" class="flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    <select name="type" class="h-8 px-2 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
                                        <option value="in">+ Masuk</option>
                                        <option value="out">- Keluar</option>
                                    </select>
                                    <input
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        value="1"
                                        required
                                        class="h-8 w-16 px-2 rounded-lg border border-[#d0d5dd] text-xs text-brand-900"
                                    >
                                    <input
                                        type="text"
                                        name="note"
                                        placeholder="Catatan..."
                                        class="h-8 w-28 px-2 rounded-lg border border-[#d0d5dd] text-xs text-brand-900"
                                    >
                                    <button type="submit" class="h-8 px-2.5 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700 transition">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.inventories.edit', $item) }}" class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.inventories.destroy', $item) }}" onsubmit="return confirm('Hapus item inventaris ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-brand-400">Tidak ada item inventaris yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($inventories->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $inventories->links() }}
            </div>
        @endif
    </div>
@endsection
