@extends('layouts.admin')

@section('title', $isEdit ? 'Kelola Produk & Varian' : 'Tambah Produk Baru')
@section('breadcrumb', $isEdit ? 'Kelola Produk & Varian' : 'Tambah Produk')
@section('page_title', $isEdit ? 'Kelola Produk & Varian: '.$product->name : 'Tambah Produk Ready Stock Baru')
@section('page_subtitle', 'Atur informasi utama produk, foto utama, serta varian ukuran, warna, harga, dan keterhubungan inventaris.')

@section('page_actions')
    @if ($isEdit && $product->status === \App\Enums\ProductStatus::ACTIVE)
        <a href="{{ route('public.products.show', $product->slug) }}" target="_blank" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
            Lihat di Toko &rarr;
        </a>
    @endif
@endsection

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Product Details Form --}}
        <form
            method="POST"
            action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
            enctype="multipart/form-data"
            class="{{ $isEdit ? 'lg:col-span-5' : 'lg:col-span-8' }} rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <h2 class="font-display font-semibold text-lg text-brand-900">Informasi Utama Produk</h2>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-brand-500 mb-1">Kategori</label>
                <select id="category_id" name="category_id" required class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] bg-white text-sm text-brand-900">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="prod_name" class="block text-xs font-semibold text-brand-500 mb-1">Nama Produk</label>
                <input id="prod_name" name="name" type="text" value="{{ old('name', $product->name) }}" required placeholder="Contoh: Kaos Signature Cirebon Combed 30s" class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="prod_slug" class="block text-xs font-semibold text-brand-500 mb-1">Slug URL (Otomatis bila kosong)</label>
                    <input id="prod_slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}" class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] font-mono text-xs text-brand-900">
                </div>
                <div>
                    <label for="base_price" class="block text-xs font-semibold text-brand-500 mb-1">Harga Dasar (Rp)</label>
                    <input id="base_price" name="base_price" type="number" min="0" step="0.01" value="{{ old('base_price', $product->base_price) }}" required class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900">
                </div>
            </div>

            <div>
                <label for="prod_status" class="block text-xs font-semibold text-brand-500 mb-1">Status Produk</label>
                <select id="prod_status" name="status" class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] bg-white text-sm text-brand-900">
                    @foreach (\App\Enums\ProductStatus::cases() as $statusCase)
                        <option value="{{ $statusCase->value }}" {{ old('status', $product->status?->value ?? 'active') === $statusCase->value ? 'selected' : '' }}>
                            {{ $statusCase->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="prod_image" class="block text-xs font-semibold text-brand-500 mb-1">Foto Utama Produk (JPG/PNG/WEBP, Maks 5 MB)</label>
                @if ($isEdit)
                    <div class="mb-2.5 flex items-center gap-3">
                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-xl object-cover border border-border-subtle">
                        <span class="text-xs text-brand-400">Unggah file baru untuk mengganti foto utama.</span>
                    </div>
                @endif
                <input id="prod_image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded-[9px] border border-[#d0d5dd] bg-white px-3 py-2 text-xs text-brand-700">
            </div>

            <div>
                <label for="prod_desc" class="block text-xs font-semibold text-brand-500 mb-1">Deskripsi Produk</label>
                <textarea id="prod_desc" name="description" rows="4" class="w-full p-3 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center justify-center min-h-[43px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                    {{ $isEdit ? 'Simpan Perubahan Produk' : 'Buat Produk & Lanjut ke Varian' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center min-h-[43px] px-4 rounded-[10px] border border-border-subtle text-xs font-semibold text-brand-600 hover:bg-slate-50">
                    Kembali
                </a>
            </div>
        </form>

        {{-- Product Variants Management (Only on Edit) --}}
        @if ($isEdit)
            <div class="lg:col-span-7 space-y-5">
                {{-- Add Variant Form --}}
                <form
                    method="POST"
                    action="{{ route('admin.products.variants.store', $product) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-lg text-brand-900">Tambah Varian Ukuran &amp; Warna</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Hubungkan varian ke item Inventaris Produk Jadi agar pemotongan stok verifikasi pesanan tercatat ke buku mutasi gudang.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-brand-500 mb-1">Ukuran</label>
                            <input type="text" name="size" required placeholder="M / L / XL" class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-500 mb-1">Warna</label>
                            <input type="text" name="color" required placeholder="Hitam / Navy" class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-500 mb-1">Stok (pcs)</label>
                            <input type="number" name="stock" min="0" value="10" required class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-500 mb-1">Harga (Rp)</label>
                            <input type="number" name="price" min="0" step="0.01" value="{{ $product->base_price }}" required class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-semibold text-brand-500 mb-1">Tautkan ke Inventaris Produk Jadi (Opsional)</label>
                            <select name="inventory_id" class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] bg-white text-xs">
                                <option value="">-- Tanpa tautan manual --</option>
                                @foreach ($finishedInventories as $inv)
                                    <option value="{{ $inv->id }}">{{ $inv->name }} (Stok: {{ $inv->stock }})</option>
                                @endforeach
                            </select>
                        </div>
                        <label class="inline-flex items-center gap-2 pt-4 cursor-pointer">
                            <input type="checkbox" name="auto_create_inventory" value="1" checked class="size-4 rounded border-slate-400 text-primary-600">
                            <span class="text-xs text-brand-600 font-medium">Buat item Inventaris Produk Jadi otomatis bila belum ditautkan</span>
                        </label>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center min-h-[40px] px-4 rounded-xl bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                        + Tambah Varian
                    </button>
                </form>

                {{-- Existing Variants List --}}
                <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
                    <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                        <h3 class="font-display font-semibold text-base text-brand-900">Daftar Varian Terdaftar ({{ $product->variants->count() }})</h3>
                        <span class="text-xs font-bold text-primary-600">Total Stok: {{ $product->totalStock() }} pcs</span>
                    </div>

                    <div class="divide-y divide-border-subtle">
                        @forelse ($product->variants as $variant)
                            <div class="p-4 space-y-3">
                                <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" class="grid grid-cols-2 sm:grid-cols-12 gap-2.5 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] text-brand-400 mb-1">Ukuran</label>
                                        <input type="text" name="size" value="{{ $variant->size }}" required class="w-full h-9 px-2.5 rounded-lg border border-[#d0d5dd] text-xs font-semibold">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] text-brand-400 mb-1">Warna</label>
                                        <input type="text" name="color" value="{{ $variant->color }}" required class="w-full h-9 px-2.5 rounded-lg border border-[#d0d5dd] text-xs">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] text-brand-400 mb-1">Stok</label>
                                        <input type="number" name="stock" min="0" value="{{ $variant->stock }}" required class="w-full h-9 px-2.5 rounded-lg border border-[#d0d5dd] text-xs font-bold">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] text-brand-400 mb-1">Harga (Rp)</label>
                                        <input type="number" name="price" min="0" step="0.01" value="{{ $variant->price }}" required class="w-full h-9 px-2.5 rounded-lg border border-[#d0d5dd] text-xs">
                                    </div>
                                    <input type="hidden" name="inventory_id" value="{{ $variant->inventory_id }}">
                                    <div class="sm:col-span-2 flex items-center gap-1.5">
                                        <button type="submit" class="flex-1 h-9 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700">
                                            Simpan
                                        </button>
                                    </div>
                                </form>

                                <div class="flex items-center justify-between text-xs text-brand-400">
                                    <span>
                                        @if ($variant->inventory)
                                            Terhubung ke Inventaris: <strong class="text-brand-700">{{ $variant->inventory->name }}</strong>
                                        @else
                                            Belum ditautkan ke master inventaris
                                        @endif
                                    </span>
                                    <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" onsubmit="return confirm('Hapus varian ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 font-semibold hover:underline">Hapus Varian</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="p-6 text-center text-xs text-brand-400">Belum ada varian ukuran/warna untuk produk ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
