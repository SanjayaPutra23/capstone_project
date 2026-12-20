<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Ruang Kerja Produksi') — {{ config('app.name', 'Gress Collection') }}</title>

    @fonts
    <script>try{if(localStorage.getItem('gc_sidebar_collapsed')==='1')document.documentElement.classList.add('sidebar-collapsed');}catch(e){}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden bg-surface-tint text-brand-900 font-sans antialiased">
    @php
        $authUser = auth()->user();
        $activeLinkClass = 'relative flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] bg-primary-600/25 text-white font-semibold';
        $inactiveLinkClass = 'flex items-center gap-[11px] h-[41px] px-3 rounded-[9px] text-[#b5b5b0] font-medium hover:bg-white/5 hover:text-white transition';
    @endphp

    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        {{-- Figma Node 5:14228 — Production Staff Sidebar (272px expanded / 80px collapsed rail, #171c28) --}}
        <aside id="staff-sidebar" data-dashboard-sidebar class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] overflow-y-auto shadow-2xl lg:static lg:z-auto lg:h-screen lg:overflow-y-auto lg:w-[272px] lg:shadow-none bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
            {{-- Brand Logo & Mobile Close Control --}}
            <div data-sidebar-header class="px-1.5 flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" title="Gress Collection Kaos & Sablon" class="flex items-center gap-[11px]">
                    <div
                        class="size-[34px] shrink-0 rounded-[9px] flex items-center justify-center font-display font-extrabold text-[18px] leading-none text-white shadow-[0_6px_10px_rgba(36,87,214,0.3)]"
                        style="background-image: linear-gradient(135deg, #173b8f 0%, #2457d6 100%);"
                    >
                        G
                    </div>
                    <div data-sidebar-label class="flex flex-col whitespace-nowrap">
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
            <div data-sidebar-label class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">OPERASIONAL WORKSHOP</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Ruang Kerja Produksi</p>
                </div>
            </div>

            {{-- Workshop Navigation Menu (Node 5:14249) — Strictly Non-Financial --}}
            <nav class="flex-1 min-h-0 space-y-0.5 overflow-y-auto pt-2 lg:pt-1 text-[13.5px]">
                <p data-sidebar-label class="px-3 pt-2 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Operasional Workshop</p>
                <a href="{{ route('staff.dashboard') }}" data-sidebar-link title="Dasbor Produksi" class="{{ request()->routeIs('staff.dashboard') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('staff.dashboard'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Dasbor Produksi</span>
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
                <a href="{{ route('staff.productions.index') }}" data-sidebar-link title="Antrean Produksi" class="{{ $isAllQueue ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isAllQueue)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Antrean Produksi</span>
                </a>
                <a href="{{ route('staff.productions.index', ['group' => 'active']) }}" data-sidebar-link title="Progres Produksi" class="{{ $isActiveGroup ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isActiveGroup)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Progres Produksi</span>
                </a>
                <a href="{{ route('staff.productions.index', ['group' => 'qc']) }}" data-sidebar-link title="Pengendalian Kualitas" class="{{ $isQcGroup ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isQcGroup)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Pengendalian Kualitas</span>
                </a>
                <a href="{{ route('staff.productions.index', ['status' => 'completed']) }}" data-sidebar-link title="Riwayat Produksi" class="{{ $isHistory ? $activeLinkClass : $inactiveLinkClass }}">
                    @if ($isHistory)
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Riwayat Produksi</span>
                </a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:14310 — Distinct Bright Sky-Blue Action Boxes) --}}
            <div class="shrink-0 pt-4 mt-4 border-t border-white/10 space-y-2.5 text-[13px]">
                <a
                    href="{{ route('home') }}"
                    data-sidebar-action-btn
                    title="Lihat Website"
                    class="w-full flex items-center gap-2.5 h-[42px] px-3.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold border border-sky-300/70 shadow-md shadow-sky-400/30 transition duration-200 cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                    <span data-sidebar-label class="truncate">Lihat Website</span>
                </a>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            data-sidebar-action-btn
                            title="Keluar"
                            class="w-full flex items-center gap-2.5 h-[42px] px-3.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold border border-sky-300/70 shadow-md shadow-sky-400/30 transition duration-200 text-left cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span data-sidebar-label class="truncate">Keluar</span>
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

                    <button
                        type="button"
                        data-sidebar-collapse-toggle
                        aria-controls="staff-sidebar"
                        aria-expanded="true"
                        aria-label="Buka atau tutup sidebar"
                        title="Ciutkan sidebar"
                        class="hidden lg:inline-flex size-10 shrink-0 items-center justify-center rounded-[10px] bg-surface-tint border border-border-subtle text-brand-600 hover:text-primary-600 hover:border-primary-300 hover:bg-primary-50/70 transition cursor-pointer"
                    >
                        <svg data-sidebar-icon-close class="size-[19px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v16m6.75-10.25L13.5 12l2.25 2.25" />
                        </svg>
                        <svg data-sidebar-icon-open class="size-[19px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v16m4.5-10.25L15.75 12l-2.25 2.25" />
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
