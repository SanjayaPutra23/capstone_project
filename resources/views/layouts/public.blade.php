<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Gress Collection Kaos & Sablon Cirebon — Layanan Konveksi, Sablon, Bordir, dan Percetakan di Gunungjati, Kabupaten Cirebon.">

    <title>@hasSection('title')@yield('title') — {{ config('app.name', 'Gress Collection') }}@else{{ config('app.name', 'Gress Collection') }} — Kaos & Sablon Cirebon @endif</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-surface text-brand-900 font-sans antialiased selection:bg-primary-600 selection:text-white">
    @php
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Tentang Kami', 'route' => 'public.about', 'active' => request()->routeIs('public.about', 'public.page')],
            ['label' => 'Produk', 'route' => 'public.products', 'active' => request()->routeIs('public.products*')],
            ['label' => 'Layanan', 'route' => 'public.services', 'active' => request()->routeIs('public.services')],
            ['label' => 'Pesanan Custom', 'route' => 'public.custom-order', 'active' => request()->routeIs('public.custom-order*')],
            ['label' => 'Galeri', 'route' => 'public.gallery', 'active' => request()->routeIs('public.gallery')],
            ['label' => 'Kontak', 'route' => 'public.contact', 'active' => request()->routeIs('public.contact')],
            ['label' => 'Lokasi', 'route' => 'public.location', 'active' => request()->routeIs('public.location')],
        ];
    @endphp

    {{-- Figma Node 2:5 — Top Info Bar --}}
    <div class="bg-brand-900 border-b border-white/10 text-[11px] font-medium tracking-[0.88px]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[72px] py-1.5 flex flex-wrap items-center justify-between gap-2">
            <p class="text-[#d4d4d4] uppercase truncate">
                KONVEKSI &bull; SABLON &bull; BORDIR &bull; PERCETAKAN &mdash; GRESS COLLECTION KAOS &amp; SABLON
            </p>
            <p class="text-[#a3a3a3] hidden sm:block">
                Wanakaya, Gunungjati, Kabupaten Cirebon
            </p>
        </div>
    </div>

    {{-- Figma Node 2:11 — Main Sticky PublicHeader --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-[14px] border-b border-border-subtle">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[72px]">
            <div class="flex items-center justify-between h-[74px]">
                {{-- Figma Logo (Node 2:12) --}}
                <a href="{{ route('home') }}" class="flex items-center gap-[11px] shrink-0 group">
                    <div
                        class="size-[38px] rounded-[9px] flex items-center justify-center font-display font-extrabold text-[20px] leading-none text-white shadow-[0_6px_12px_rgba(36,87,214,0.3)]"
                        style="background-image: linear-gradient(135deg, #173b8f 0%, #2457d6 100%);"
                    >
                        G
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-[13.5px] leading-[15px] tracking-[1.08px] text-brand-900">
                            GRESS COLLECTION
                        </span>
                        <span class="font-sans font-semibold text-[9px] leading-[11px] tracking-[2.16px] text-brand-400 mt-0.5">
                            KAOS &amp; SABLON
                        </span>
                    </div>
                </a>

                {{-- Figma Desktop Navigation (Node 2:24) --}}
                <nav class="hidden xl:flex items-center gap-6 h-full text-[13px] font-semibold">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                            class="relative h-full inline-flex items-center transition {{ $item['active'] ? 'text-primary-600' : 'text-brand-500 hover:text-primary-600' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if ($item['active'])
                                <span class="absolute bottom-0 inset-x-0 h-[2.5px] rounded-t-sm bg-primary-600"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                {{-- Figma Header Actions (Node 2:43) --}}
                <div class="hidden md:flex items-center gap-2.5">
                    @auth
                        <a
                            href="{{ route(auth()->user()->dashboardRouteName()) }}"
                            class="inline-flex items-center gap-2 h-9 px-3 rounded-lg text-[13px] font-semibold text-brand-900 hover:bg-slate-100 transition"
                        >
                            <span class="size-6 rounded-full bg-brand-900 text-white text-[10px] font-bold inline-flex items-center justify-center">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span>Dasbor</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center h-9 px-3 rounded-lg border border-border-subtle text-[12.5px] font-semibold text-brand-500 hover:text-brand-900 hover:bg-slate-50 transition"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-[7px] h-9 px-3 rounded-lg text-[13px] font-semibold text-brand-900 hover:bg-slate-100 transition"
                        >
                            <svg class="size-[17px] text-brand-900" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span>Masuk</span>
                        </a>
                    @endauth

                    <a
                        href="{{ Route::has('public.products') ? route('public.products') : '#' }}"
                        class="inline-flex items-center justify-center gap-2 min-h-9 px-3.5 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.32)] hover:bg-primary-700 transition"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        <span>Toko</span>
                    </a>
                </div>

                {{-- Mobile Menu Toggle --}}
                <button
                    type="button"
                    data-toggle-target="public-mobile-menu"
                    aria-controls="public-mobile-menu"
                    aria-expanded="false"
                    class="xl:hidden inline-flex items-center justify-center p-2 rounded-lg text-brand-500 hover:text-brand-900 hover:bg-slate-100 transition"
                >
                    <span class="sr-only">Buka navigasi</span>
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="public-mobile-menu" class="hidden xl:hidden border-t border-border-subtle bg-white px-4 pt-3 pb-4 space-y-1.5">
            @foreach ($navItems as $item)
                <a
                    href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                    class="block px-3 py-2 rounded-lg text-sm {{ $item['active'] ? 'font-semibold text-primary-600 bg-primary-50' : 'font-medium text-brand-500 hover:bg-slate-50' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 border-t border-border-subtle flex items-center gap-2 md:hidden">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="flex-1 text-center py-2 rounded-lg border border-border-subtle text-sm font-semibold text-brand-900">
                        Dasbor
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2 rounded-lg border border-rose-200 text-sm font-semibold text-rose-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg border border-border-subtle text-sm font-semibold text-brand-900">Masuk</a>
                    <a href="{{ Route::has('public.products') ? route('public.products') : '#' }}" class="flex-1 text-center py-2 rounded-lg bg-primary-600 text-sm font-semibold text-white">Toko</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Global Flash Feedback --}}
    @if (session('success') || session('error') || session('warning'))
        <div class="max-w-[1440px] mx-auto w-full px-4 sm:px-8 lg:px-[72px] mt-4 space-y-2">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('warning'))
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                    {{ session('warning') }}
                </div>
            @endif
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Figma Node 2:574 — Public Footer --}}
    <footer class="bg-brand-800 border-t border-white/10">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] pt-[72px] pb-[56px]">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12">
                {{-- Col 1: Brand & Social Pills --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="space-y-2.5">
                        <div
                            class="size-[38px] rounded-[9px] flex items-center justify-center font-display font-extrabold text-[20px] leading-none text-white shadow-[0_6px_10px_rgba(36,87,214,0.3)]"
                            style="background-image: linear-gradient(135deg, #173b8f 0%, #2457d6 100%);"
                        >
                            G
                        </div>
                        <div>
                            <p class="font-display font-bold text-[13.5px] tracking-[1.08px] text-white">GRESS COLLECTION</p>
                            <p class="font-sans font-semibold text-[9px] tracking-[2.16px] text-[#a3a3a3] mt-0.5">KAOS &amp; SABLON</p>
                        </div>
                    </div>

                    <p class="text-[13.5px] leading-[23px] text-[#c8c8c8] max-w-[360px]">
                        Gress Collection Kaos &amp; Sablon menyediakan layanan konveksi, sablon, bordir, dan percetakan untuk kebutuhan personal, komunitas, usaha, serta instansi.
                    </p>

                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <span class="px-3 py-1.5 rounded-full border border-white/15 text-[12px] text-[#d4d4d4]">Instagram</span>
                        <span class="px-3 py-1.5 rounded-full border border-white/15 text-[12px] text-[#d4d4d4]">Facebook</span>
                        <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full border border-white/15 text-[12px] text-[#d4d4d4] hover:border-primary-300 hover:text-white transition">
                            WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Col 2: Navigasi --}}
                <div class="lg:col-span-2">
                    <h4 class="font-display font-semibold text-[12px] tracking-[1.68px] uppercase text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#a3a3a3]">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ Route::has('public.about') ? route('public.about') : '#' }}" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ Route::has('public.products') ? route('public.products') : '#' }}" class="hover:text-white transition">Produk</a></li>
                        <li><a href="{{ Route::has('public.services') ? route('public.services') : '#' }}" class="hover:text-white transition">Layanan</a></li>
                        <li><a href="{{ Route::has('public.custom-order') ? route('public.custom-order') : '#' }}" class="hover:text-white transition">Pesanan Custom</a></li>
                        <li><a href="{{ Route::has('public.gallery') ? route('public.gallery') : '#' }}" class="hover:text-white transition">Galeri</a></li>
                    </ul>
                </div>

                {{-- Col 3: Layanan --}}
                <div class="lg:col-span-2">
                    <h4 class="font-display font-semibold text-[12px] tracking-[1.68px] uppercase text-white mb-4">Layanan</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#a3a3a3]">
                        <li><a href="{{ Route::has('public.services') ? route('public.services') : '#' }}" class="hover:text-white transition">Konveksi</a></li>
                        <li><a href="{{ Route::has('public.services') ? route('public.services') : '#' }}" class="hover:text-white transition">Sablon</a></li>
                        <li><a href="{{ Route::has('public.services') ? route('public.services') : '#' }}" class="hover:text-white transition">Bordir</a></li>
                        <li><a href="{{ Route::has('public.services') ? route('public.services') : '#' }}" class="hover:text-white transition">Percetakan</a></li>
                        <li><a href="{{ Route::has('public.custom-order') ? route('public.custom-order') : '#' }}" class="hover:text-white transition">Pesanan Custom</a></li>
                    </ul>
                </div>

                {{-- Col 4: Alamat & Kontak --}}
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="font-display font-semibold text-[12px] tracking-[1.68px] uppercase text-white mb-4">Alamat &amp; Kontak</h4>
                    <p class="text-[13.5px] leading-[23px] text-[#c8c8c8]">
                        Jl. Raya Sunan Gunung Jati No. 05 (No. 347/04), Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151.
                    </p>
                    <p class="text-[12.5px] leading-[21px] text-[#a3a3a3]">
                        WhatsApp Resmi:
                        <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="text-white hover:text-primary-300">0812-1470-0434</a> &bull;
                        <a href="https://wa.me/6282127883011" target="_blank" rel="noopener noreferrer" class="hover:text-white">0821-2788-3011</a> &bull;
                        <a href="https://wa.me/62898655318" target="_blank" rel="noopener noreferrer" class="hover:text-white">0898-655-318</a>
                    </p>
                    <div class="pt-1">
                        <a href="{{ Route::has('public.location') ? route('public.location') : '#' }}" class="inline-flex items-center gap-1.5 text-[13.5px] font-semibold text-primary-300 hover:text-white transition">
                            <span>Lihat Lokasi Workshop &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Figma Node 2:653 — Bottom Copyright Bar --}}
        <div class="bg-brand-900 border-t border-white/10">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[12px] text-[#8a8a8a]">
                <p>&copy; {{ date('Y') }} Gress Collection Kaos &amp; Sablon. Seluruh hak cipta dilindungi.</p>
                <p>Desa Wanakaya, Gunungjati, Kabupaten Cirebon</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
