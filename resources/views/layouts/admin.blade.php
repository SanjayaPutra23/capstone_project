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
<body class="min-h-screen bg-surface text-brand-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Figma Node 5:17275 — Owner & Admin Sidebar (272px, #171c28) --}}
        <aside id="admin-sidebar" class="hidden lg:flex lg:w-[272px] lg:flex-col bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
            {{-- Brand Logo --}}
            <div class="px-1.5 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-[11px]">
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
            </div>

            {{-- Role Context Card (Node 5:17289) --}}
            <div class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">PEMILIK &amp; ADMIN</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Manajemen Bisnis</p>
                </div>
            </div>

            {{-- Navigation Menu Groups (Node 5:17296) --}}
            <nav class="flex-1 space-y-0.5 overflow-y-auto text-[13.5px]">
                {{-- Ringkasan --}}
                <p class="px-3 pt-3 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Ringkasan</p>
                <a href="#" class="relative flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] bg-primary-600/25 text-white font-semibold">
                    <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    <span>Dasbor</span>
                </a>

                {{-- Katalog & Produk --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Katalog &amp; Produk</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Manajemen Produk</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Kategori Produk</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Varian &amp; Stok</a>

                {{-- Transaksi --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Transaksi</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Manajemen Pesanan</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Pesanan Custom</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Verifikasi Pembayaran</a>

                {{-- Operasional --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Operasional</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Manajemen Produksi</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Inventaris</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Biaya Produksi</a>

                {{-- Analisis Bisnis --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Analisis Bisnis</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Laporan Bisnis</a>

                {{-- Konten Website --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Konten Website</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Manajemen Beranda</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Tentang &amp; Layanan</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Galeri &amp; Portofolio</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Kontak &amp; Lokasi</a>

                {{-- Administrasi --}}
                <p class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Administrasi</p>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Manajemen Staf</a>
                <a href="#" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">Pengaturan</a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:17468) --}}
            <div class="pt-4 mt-4 border-t border-white/10 space-y-1 text-[13.5px]">
                <a href="{{ url('/') }}" class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition">
                    Lihat Website
                </a>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition text-left">
                            Keluar
                        </button>
                    </form>
                @else
                    <span class="flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium">Keluar</span>
                @endif
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Figma Node 5:17487 — IntegratedDashboard Header (72px) --}}
            <header class="h-[72px] bg-white border-b border-border-subtle px-4 sm:px-7 flex items-center justify-between gap-4">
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

                    <div class="hidden sm:flex items-center gap-2.5 w-full max-w-[380px] h-10 px-3.5 rounded-[10px] bg-surface-tint border border-border-subtle">
                        <svg class="size-4 text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            placeholder="Cari pesanan, produk, atau menu..."
                            class="w-full bg-transparent text-[13px] text-brand-900 placeholder:text-brand-900/50 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex items-center gap-3.5 shrink-0">
                    <a
                        href="{{ url('/') }}"
                        class="hidden sm:inline-flex items-center justify-center min-h-9 px-3.5 rounded-[10px] border border-primary-600 text-[13px] font-semibold text-primary-600 hover:bg-primary-50 transition"
                    >
                        Buka Toko
                    </a>

                    <div class="flex items-center gap-2.5 pl-3.5 border-l border-border-subtle">
                        <div class="size-9 rounded-full bg-brand-900 text-white flex items-center justify-center text-[12px] font-bold">
                            SR
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-[13px] font-bold text-brand-900">{{ auth()->user()->name ?? 'Selamet Riyadi' }}</p>
                            <p class="text-[11.5px] text-brand-400">Pemilik &amp; Admin</p>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-7 space-y-6">
                @hasSection('page_title')
                    <div>
                        <h1 class="font-display text-xl sm:text-2xl font-bold text-brand-900">@yield('page_title')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-sm text-brand-400 mt-0.5">@yield('page_subtitle')</p>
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
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
