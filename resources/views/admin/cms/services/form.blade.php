@extends('layouts.admin')

@section('title', $isEdit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('breadcrumb', $isEdit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('page_title', $isEdit ? 'Ubah Layanan Usaha' : 'Tambah Layanan Usaha Baru')
@section('page_subtitle', 'Rincian layanan akan otomatis muncul pada Beranda dan halaman Layanan publik.')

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
        action="{{ $isEdit ? route('admin.cms.services.update', $service) : route('admin.cms.services.store') }}"
        class="max-w-2xl rounded-2xl bg-white border border-border-subtle p-6 sm:p-7 space-y-5 shadow-2xs"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label for="name" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nama Layanan</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $service->name) }}"
                    required
                    placeholder="Contoh: Sablon Manual & DTF"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="icon" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kode Ikon (Opsional)</label>
                <input
                    id="icon"
                    name="icon"
                    type="text"
                    value="{{ old('icon', $service->icon) }}"
                    placeholder="Contoh: shirt / palette"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] font-mono text-[13px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>
        </div>

        <div>
            <label for="description" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Deskripsi Layanan</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
                placeholder="Jelaskan spesifikasi, jenis bahan/tinta, dan keunggulan layanan ini..."
                class="w-full p-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] leading-relaxed text-brand-900 focus:outline-none focus:border-primary-600"
            >{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' }}
            </button>
            <a href="{{ route('admin.cms.services.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle text-[13.5px] font-semibold text-brand-600 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
@endsection
