@extends('layouts.admin')

@section('title', $isEdit ? 'Ubah Portofolio' : 'Unggah Foto Portofolio')
@section('breadcrumb', $isEdit ? 'Ubah Portofolio' : 'Unggah Foto Portofolio')
@section('page_title', $isEdit ? 'Ubah Karya Portofolio' : 'Unggah Foto Portofolio Baru')
@section('page_subtitle', 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 5 MB.')

@section('content')
    @include('admin.cms._tabs')

    @if ($errors->any())
        <div class="max-w-2xl rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.cms.portfolios.update', $portfolio) : route('admin.cms.portfolios.store') }}"
        enctype="multipart/form-data"
        class="max-w-2xl rounded-2xl bg-white border border-border-subtle p-6 sm:p-7 space-y-5 shadow-2xs"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Judul Pekerjaan / Portofolio</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $portfolio->title) }}"
                required
                placeholder="Contoh: Kaos Gathering Komunitas Otomotif Cirebon (250 Pcs)"
                class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
            >
        </div>

        <div>
            <label for="category" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kategori Layanan</label>
            <input
                id="category"
                name="category"
                type="text"
                value="{{ old('category', $portfolio->category) }}"
                required
                placeholder="Contoh: Sablon Manual & Konveksi Kaos / Seragam & Bordir Komputer"
                class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
            >
        </div>

        <div>
            <label for="image" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">
                File Foto Hasil Produksi {{ $isEdit ? '(Kosongkan jika tidak ingin mengganti foto)' : '(Wajib)' }}
            </label>

            @if ($isEdit && $portfolio->image)
                <div class="mb-3 rounded-xl border border-border-subtle p-3 bg-surface-tint flex items-center gap-4">
                    <img src="{{ $portfolio->imageUrl() }}" alt="{{ $portfolio->title }}" class="h-20 w-28 rounded-lg object-cover border border-border-subtle">
                    <div class="text-xs text-brand-500">
                        <p class="font-semibold text-brand-900">Foto Saat Ini</p>
                        <p class="text-brand-400 mt-0.5">Mengunggah foto baru akan otomatis menghapus file lama dari penyimpanan server.</p>
                    </div>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                {{ $isEdit ? '' : 'required' }}
                class="w-full rounded-[9px] border border-[#d0d5dd] bg-white px-3.5 py-2.5 text-[13px] text-brand-700 file:mr-4 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-primary-700 hover:file:bg-primary-100"
            >
            <p class="mt-1 text-xs text-brand-400">JPG, JPEG, PNG, WEBP &bull; Maksimal 5 MB.</p>
        </div>

        <div>
            <label for="description" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Deskripsi Singkat (Opsional)</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Tuliskan spesifikasi bahan, metode sablon/bordir, dan jumlah produksi..."
                class="w-full p-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] leading-relaxed text-brand-900 focus:outline-none focus:border-primary-600"
            >{{ old('description', $portfolio->description) }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                {{ $isEdit ? 'Simpan Perubahan' : 'Unggah & Publikasikan' }}
            </button>
            <a href="{{ route('admin.cms.portfolios.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle text-[13.5px] font-semibold text-brand-600 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
@endsection
