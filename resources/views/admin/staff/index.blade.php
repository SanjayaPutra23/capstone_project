@extends('layouts.admin')

@section('title', 'Manajemen Akun Staf Produksi')
@section('breadcrumb', 'Manajemen Staf')
@section('page_title', 'Manajemen Akun Staf Produksi Workshop')
@section('page_subtitle', 'Kelola akses operator lantai produksi & Quality Control Gress Collection (terisolasi dari data harga dan laporan keuangan).')

@section('page_actions')
    <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        + Tambah Akun Staf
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

    {{-- Search Bar --}}
    <div class="rounded-2xl bg-white border border-border-subtle p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="text-xs text-brand-500">
            Total Staf Produksi Terdaftar: <strong class="text-brand-900">{{ $staffMembers->total() }} akun</strong>
        </div>

        <form method="GET" action="{{ route('admin.staff.index') }}" class="flex items-center gap-2">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, email, atau nomor WA staf..."
                class="h-9 px-3.5 rounded-lg border border-[#d0d5dd] text-xs text-brand-900 focus:outline-none focus:border-primary-600 w-60 sm:w-72"
            >
            <button type="submit" class="h-9 px-3.5 rounded-lg bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('admin.staff.index') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-900 px-1">Reset</a>
            @endif
        </form>
    </div>

    {{-- Staff Table --}}
    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Nama Staf</th>
                        <th class="px-5 py-3.5">Kontak &amp; Alamat</th>
                        <th class="px-5 py-3.5">Aktivitas Workshop</th>
                        <th class="px-5 py-3.5">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($staffMembers as $staff)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-9 rounded-full bg-brand-900 text-white flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ $staff->initials() }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-brand-900">{{ $staff->name }}</p>
                                        <p class="text-xs text-brand-400">{{ $staff->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <p class="font-semibold text-brand-800">{{ $staff->phone ?: '-' }}</p>
                                <p class="text-brand-400 truncate max-w-xs">{{ $staff->address ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-brand-600">
                                <span class="font-semibold text-brand-900">{{ $staff->production_logs_count }}</span> log tahapan &bull;
                                <span class="font-semibold text-indigo-700">{{ $staff->quality_controls_count }}</span> cek QC
                            </td>
                            <td class="px-5 py-4 text-xs text-brand-500">
                                {{ $staff->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.staff.edit', $staff) }}"
                                        class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition"
                                    >
                                        Ubah
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.staff.destroy', $staff) }}"
                                        onsubmit="return confirm('Hapus akun staf produksi {{ $staff->name }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-brand-400">
                                Belum ada akun Staf Produksi yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($staffMembers->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $staffMembers->links() }}
            </div>
        @endif
    </div>
@endsection
