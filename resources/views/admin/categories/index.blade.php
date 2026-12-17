@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('breadcrumb', 'Kategori Produk')
@section('page_title', 'Manajemen Kategori Produk')
@section('page_subtitle', 'Struktur kategori aktif yang tampil di Toko Online Ready Stock Gress Collection.')

@section('page_actions')
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Kelola Produk &amp; Varian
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Create Category Card --}}
        <form
            method="POST"
            action="{{ route('admin.categories.store') }}"
            class="lg:col-span-4 rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
        >
            @csrf
            <div>
                <h2 class="font-display font-semibold text-lg text-brand-900">Tambah Kategori Baru</h2>
                <p class="text-xs text-brand-400 mt-0.5">Slug URL otomatis dibuat dari nama kategori.</p>
            </div>

            <div>
                <label for="cat_name" class="block text-xs font-semibold text-brand-500 mb-1">Nama Kategori</label>
                <input id="cat_name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Kaos Ready Stock" class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600">
            </div>

            <div>
                <label for="cat_slug" class="block text-xs font-semibold text-brand-500 mb-1">Slug URL (Opsional)</label>
                <input id="cat_slug" name="slug" type="text" value="{{ old('slug') }}" placeholder="kaos-ready-stock" class="w-full h-[42px] px-3.5 rounded-[9px] border border-[#d0d5dd] font-mono text-xs text-brand-900 focus:outline-none focus:border-primary-600">
            </div>

            <div>
                <label for="cat_desc" class="block text-xs font-semibold text-brand-500 mb-1">Deskripsi (Opsional)</label>
                <textarea id="cat_desc" name="description" rows="3" placeholder="Deskripsi singkat kategori..." class="w-full p-3 rounded-[9px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full min-h-[43px] rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                + Simpan Kategori
            </button>
        </form>

        {{-- Categories List --}}
        <div class="lg:col-span-8 space-y-3">
            @forelse ($categories as $cat)
                <div class="rounded-2xl bg-white border border-border-subtle p-5 shadow-2xs space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <h3 class="font-display font-semibold text-base text-brand-900">{{ $cat->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-primary-50 text-primary-700 text-xs font-semibold">
                                    {{ $cat->products_count }} produk terdaftar
                                </span>
                            </div>
                            <p class="font-mono text-xs text-brand-400 mt-0.5">/{{ $cat->slug }}</p>
                            @if ($cat->description)
                                <p class="text-xs text-brand-500 mt-1.5">{{ $cat->description }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                data-toggle-target="edit-cat-{{ $cat->id }}"
                                class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                            >
                                Ubah
                            </button>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <form
                        id="edit-cat-{{ $cat->id }}"
                        method="POST"
                        action="{{ route('admin.categories.update', $cat) }}"
                        class="hidden pt-3 border-t border-border-subtle grid grid-cols-1 sm:grid-cols-12 gap-3 items-end"
                    >
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-semibold text-brand-500 mb-1">Nama</label>
                            <input type="text" name="name" value="{{ $cat->name }}" required class="w-full h-9 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-brand-500 mb-1">Slug</label>
                            <input type="text" name="slug" value="{{ $cat->slug }}" class="w-full h-9 px-3 rounded-lg border border-[#d0d5dd] font-mono text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-brand-500 mb-1">Deskripsi</label>
                            <input type="text" name="description" value="{{ $cat->description }}" class="w-full h-9 px-3 rounded-lg border border-[#d0d5dd] text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="w-full h-9 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="rounded-2xl bg-white border border-border-subtle p-10 text-center text-brand-400">
                    Belum ada kategori produk.
                </div>
            @endforelse
        </div>
    </div>
@endsection
