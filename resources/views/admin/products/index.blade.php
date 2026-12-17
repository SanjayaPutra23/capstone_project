@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('breadcrumb', 'Manajemen Produk')
@section('page_title', 'Manajemen Produk Ready Stock')
@section('page_subtitle', 'Harga, gambar, varian ukuran/warna, dan stok langsung tersinkronisasi dengan Toko Online Gress Collection.')

@section('page_actions')
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Kategori Produk
    </a>
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        + Tambah Produk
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

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.products.index') }}" class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-wrap items-center gap-3">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama produk..."
            class="h-10 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-60"
        >

        <select name="category_id" class="h-10 px-3.5 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="h-10 px-3.5 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-800">
            <option value="">Semua Status</option>
            @foreach (\App\Enums\ProductStatus::cases() as $statusCase)
                <option value="{{ $statusCase->value }}" {{ $status === $statusCase->value ? 'selected' : '' }}>
                    {{ $statusCase->label() }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="h-10 px-4 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
            Saring
        </button>

        @if ($search || $categoryId || $status)
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-900">Reset</a>
        @endif
    </form>

    {{-- Products Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga Dasar</th>
                        <th class="px-5 py-3.5">Varian &amp; Total Stok</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="size-12 rounded-xl object-cover border border-border-subtle shrink-0">
                                    <div>
                                        <p class="font-semibold text-brand-900">{{ $product->name }}</p>
                                        <p class="font-mono text-xs text-brand-400">/produk/{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-brand-700">
                                {{ $product->category?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-brand-900">
                                Rp {{ number_format((float) $product->base_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-bold text-brand-900">{{ $product->totalStock() }} pcs</span>
                                <span class="text-xs text-brand-400 block">{{ $product->variants->count() }} varian ukuran/warna</span>
                            </td>
                            <td class="px-5 py-4">
                                @if ($product->status === \App\Enums\ProductStatus::ACTIVE)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">
                                        <span class="size-1.5 rounded-full bg-[#166534]"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                        <span class="size-1.5 rounded-full bg-slate-500"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.products.toggle-status', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-brand-600 hover:bg-slate-100 transition">
                                            {{ $product->status === \App\Enums\ProductStatus::ACTIVE ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                                        Kelola &amp; Varian
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?');">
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
                            <td colspan="6" class="px-5 py-10 text-center text-brand-400">Belum ada produk yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
