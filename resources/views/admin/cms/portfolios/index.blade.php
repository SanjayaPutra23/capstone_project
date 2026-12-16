@extends('layouts.admin')

@section('title', 'Galeri & Portofolio')
@section('breadcrumb', 'Galeri & Portofolio')
@section('page_title', 'Galeri & Portofolio')
@section('page_subtitle', 'Kelola foto kategori hasil pekerjaan yang tampil pada website publik Gress Collection.')

@section('page_actions')
    <a href="{{ route('public.gallery') }}" target="_blank" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        Pratinjau Galeri
    </a>
    <a href="{{ route('admin.cms.portfolios.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.35)] hover:bg-primary-700 transition">
        + Unggah Foto
    </a>
@endsection

@section('content')
    @include('admin.cms._tabs')

    {{-- Figma Node 8:32323 — 3-Column Portfolio Card Grid --}}
    @if ($portfolios->isEmpty())
        <div class="rounded-2xl bg-white border border-border-subtle p-12 text-center text-brand-400">
            Belum ada foto portofolio yang diunggah.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($portfolios as $portfolio)
                <article class="rounded-xl bg-white border border-border-subtle overflow-hidden shadow-2xs flex flex-col">
                    <div class="h-[200px] w-full overflow-hidden bg-slate-100">
                        <img src="{{ $portfolio->imageUrl() }}" alt="{{ $portfolio->title }}" class="size-full object-cover">
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-600">{{ $portfolio->category }}</span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11.5px] font-semibold text-[#166534]">
                                    <span class="size-1.5 rounded-full bg-[#166534]"></span>
                                    <span>Dipublikasikan</span>
                                </span>
                            </div>
                            <h2 class="mt-1.5 font-bold text-sm text-brand-900">{{ $portfolio->title }}</h2>
                            @if ($portfolio->description)
                                <p class="mt-1 text-xs text-brand-400 line-clamp-2">{{ $portfolio->description }}</p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2">
                            <a href="{{ route('admin.cms.portfolios.edit', $portfolio) }}" class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100 transition">
                                Ubah
                            </a>
                            <form method="POST" action="{{ route('admin.cms.portfolios.destroy', $portfolio) }}" onsubmit="return confirm('Hapus item portofolio ini beserta file gambarnya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
