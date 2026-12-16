<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Workshop Produksi') — {{ config('app.name', 'Gress Collection') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-950 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- High-Contrast Workshop Sidebar for Production Staff --}}
        <aside id="staff-sidebar" class="hidden lg:flex lg:w-72 lg:flex-col bg-brand-950 text-white border-r-2 border-accent-500 shrink-0">
            <div class="h-16 px-5 flex items-center justify-between bg-brand-900 border-b border-brand-800">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg bg-accent-500 text-brand-950 flex items-center justify-center font-black text-sm">
                        WS
                    </div>
                    <div>
                        <span class="block text-sm font-extrabold tracking-tight text-white leading-none">WORKSHOP GRESS</span>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-accent-400 mt-0.5">Staf Produksi &amp; QC</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-2 text-sm">
                <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-accent-400 mb-2">Alur Kerja Lantai Produksi</p>

                <a href="#" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-accent-500 text-brand-950 font-bold shadow-xs">
                    <span>Antrean Produksi Aktif</span>
                    <span class="rounded bg-brand-950/15 px-2 py-0.5 text-xs font-extrabold">WIP</span>
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-slate-200 font-medium hover:bg-brand-800 hover:text-white transition">
                    Log Tahapan (Cutting / Sablon / Jahit)
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-slate-200 font-medium hover:bg-brand-800 hover:text-white transition">
                    Pemeriksaan Kualitas (QC)
                </a>
                <a href="#" class="block px-3 py-2.5 rounded-lg text-slate-200 font-medium hover:bg-brand-800 hover:text-white transition">
                    Cek Stok Bahan &amp; Kaos Polos
                </a>
            </nav>

            <div class="p-4 border-t border-brand-800 bg-brand-900/70">
                <p class="text-xs font-bold text-white">{{ auth()->user()->name ?? 'Staf Workshop Gress' }}</p>
                <p class="text-[11px] font-semibold text-slate-400">Workshop Gunungjati — Cirebon</p>
            </div>
        </aside>

        {{-- Workshop Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-brand-900 text-white border-b-2 border-accent-500 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        data-toggle-target="staff-sidebar"
                        aria-controls="staff-sidebar"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-white hover:bg-brand-800"
                    >
                        <span class="sr-only">Toggle menu workshop</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-extrabold tracking-tight">
                            @yield('page_title', 'Panel Operasional Produksi & QC')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-accent-500 px-2.5 py-1 text-xs font-extrabold text-brand-950 uppercase tracking-wide">
                        Shift Aktif
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-brand-800 text-xs font-bold text-white hover:bg-brand-700 border border-brand-700">
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if (session('success'))
                    <div class="rounded-xl border-2 border-emerald-600 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="rounded-xl border-2 border-rose-600 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-900">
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
