@extends('layouts.admin')

@section('title', $isEdit ? 'Ubah Halaman' : 'Tambah Halaman')
@section('breadcrumb', $isEdit ? 'Ubah Halaman' : 'Tambah Halaman')
@section('page_title', $isEdit ? 'Ubah Halaman Profil' : 'Tambah Halaman Profil Baru')
@section('page_subtitle', 'Konten yang berstatus Dipublikasikan akan langsung tampil pada website publik Gress Collection.')

@section('content')
    @include('admin.cms._tabs')

    @if ($errors->any())
        <div class="max-w-3xl rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
        class="max-w-3xl rounded-2xl bg-white border border-border-subtle p-6 sm:p-7 space-y-5 shadow-2xs"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Judul Halaman</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $page->title) }}"
                    required
                    placeholder="Contoh: Tentang Gress Collection Kaos & Sablon"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="slug" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Slug URL (Kosongkan untuk otomatis)</label>
                <input
                    id="slug"
                    name="slug"
                    type="text"
                    value="{{ old('slug', $page->slug) }}"
                    placeholder="Contoh: tentang-kami"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] font-mono text-[13px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>
        </div>

        <div>
            <label for="status" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Status Publikasi</label>
            <select
                id="status"
                name="status"
                class="w-full sm:w-64 h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 bg-white focus:outline-none focus:border-primary-600"
            >
                @foreach (\App\Enums\PageStatus::cases() as $statusCase)
                    <option
                        value="{{ $statusCase->value }}"
                        {{ old('status', $page->status?->value ?? \App\Enums\PageStatus::PUBLISHED->value) === $statusCase->value ? 'selected' : '' }}
                    >
                        {{ $statusCase->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="content" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Isi Konten Halaman</label>
            <textarea
                id="content"
                name="content"
                rows="8"
                required
                placeholder="Tuliskan profil usaha, visi-misi, atau panduan layanan Gress Collection..."
                class="w-full p-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] leading-relaxed text-brand-900 focus:outline-none focus:border-primary-600"
            >{{ old('content', $page->content) }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Halaman' }}
            </button>
            <a href="{{ route('admin.cms.pages.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle text-[13.5px] font-semibold text-brand-600 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
@endsection
