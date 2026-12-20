<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Manajemen Bisnis') — {{ config('app.name', 'Gress Collection') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden bg-surface-tint text-brand-900 font-sans antialiased">
    @php
        $authUser = auth()->user();
        $activeLinkClass = 'relative flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] bg-primary-600/25 text-white font-semibold';
        $inactiveLinkClass = 'flex items-center justify-between gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition';
    @endphp

    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        {{-- Figma Node 5:17275 — Owner & Admin Sidebar (272px, #171c28) --}}
        <aside id="admin-sidebar" class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] overflow-y-auto shadow-2xl lg:static lg:z-auto lg:h-screen lg:overflow-y-auto lg:w-[272px] lg:shadow-none bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
            {{-- Brand Logo --}}
            <div class="px-1.5 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-[11px]">
                    <div
                        class="size-[34px] rounded-[9px] flex items-center justify-center font-display font-extrabold text-[18px] leading-none text-white shadow-[0_6px_10px_rgba(36,87,214,0.3)]"
                        style="background-image: linear-gradient(135deg, #173b8f 0%, #2457d6 100%);"
                    >
                        G
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-[13.5px] leading-[15px] tracking-[1.08px] text-white">GRESS COLLECTION</span>
                        <span class="font-sans font-semibold text-[9px] leading-[11px] tracking-[2.16px] text-[#a3a3a3] mt-0.5">KAOS &amp; SABLON</span>
                    </div>
                </a>
                <button
                    type="button"
                    data-toggle-target="admin-sidebar"
                    aria-label="Tutup sidebar admin"
                    class="lg:hidden p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition"
                >
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Role Context Card (Node 5:17289) --}}
            <div class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">PEMILIK &amp; ADMIN</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Manajemen Bisnis</p>
                </div>
            </div>

            {{-- Navigation Menu Groups (Node 5:17296) --}}
            <nav class="flex-1 min-h-0 space-y-0.5 overflow-y-auto text-[13.5px]">
                {{-- Ringkasan --}}
                <p class="px-3 pt-3 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Ringkasan</p>
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" class="{{ request()->routeIs('admin.dashboard') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.dashboard'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Dasbor</span>
                </a>

                {{-- Konten Website (CMS — Phase 2 Active) --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Konten Website (CMS)</p>
                <a href="{{ Route::has('admin.cms.pages.index') ? route('admin.cms.pages.index') : '#' }}" class="{{ request()->routeIs('admin.cms.pages.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.pages.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Halaman &amp; Profil Usaha</span>
                </a>
                <a href="{{ Route::has('admin.cms.services.index') ? route('admin.cms.services.index') : '#' }}" class="{{ request()->routeIs('admin.cms.services.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.services.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Tentang &amp; Layanan</span>
                </a>
                <a href="{{ Route::has('admin.cms.portfolios.index') ? route('admin.cms.portfolios.index') : '#' }}" class="{{ request()->routeIs('admin.cms.portfolios.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.portfolios.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Galeri &amp; Portofolio</span>
                </a>

                {{-- Katalog & Produk (Phase 3 Active) --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Katalog &amp; Produk</p>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.products.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Manajemen Produk</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.categories.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Kategori &amp; Varian</span>
                </a>

                {{-- Transaksi (Phase 3 & Phase 4 Active) --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Transaksi</p>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Pesanan &amp; Pembayaran</span>
                </a>
                <a href="{{ route('admin.custom-orders.index') }}" class="{{ request()->routeIs('admin.custom-orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.custom-orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Pesanan Custom</span>
                </a>

                {{-- Operasional, Biaya, Laporan & Tim (All Modules Active) --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Operasional &amp; Laporan</p>
                <a href="{{ route('admin.inventories.index') }}" class="{{ request()->routeIs('admin.inventories.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.inventories.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Inventaris Gudang</span>
                </a>
                <a href="{{ route('admin.productions.index') }}" class="{{ request()->routeIs('admin.productions.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.productions.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Produksi &amp; QC</span>
                </a>
                <a href="{{ route('admin.costs.index') }}" class="{{ request()->routeIs('admin.costs.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.costs.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Biaya Produksi (HPP)</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.reports.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Laporan Bisnis</span>
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Pengguna &amp; Akses</p>
                <a href="{{ route('admin.staff.index') }}" class="{{ request()->routeIs('admin.staff.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.staff.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Manajemen Staf</span>
                </a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:17468) --}}
            <div class="shrink-0 pt-4 mt-4 border-t border-white/10 space-y-1 text-[13.5px]">
                <a href="{{ route('home') }}" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">
                    Lihat Website
                </a>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition text-left">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
            {{-- Figma Node 5:17487 — IntegratedDashboard Header (72px) --}}
            <header class="h-[72px] shrink-0 bg-white border-b border-border-subtle px-4 sm:px-7 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button
                        type="button"
                        data-toggle-target="admin-sidebar"
                        aria-controls="admin-sidebar"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-brand-500 hover:bg-slate-100"
                    >
                        <span class="sr-only">Toggle sidebar admin</span>
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <form method="GET" action="{{ route('admin.orders.index') }}" class="hidden sm:flex items-center gap-2.5 w-full max-w-[380px] h-10 px-3.5 rounded-[10px] bg-surface-tint border border-border-subtle">
                        <svg class="size-4 text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            aria-label="Cari pesanan"
                            placeholder="Cari kode pesanan atau nama pelanggan..."
                            class="w-full bg-transparent text-[13px] text-brand-900 placeholder:text-brand-900/50 focus:outline-none"
                        >
                    </form>
                </div>

                <div class="flex items-center gap-3.5 shrink-0">
                    <a
                        href="{{ Route::has('public.products') ? route('public.products') : route('home') }}"
                        class="hidden sm:inline-flex items-center justify-center min-h-9 px-3.5 rounded-[10px] border border-primary-600 text-[13px] font-semibold text-primary-600 hover:bg-primary-50 transition"
                    >
                        Buka Toko
                    </a>

                    <div class="flex items-center gap-2.5 pl-3.5 border-l border-border-subtle">
                        <div class="size-9 rounded-full bg-brand-900 text-white flex items-center justify-center text-[12px] font-bold">
                            {{ $authUser?->initials() ?? 'SR' }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-[13px] font-bold text-brand-900">{{ $authUser?->name ?? 'Bapak Selamet Riyadi' }}</p>
                            <p class="text-[11.5px] text-brand-400">Pemilik &amp; Admin</p>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 min-h-0 overflow-y-auto">
                <div class="p-4 sm:p-8 max-w-[1460px] w-full space-y-6">
                {{-- Breadcrumb + Title Header --}}
                @hasSection('breadcrumb')
                    <div class="flex items-center gap-2 text-[12.5px] text-brand-400">
                        <span>Manajemen Bisnis</span>
                        <span>&rsaquo;</span>
                        <span class="font-bold text-brand-900">@yield('breadcrumb')</span>
                    </div>
                @endif

                @hasSection('page_title')
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h1 class="font-display text-2xl sm:text-[30px] font-semibold tracking-tight text-brand-900 leading-tight">
                                @yield('page_title')
                            </h1>
                            @hasSection('page_subtitle')
                                <p class="text-sm text-brand-400 mt-1">@yield('page_subtitle')</p>
                            @endif
                        </div>
                        @hasSection('page_actions')
                            <div class="flex items-center gap-2.5">
                                @yield('page_actions')
                            </div>
                        @endif
                    </div>
                @endif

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

                @yield('content')
                {{ $slot ?? '' }}
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
