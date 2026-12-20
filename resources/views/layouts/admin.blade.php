<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Manajemen Bisnis') — {{ config('app.name', 'Gress Collection') }}</title>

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
        {{-- Figma Node 5:17275 — Owner & Admin Sidebar (272px expanded / 80px collapsed rail, #171c28) --}}
        <aside id="admin-sidebar" data-dashboard-sidebar class="hidden lg:flex flex-col fixed inset-y-0 left-0 z-50 w-[272px] max-w-[85vw] overflow-y-auto shadow-2xl lg:static lg:z-auto lg:h-screen lg:overflow-y-auto lg:w-[272px] lg:shadow-none bg-brand-900 text-white border-r border-white/10 px-4 py-[22px] shrink-0">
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
            <div data-sidebar-label class="px-1 pt-[18px] pb-3">
                <div class="rounded-[10px] bg-brand-800 border border-white/10 p-3.5">
                    <p class="text-[10px] font-bold tracking-[1.4px] uppercase text-primary-300">PEMILIK &amp; ADMIN</p>
                    <p class="font-display font-semibold text-[14.5px] text-white mt-0.5">Manajemen Bisnis</p>
                </div>
            </div>

            {{-- Navigation Menu Groups (Node 5:17296) --}}
            <nav class="flex-1 min-h-0 space-y-0.5 overflow-y-auto pt-2 lg:pt-1 text-[13.5px]">
                {{-- Ringkasan --}}
                <p data-sidebar-label class="px-3 pt-2 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Ringkasan</p>
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" data-sidebar-link title="Dasbor" class="{{ request()->routeIs('admin.dashboard') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.dashboard'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Dasbor</span>
                </a>

                {{-- Konten Website (CMS — Phase 2 Active) --}}
                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Konten Website (CMS)</p>
                <a href="{{ Route::has('admin.cms.pages.index') ? route('admin.cms.pages.index') : '#' }}" data-sidebar-link title="Halaman & Profil Usaha" class="{{ request()->routeIs('admin.cms.pages.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.pages.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Halaman &amp; Profil Usaha</span>
                </a>
                <a href="{{ Route::has('admin.cms.services.index') ? route('admin.cms.services.index') : '#' }}" data-sidebar-link title="Tentang & Layanan" class="{{ request()->routeIs('admin.cms.services.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.services.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Tentang &amp; Layanan</span>
                </a>
                <a href="{{ Route::has('admin.cms.portfolios.index') ? route('admin.cms.portfolios.index') : '#' }}" data-sidebar-link title="Galeri & Portofolio" class="{{ request()->routeIs('admin.cms.portfolios.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.cms.portfolios.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Galeri &amp; Portofolio</span>
                </a>

                {{-- Katalog & Produk (Phase 3 Active) --}}
                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Katalog &amp; Produk</p>
                <a href="{{ route('admin.products.index') }}" data-sidebar-link title="Manajemen Produk" class="{{ request()->routeIs('admin.products.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.products.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span data-sidebar-label class="truncate">Manajemen Produk</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" data-sidebar-link title="Kategori & Varian" class="{{ request()->routeIs('admin.categories.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.categories.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Kategori &amp; Varian</span>
                </a>

                {{-- Transaksi (Phase 3 & Phase 4 Active) --}}
                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Transaksi</p>
                <a href="{{ route('admin.orders.index') }}" data-sidebar-link title="Pesanan & Pembayaran" class="{{ request()->routeIs('admin.orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Pesanan &amp; Pembayaran</span>
                </a>
                <a href="{{ route('admin.custom-orders.index') }}" data-sidebar-link title="Pesanan Custom" class="{{ request()->routeIs('admin.custom-orders.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.custom-orders.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Pesanan Custom</span>
                </a>

                {{-- Operasional, Biaya, Laporan & Tim (All Modules Active) --}}
                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Operasional &amp; Laporan</p>
                <a href="{{ route('admin.inventories.index') }}" data-sidebar-link title="Inventaris Gudang" class="{{ request()->routeIs('admin.inventories.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.inventories.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Inventaris Gudang</span>
                </a>
                <a href="{{ route('admin.productions.index') }}" data-sidebar-link title="Produksi & QC" class="{{ request()->routeIs('admin.productions.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.productions.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Produksi &amp; QC</span>
                </a>
                <a href="{{ route('admin.costs.index') }}" data-sidebar-link title="Biaya Produksi (HPP)" class="{{ request()->routeIs('admin.costs.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.costs.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Biaya Produksi (HPP)</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" data-sidebar-link title="Laporan Bisnis" class="{{ request()->routeIs('admin.reports.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.reports.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Laporan Bisnis</span>
                </a>

                <p data-sidebar-label class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-[1.4px] uppercase text-[#737373]">Pengguna &amp; Akses</p>
                <a href="{{ route('admin.staff.index') }}" data-sidebar-link title="Manajemen Staf" class="{{ request()->routeIs('admin.staff.*') ? $activeLinkClass : $inactiveLinkClass }}">
                    @if (request()->routeIs('admin.staff.*'))
                        <span class="absolute left-0 top-[9px] h-[23px] w-[3px] rounded-r-[3px] bg-primary-400"></span>
                    @endif
                    <svg class="size-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span data-sidebar-label class="truncate">Manajemen Staf</span>
                </a>
            </nav>

            {{-- Bottom Sidebar Actions (Node 5:17468 — Distinct Bright Sky-Blue Action Boxes) --}}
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

                    <button
                        type="button"
                        data-sidebar-collapse-toggle
                        aria-controls="admin-sidebar"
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
