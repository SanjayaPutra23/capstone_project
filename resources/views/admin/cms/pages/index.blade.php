@extends('layouts.admin')

@section('title', 'Halaman & Profil Usaha')
@section('breadcrumb', 'Halaman & Profil Usaha')
@section('page_title', 'Halaman & Profil Usaha')
@section('page_subtitle', 'Perbarui konten Tentang Kami, panduan pemesanan, serta halaman informasi publik Gress Collection.')

@section('page_actions')
    <a href="{{ route('public.about') }}" target="_blank" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Pratinjau Website
    </a>
    <a href="{{ route('admin.cms.pages.create') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        + Tambah Halaman
    </a>
@endsection

@section('content')
    @include('admin.cms._tabs')

    <div class="rounded-2xl bg-white border border-border-subtle overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-tint border-b border-border-subtle text-[11.5px] font-bold uppercase tracking-wider text-brand-400">
                    <tr>
                        <th class="px-5 py-3.5">Judul Halaman</th>
                        <th class="px-5 py-3.5">Slug URL</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Terakhir Diperbarui</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($pages as $page)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-900">{{ $page->title }}</p>
                                <p class="text-xs text-brand-400 line-clamp-1 max-w-md mt-0.5">{{ $page->content }}</p>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-primary-700">
                                /{{ $page->slug === 'tentang-kami' ? 'tentang-kami' : 'halaman/'.$page->slug }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($page->status === \App\Enums\PageStatus::PUBLISHED)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-2.5 py-1 text-[11.5px] font-semibold text-[#166534]">
                                        <span class="size-1.5 rounded-full bg-[#166534]"></span>
                                        <span>{{ $page->status->label() }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11.5px] font-semibold text-slate-600">
                                        <span class="size-1.5 rounded-full bg-slate-500"></span>
                                        <span>{{ $page->status->label() }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-brand-400">
                                {{ $page->updated_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.cms.pages.toggle-status', $page) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-brand-600 hover:bg-slate-100 transition">
                                            {{ $page->status === \App\Enums\PageStatus::PUBLISHED ? 'Jadikan Draf' : 'Publikasikan' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.cms.pages.edit', $page) }}" class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                                        Ubah
                                    </a>

                                    <form method="POST" action="{{ route('admin.cms.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman ini secara permanen?');">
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
                            <td colspan="5" class="px-5 py-10 text-center text-brand-400">Belum ada halaman profil yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
