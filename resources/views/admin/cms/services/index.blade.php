@extends('layouts.admin')

@section('title', 'Manajemen Layanan')
@section('breadcrumb', 'Tentang & Layanan')
@section('page_title', 'Manajemen Layanan Usaha')
@section('page_subtitle', 'Kelola daftar layanan konveksi, sablon, bordir komputer, dan percetakan yang tampil di Beranda & halaman Layanan.')

@section('page_actions')
    <a href="{{ route('public.services') }}" target="_blank" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Pratinjau Layanan
    </a>
    <a href="{{ route('admin.cms.services.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        + Tambah Layanan
    </a>
@endsection

@section('content')
    @include('admin.cms._tabs')

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse ($services as $index => $service)
            <article class="rounded-2xl bg-white border border-border-subtle p-6 flex flex-col justify-between space-y-5 shadow-2xs">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-primary-50 text-primary-700 text-xs font-bold uppercase">
                            Layanan {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        @if ($service->icon)
                            <span class="font-mono text-xs text-brand-400">icon: {{ $service->icon }}</span>
                        @endif
                    </div>

                    <h2 class="mt-3 font-display font-semibold text-lg text-brand-900">{{ $service->name }}</h2>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-brand-500">{{ $service->description }}</p>
                </div>

                <div class="pt-4 border-t border-border-subtle flex items-center justify-end gap-2">
                    <a href="{{ route('admin.cms.services.edit', $service) }}" class="px-3.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                        Ubah
                    </a>
                    <form method="POST" action="{{ route('admin.cms.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-border-subtle p-10 text-center text-brand-400">
                Belum ada layanan terdaftar.
            </div>
        @endforelse
    </div>
@endsection
