@extends('layouts.customer')

@section('title', 'Profil Saya')
@section('breadcrumb', 'Profil Saya')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Kelola informasi akun dan detail kontak Anda pada platform Gress Collection.')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Figma Node 5:12067 — ProfileView Summary Card --}}
    <div class="max-w-[900px] rounded-[18px] bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div
            class="h-[120px] px-6 py-4 flex items-end justify-end"
            style="background-image: linear-gradient(167deg, #171c28 8%, #173b8f 92%);"
        >
            <p class="font-display font-bold text-base sm:text-lg tracking-[2.5px] text-white/30 uppercase">
                GRESS COLLECTION &middot; CIREBON
            </p>
        </div>

        <div class="px-6 sm:px-7 pb-7">
            <div class="-mt-9 flex flex-wrap items-end justify-between gap-4">
                <div class="flex items-end gap-4">
                    <div class="size-20 rounded-full bg-primary-600 border-4 border-white text-white flex items-center justify-center font-display font-bold text-2xl shadow-sm">
                        {{ $user->initials() }}
                    </div>
                    <div class="pb-1">
                        <h2 class="font-display font-semibold text-xl text-brand-900">{{ $user->name }}</h2>
                        <p class="text-[13px] text-brand-400">Akun {{ $user->role?->name?->label() ?? 'Pelanggan' }}</p>
                    </div>
                </div>

                <a href="#form-ubah-profil" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] border border-primary-600 text-[13.5px] font-semibold text-primary-600 hover:bg-primary-50 transition">
                    Ubah Profil
                </a>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="rounded-[10px] bg-surface-tint p-4">
                    <p class="text-[11px] uppercase text-brand-400">Nama Lengkap</p>
                    <p class="mt-1 text-sm font-bold text-brand-900">{{ $user->name }}</p>
                </div>
                <div class="rounded-[10px] bg-surface-tint p-4">
                    <p class="text-[11px] uppercase text-brand-400">Alamat Email</p>
                    <p class="mt-1 text-sm font-bold text-brand-900">{{ $user->email }}</p>
                </div>
                <div class="rounded-[10px] bg-surface-tint p-4">
                    <p class="text-[11px] uppercase text-brand-400">Nomor Telepon</p>
                    <p class="mt-1 text-sm font-bold text-brand-900">{{ $user->phone ?: 'Belum diisi' }}</p>
                </div>
                <div class="rounded-[10px] bg-surface-tint p-4">
                    <p class="text-[11px] uppercase text-brand-400">Alamat</p>
                    <p class="mt-1 text-sm font-bold text-brand-900">{{ $user->address ?: 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Profile & Change Password Forms --}}
    <div id="form-ubah-profil" class="max-w-[900px] grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form method="POST" action="{{ route('customer.profile.update') }}" class="lg:col-span-7 rounded-[16px] bg-white border border-border-subtle p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <h3 class="font-display font-semibold text-lg text-brand-900">Perbarui Informasi Profil</h3>
                <p class="text-xs text-brand-400 mt-0.5">Pastikan nomor WhatsApp dan alamat pengiriman aktif.</p>
            </div>

            <div>
                <label for="profile_name" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nama Lengkap</label>
                <input
                    id="profile_name"
                    name="name"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="profile_phone" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nomor Telepon / WhatsApp</label>
                <input
                    id="profile_phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="Contoh: 081214700434"
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="profile_address" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Alamat Lengkap</label>
                <textarea
                    id="profile_address"
                    name="address"
                    rows="3"
                    placeholder="Jalan, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Kode Pos"
                    class="w-full p-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                Simpan Perubahan Profil
            </button>
        </form>

        <form method="POST" action="{{ route('customer.profile.password') }}" class="lg:col-span-5 rounded-[16px] bg-white border border-border-subtle p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <h3 class="font-display font-semibold text-lg text-brand-900">Ubah Kata Sandi</h3>
                <p class="text-xs text-brand-400 mt-0.5">Gunakan minimal 8 karakter yang kuat.</p>
            </div>

            <div>
                <label for="current_password" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kata Sandi Saat Ini</label>
                <input
                    id="current_password"
                    name="current_password"
                    type="password"
                    required
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="new_password" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kata Sandi Baru</label>
                <input
                    id="new_password"
                    name="password"
                    type="password"
                    required
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="new_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                >
            </div>

            <button type="submit" class="w-full inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-brand-900 text-white text-[13.5px] font-semibold hover:bg-brand-800 transition">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>
@endsection
