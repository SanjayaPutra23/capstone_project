<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Pelanggan') — {{ config('app.name', 'Gress Collection') }}</title>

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
        {{-- Figma Node 5:10800 — Portal Pelanggan Sidebar (272px expanded / 80px collapsed rail, #171c28) --}}
        <aside id="customer-sidebar" data-dashboard-sidebar class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] overflow-y-auto shadow-2xl lg:static lg:z-auto lg:h-screen lg:overflow-y-auto lg:w-[272px] lg:shadow-none bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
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
                    data-toggle-target="customer-sidebar"
                    aria-label="Tutup sidebar pelanggan"
                    class="lg:hidden p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition"
                >
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Role Context Card (Node 5:10814) --}}
            <div data-sidebar-label class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">PORTAL PELANGGAN</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Akun Saya</p>
                </div>
            </div>

            {{-- Customer Navigation (Node 5:10821) --}}
            <nav class="flex-1 min-h-0 space-y-0.5 overflow-y-auto pt-2 lg:pt-1 text-[13.5px]">
                <p data-sidebar-label class="px-3 pt-2 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Portal Pelanggan</p>
                <a href="{{ route('customer.dashboard') }}" data-sidebar-link title="Dasbor" class="{{ request()->routeIs('customer.dashboard') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.dashboard'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Dasbor</span>
                </a>
                <a href="{{ route('customer.profile') }}" data-sidebar-link title="Profil Saya" class="{{ request()->routeIs('customer.profile*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.profile*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Profil Saya</span>
                </a>

                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Transaksi &amp; Pesanan</p>
                <a href="{{ route('customer.cart.index') }}" data-sidebar-link title="Keranjang Belanja" class="{{ request()->routeIs('customer.cart.*') || request()->routeIs('customer.checkout.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.cart.*') || request()->routeIs('customer.checkout.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Keranjang Belanja</span>
                </a>
                <a href="{{ route('customer.orders.index') }}" data-sidebar-link title="Pesanan Saya" class="{{ request()->routeIs('customer.orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Pesanan Saya</span>
                </a>
                <a href="{{ route('customer.custom-orders.index') }}" data-sidebar-link title="Pesanan Custom" class="{{ request()->routeIs('customer.custom-orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.custom-orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Pesanan Custom</span>
                </a>
                <a href="{{ route('customer.quotations.index') }}" data-sidebar-link title="Penawaran Harga" class="{{ request()->routeIs('customer.quotations.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('customer.quotations.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" />
                    </svg>
                    <span data-sidebar-label class="truncate">Penawaran Harga</span>
                </a>
                <a href="{{ route('public.products') }}" data-sidebar-link title="Jelajahi Toko" class="{{ $inactiveLinkClass }}">
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Jelajahi Toko</span>
                </a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:10882 — Distinct Bright Sky-Blue Action Boxes) --}}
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
            </div>
        </aside>

        {{-- Main Customer Portal Column --}}
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
            {{-- Figma Node 5:10909 — Header (72px) --}}
            <header class="h-[72px] shrink-0 bg-white border-b border-border-subtle px-4 sm:px-7 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button
                        type="button"
                        data-toggle-target="customer-sidebar"
                        aria-controls="customer-sidebar"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-brand-500 hover:bg-slate-100"
                    >
                        <span class="sr-only">Toggle sidebar pelanggan</span>
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        data-sidebar-collapse-toggle
                        aria-controls="customer-sidebar"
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

                    <form method="GET" action="{{ route('public.products') }}" class="hidden sm:flex items-center gap-2.5 w-full max-w-[380px] h-10 px-3.5 rounded-[10px] bg-surface-tint border border-border-subtle">
                        <svg class="size-4 text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            aria-label="Cari produk di katalog"
                            placeholder="Cari produk kaos, jaket, atau seragam..."
                            class="w-full bg-transparent text-[13px] text-brand-900 placeholder:text-brand-900/50 focus:outline-none"
                        >
                    </form>
                </div>

                <div class="flex items-center gap-3.5 shrink-0">
                    <a
                        href="{{ route('customer.cart.index') }}"
                        class="inline-flex items-center justify-center min-h-9 px-3.5 rounded-[10px] bg-surface-tint border border-border-subtle text-[13px] font-semibold text-brand-800 hover:border-primary-500 transition"
                    >
                        Keranjang ({{ $authUser?->cart?->items()->sum('quantity') ?? 0 }})
                    </a>
                    <a
                        href="{{ route('public.products') }}"
                        class="hidden sm:inline-flex items-center justify-center min-h-9 px-3.5 rounded-[10px] border border-primary-600 text-[13px] font-semibold text-primary-600 hover:bg-primary-50 transition"
                    >
                        Buka Toko
                    </a>

                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 pl-3.5 border-l border-border-subtle">
                        <div class="size-9 rounded-full bg-brand-900 text-white flex items-center justify-center text-[12px] font-bold">
                            {{ $authUser?->initials() ?? 'PD' }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-[13px] font-bold text-brand-900">{{ $authUser?->name ?? 'Pelanggan' }}</p>
                            <p class="text-[11.5px] text-brand-400">Pelanggan</p>
                        </div>
                    </a>
                </div>
            </header>

            <main class="flex-1 min-h-0 overflow-y-auto">
                <div class="p-4 sm:p-8 max-w-[1460px] w-full space-y-6">
                @hasSection('breadcrumb')
                    <div class="flex items-center gap-2 text-[12.5px] text-brand-400">
                        <a href="{{ route('customer.dashboard') }}" class="hover:text-brand-900">Akun Saya</a>
                        <span>&rsaquo;</span>
                        <span class="font-bold text-brand-900">@yield('breadcrumb')</span>
                    </div>
                @endif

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
