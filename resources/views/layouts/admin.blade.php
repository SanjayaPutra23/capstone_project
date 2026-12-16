<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin') — {{ config('app.name', 'Gress Collection') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-surface text-brand-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Owner / Admin Sidebar --}}
        <aside id="admin-sidebar" class="hidden lg:flex lg:w-72 lg:flex-col bg-brand-900 text-slate-200 border-r border-brand-800 shrink-0">
            {{-- Brand Header --}}
            <div class="h-16 px-6 flex items-center justify-between border-b border-brand-800">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg bg-accent-500 text-brand-950 flex items-center justify-center font-extrabold text-sm">
                        GC
                    </div>
                    <div>
                        <span class="block text-sm font-extrabold text-white tracking-tight leading-none">GRESS COLLECTION</span>
                        <span class="block text-[11px] font-semibold text-accent-400 mt-0.5">Owner &amp; Admin Panel</span>
                    </div>
                </a>
            </div>

            {{-- Navigation Groups --}}
            <nav class="flex-1 px-4 py-5 space-y-6 overflow-y-auto text-sm">
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Ringkasan</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-brand-800 text-white font-semibold">
                                <span class="h-2 w-2 rounded-full bg-accent-500"></span>
                                <span>Dashboard Eksekutif</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Transaksi &amp; Pesanan</p>
                    <ul class="space-y-1">
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Pesanan Ready Stock</a></li>
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Verifikasi Pembayaran</a></li>
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Custom Order &amp; Quotation</a></li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Katalog &amp; Gudang</p>
                    <ul class="space-y-1">
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Kategori &amp; Produk</a></li>
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Inventaris &amp; Mutasi Stok</a></li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Workshop &amp; Keuangan</p>
                    <ul class="space-y-1">
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Monitoring &amp; Biaya Produksi</a></li>
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Laporan Penjualan &amp; Laba</a></li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Company Profile (CMS)</p>
                    <ul class="space-y-1">
                        <li><a href="#" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-brand-800 hover:text-white transition">Halaman, Layanan &amp; Portofolio</a></li>
                    </ul>
                </div>
            </nav>

            {{-- Active Admin Info --}}
            <div class="p-4 border-t border-brand-800 bg-brand-950/60">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Bapak Selamet Riyadi' }}</p>
                        <p class="text-[11px] text-accent-400 font-medium">Owner / Admin</p>
                    </div>
                    <a href="{{ url('/') }}" class="text-xs text-slate-400 hover:text-white font-medium">Lihat Web</a>
                </div>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        data-toggle-target="admin-sidebar"
                        aria-controls="admin-sidebar"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                    >
                        <span class="sr-only">Toggle menu admin</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-brand-900 leading-tight">
                            @yield('page_title', 'Dashboard Owner & Admin')
                        </h1>
                        @hasSection('page_subtitle')
                            <p class="text-xs text-slate-500">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 border border-amber-200">
                        Role: Owner / Admin
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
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
