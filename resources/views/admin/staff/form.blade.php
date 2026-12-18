@extends('layouts.admin')

@section('title', $isEdit ? 'Ubah Akun Staf Produksi' : 'Tambah Staf Produksi Baru')
@section('breadcrumb', $isEdit ? 'Ubah Staf' : 'Tambah Staf')
@section('page_title', $isEdit ? 'Perbarui Akun Staf: '.$staff->name : 'Tambah Akun Staf Produksi Baru')
@section('page_subtitle', 'Akun ini secara otomatis memperoleh peran Staf Produksi (hanya mengakses Ruang Kerja Produksi tanpa data keuangan).')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.staff.update', $staff) : route('admin.staff.store') }}"
        class="max-w-2xl rounded-2xl bg-white border border-border-subtle p-6 sm:p-8 space-y-5 shadow-2xs"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-semibold text-brand-700 mb-1">Nama Lengkap Staf <span class="text-rose-600">*</span></label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $staff->name) }}"
                    required
                    placeholder="Contoh: Hendra Saputra"
                    class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-brand-700 mb-1">Alamat Email Login <span class="text-rose-600">*</span></label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $staff->email) }}"
                    required
                    placeholder="hendra.workshop@gresscollection.id"
                    class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="phone" class="block text-xs font-semibold text-brand-700 mb-1">Nomor Telepon / WhatsApp</label>
                <input
                    id="phone"
                    type="text"
                    name="phone"
                    value="{{ old('phone', $staff->phone) }}"
                    placeholder="0812xxxxxxxx"
                    class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-700 mb-1">Peran Sistem</label>
                <input
                    type="text"
                    value="Staf Produksi (role: staff)"
                    disabled
                    class="w-full h-[42px] px-3.5 rounded-[10px] border border-border-subtle bg-surface-tint text-xs font-semibold text-brand-500"
                >
            </div>
        </div>

        <div>
            <label for="address" class="block text-xs font-semibold text-brand-700 mb-1">Alamat Domisili</label>
            <textarea
                id="address"
                name="address"
                rows="2"
                placeholder="Alamat domisili staf di Cirebon..."
                class="w-full p-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
            >{{ old('address', $staff->address) }}</textarea>
        </div>

        <div class="pt-3 border-t border-border-subtle space-y-4">
            <div>
                <h2 class="font-display font-semibold text-sm text-brand-900">
                    {{ $isEdit ? 'Atur Ulang Kata Sandi (Opsional)' : 'Kata Sandi Akun Staf' }}
                </h2>
                @if ($isEdit)
                    <p class="text-xs text-brand-400">Kosongkan kolom kata sandi apabila tidak ingin mengubah kata sandi saat ini.</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-brand-700 mb-1">
                        Kata Sandi {{ $isEdit ? 'Baru' : '' }} @if (! $isEdit)<span class="text-rose-600">*</span>@endif
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        {{ $isEdit ? '' : 'required' }}
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-brand-700 mb-1">
                        Konfirmasi Kata Sandi @if (! $isEdit)<span class="text-rose-600">*</span>@endif
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        {{ $isEdit ? '' : 'required' }}
                        minlength="8"
                        placeholder="Ulangi kata sandi"
                        class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>
            </div>
        </div>

        <div class="pt-3 flex flex-wrap items-center gap-3">
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[45px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
            >
                {{ $isEdit ? 'Simpan Perubahan Akun' : 'Buat Akun Staf Produksi' }}
            </button>
            <a
                href="{{ route('admin.staff.index') }}"
                class="inline-flex items-center justify-center min-h-[45px] px-5 rounded-[10px] border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50 transition"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
