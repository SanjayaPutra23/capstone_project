@extends('layouts.public')

@section('title', $page->title)

@section('content')
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-16">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] space-y-3">
            <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('public.about') }}" class="font-medium text-brand-500 hover:text-primary-600">Informasi</a>
                <span>&rsaquo;</span>
                <span>{{ $page->title }}</span>
            </nav>

            <h1 class="font-display font-semibold text-3xl sm:text-4xl text-brand-900 pt-2">{{ $page->title }}</h1>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-8 space-y-4 text-[15.5px] leading-[28px] text-brand-600">
            @foreach (preg_split('/\R+/', $page->content) ?: [] as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>
    </section>
@endsection
