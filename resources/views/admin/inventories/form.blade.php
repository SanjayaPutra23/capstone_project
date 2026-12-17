@extends('layouts.admin')

@section('title', $isEdit ? 'Ubah Item Inventaris' : 'Tambah Item Inventaris')
@section('breadcrumb', $isEdit ? 'Ubah Inventaris' : 'Tambah Inventaris')
@section('page_title', $isEdit ? 'Ubah Item Inventaris' : 'Tambah Item Inventaris Baru')
@section('page_subtitle', 'Kelola master barang untuk kategori Produk Jadi, Kaos Polos, maupun Bahan Sablon.')

@section('content')
    @if ($errors->any())
        <div class="max-w-4xl rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form
            method="POST"
            action="{{ $isEdit ? route('admin.inventories.update', $inventory) : route('admin.inventories.store') }}"
            class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6 sm:p-7 space-y-5 shadow-2xs"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nama Item Inventaris</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $inventory->name) }}"
                    required
                    placeholder="Contoh: Kaos Polos Cotton Combed 30s Hitam - Size L"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kategori Inventaris</label>
                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] bg-white text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                        @foreach (\App\Enums\InventoryCategory::cases() as $catCase)
                            <option
                                value="{{ $catCase->value }}"
                                {{ old('category', $inventory->category?->value ?? \App\Enums\InventoryCategory::KAOS_POLOS->value) === $catCase->value ? 'selected' : '' }}
                            >
                                {{ $catCase->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="unit" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Satuan Unit</label>
                    <input
                        id="unit"
                        name="unit"
                        type="text"
                        value="{{ old('unit', $inventory->unit) }}"
                        required
                        placeholder="pcs / kaleng / roll / lusin"
                        class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @if (! $isEdit)
                    <div>
                        <label for="stock" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Saldo Stok Awal</label>
                        <input
                            id="stock"
                            name="stock"
                            type="number"
                            min="0"
                            value="{{ old('stock', $inventory->stock ?? 0) }}"
                            required
                            class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                        >
                    </div>
                @else
                    <div>
                        <label class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Stok Tercatat Saat Ini</label>
                        <div class="h-[43px] px-3.5 rounded-[9px] bg-surface-tint border border-border-subtle flex items-center text-[13.5px] font-bold text-brand-900">
                            {{ $inventory->stock }} {{ $inventory->unit }}
                        </div>
                    </div>
                @endif

                <div>
                    <label for="min_stock" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Batas Stok Minimum</label>
                    <input
                        id="min_stock"
                        name="min_stock"
                        type="number"
                        min="0"
                        value="{{ old('min_stock', $inventory->min_stock ?? 5) }}"
                        required
                        class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>

                <div>
                    <label for="price" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Harga Satuan (Rp)</label>
                    <input
                        id="price"
                        name="price"
                        type="number"
                        min="0"
                        step="0.01"
                        value="{{ old('price', $inventory->price ?? 0) }}"
                        required
                        class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>
            </div>

            @if (! $isEdit)
                <div>
                    <label for="note" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Catatan Stok Awal (Opsional)</label>
                    <input
                        id="note"
                        name="note"
                        type="text"
                        value="{{ old('note') }}"
                        placeholder="Contoh: Pembelian bahan awal supplier Bandung"
                        class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>
            @endif

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item Inventaris' }}
                </button>
                <a href="{{ route('admin.inventories.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle text-[13.5px] font-semibold text-brand-600 hover:bg-slate-50 transition">
                    Kembali
                </a>
            </div>
        </form>

        @if ($isEdit)
            <div class="lg:col-span-5 space-y-5">
                {{-- Atomic Stock Adjustment Card --}}
                <form
                    method="POST"
                    action="{{ route('admin.inventories.adjust', $inventory) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-lg text-brand-900">Catat Mutasi Stok</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Perubahan stok dijalankan secara atomik dan tercatat di buku mutasi.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="adjust_type" class="block text-xs font-semibold text-brand-500 mb-1">Tipe Mutasi</label>
                            <select id="adjust_type" name="type" class="w-full h-[41px] px-3 rounded-[9px] border border-[#d0d5dd] bg-white text-sm text-brand-900">
                                <option value="in">Stok Masuk (+)</option>
                                <option value="out">Stok Keluar (-)</option>
                            </select>
                        </div>
                        <div>
                            <label for="adjust_qty" class="block text-xs font-semibold text-brand-500 mb-1">Jumlah ({{ $inventory->unit }})</label>
                            <input id="adjust_qty" name="quantity" type="number" min="1" value="1" required class="w-full h-[41px] px-3 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900">
                        </div>
                    </div>

                    <div>
                        <label for="adjust_note" class="block text-xs font-semibold text-brand-500 mb-1">Keterangan Mutasi</label>
                        <input id="adjust_note" name="note" type="text" placeholder="Contoh: Restock kaos polos / pemakaian sablon" class="w-full h-[41px] px-3 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900">
                    </div>

                    <button type="submit" class="w-full min-h-[42px] rounded-[10px] bg-brand-900 text-white text-[13px] font-semibold hover:bg-brand-800 transition">
                        Proses Penyesuaian Stok
                    </button>
                </form>

                {{-- Recent Movements --}}
                <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-3 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-semibold text-base text-brand-900">10 Mutasi Terakhir</h3>
                        <a href="{{ route('admin.inventories.movements', ['inventory_id' => $inventory->id]) }}" class="text-xs font-semibold text-primary-600 hover:underline">Semua &rarr;</a>
                    </div>

                    <ul class="divide-y divide-border-subtle text-xs">
                        @forelse ($recentMovements ?? [] as $mv)
                            <li class="py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <span class="font-bold {{ $mv->type === \App\Enums\InventoryMovementType::IN ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $mv->type === \App\Enums\InventoryMovementType::IN ? '+' : '-' }}{{ $mv->quantity }} {{ $inventory->unit }}
                                    </span>
                                    <p class="text-brand-400 mt-0.5">{{ $mv->note }}</p>
                                </div>
                                <span class="text-brand-400 shrink-0">{{ $mv->created_at?->format('d/m H:i') }}</span>
                            </li>
                        @empty
                            <li class="py-4 text-center text-brand-400">Belum ada riwayat mutasi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
