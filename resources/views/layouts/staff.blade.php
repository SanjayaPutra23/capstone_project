<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Ruang Kerja Produksi') — {{ config('app.name', 'Gress Collection') }}</title>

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
        {{-- Figma Node 5:14228 — Production Staff Sidebar (272px, #171c28) --}}
        <aside id="staff-sidebar" class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] overflow-y-auto shadow-2xl lg:static lg:z-auto lg:h-screen lg:overflow-y-auto lg:w-[272px] lg:shadow-none bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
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
                    data-toggle-target="staff-sidebar"
                    aria-label="Tutup sidebar produksi"
                    class="lg:hidden p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition"
                >
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Role Context Card (Node 5:14242) --}}
            <div class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">OPERASIONAL WORKSHOP</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Ruang Kerja Produksi</p>
                </div>
            </div>

            {{-- Workshop Navigation Menu (Node 5:14249) — Strictly Non-Financial --}}
            <nav class="flex-1 min-h-0 space-y-0.5 overflow-y-auto text-[13.5px]">
                <p class="px-3 pt-3 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Operasional Workshop</p>
                <a href="{{ route('staff.dashboard') }}" class="{{ request()->routeIs('staff.dashboard') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('staff.dashboard'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Dasbor Produksi</span>
                </a>
                @php
                    $isProdRoute = request()->routeIs('staff.productions.*');
                    $qStatus = request()->query('status');
                    $qGroup = request()->query('group');
                    $isAllQueue = $isProdRoute && empty($qGroup) && ($qStatus === null || $qStatus === '' || $qStatus === 'queued');
                    $isActiveGroup = $isProdRoute && $qGroup === 'active';
                    $isQcGroup = $isProdRoute && ($qGroup === 'qc' || in_array($qStatus, ['qc', 'revision'], true));
                    $isHistory = $isProdRoute && $qStatus === 'completed';
                @endphp
                <a href="{{ route('staff.productions.index') }}" class="{{ $isAllQueue ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isAllQueue)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Antrean Produksi</span>
                </a>
                <a href="{{ route('staff.productions.index', ['group' => 'active']) }}" class="{{ $isActiveGroup ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isActiveGroup)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Progres Produksi</span>
                </a>
                <a href="{{ route('staff.productions.index', ['group' => 'qc']) }}" class="{{ $isQcGroup ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isQcGroup)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Pengendalian Kualitas</span>
                </a>
                <a href="{{ route('staff.productions.index', ['status' => 'completed']) }}" class="{{ $isHistory ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isHistory)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <span>Riwayat Produksi</span>
                </a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:14310) --}}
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

        {{-- Main Workshop Content Column --}}
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
            <header class="h-[72px] shrink-0 bg-white border-b border-border-subtle px-4 sm:px-7 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button
                        type="button"
                        data-toggle-target="staff-sidebar"
                        aria-controls="staff-sidebar"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-brand-500 hover:bg-slate-100"
                    >
                        <span class="sr-only">Toggle sidebar produksi</span>
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <form method="GET" action="{{ route('staff.productions.index') }}" class="hidden sm:flex items-center gap-2.5 w-full max-w-[380px] h-10 px-3.5 rounded-[10px] bg-surface-tint border border-border-subtle">
                        <svg class="size-4 text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari kode CST-... atau jenis pakaian..."
                            class="w-full bg-transparent text-[13px] text-brand-900 placeholder:text-brand-900/50 focus:outline-none"
                        >
                    </form>
                </div>

                <div class="flex items-center gap-3.5 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 min-h-9 px-3.5 rounded-[10px] bg-primary-50 border border-primary-200 text-[12px] font-semibold text-primary-700">
                        <span class="size-2 rounded-full bg-primary-600"></span>
                        <span>Workshop Gunungjati</span>
                    </span>

                    <div class="flex items-center gap-2.5 pl-3.5 border-l border-border-subtle">
                        <div class="size-9 rounded-full bg-brand-900 text-white flex items-center justify-center text-[12px] font-bold">
                            {{ $authUser?->initials() ?? 'SP' }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-[13px] font-bold text-brand-900">{{ $authUser?->name ?? 'Staf Workshop Gress' }}</p>
                            <p class="text-[11.5px] text-brand-400">Staf Produksi</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 min-h-0 overflow-y-auto">
                <div class="p-4 sm:p-8 max-w-[1460px] w-full space-y-6">
                @hasSection('page_title')
                    <div>
                        <h1 class="font-display text-2xl sm:text-[30px] font-semibold tracking-tight text-brand-900">@yield('page_title')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-sm text-brand-400 mt-1">@yield('page_subtitle')</p>
                        @endif
                    </div>
                @endif

                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ \App\Services\ProductionService::sanitizeTextForStaff((string) session('success')) }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                        {{ \App\Services\ProductionService::sanitizeTextForStaff((string) session('error')) }}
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
