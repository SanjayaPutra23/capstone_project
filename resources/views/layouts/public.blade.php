<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Gress Collection Kaos & Sablon Cirebon — Pusat Konveksi Kaos, Sablon Manual & DTF, Bordir Komputer, Seragam, Jaket, dan Katalog Ready Stock.">

    <title>@hasSection('title')@yield('title') — {{ config('app.name', 'Gress Collection') }}@else{{ config('app.name', 'Gress Collection') }} — Kaos & Sablon Cirebon @endif</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-surface text-brand-900 font-sans antialiased selection:bg-accent-500 selection:text-white">
    {{-- Top Workshop Info Strip --}}
    <div class="bg-brand-950 text-slate-300 text-xs border-b border-brand-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <p class="flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-full bg-accent-500"></span>
                <span>Workshop Cirebon: Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04, Gunungjati</span>
            </p>
            <div class="flex items-center gap-4">
                <span>Senin – Sabtu (08.00 – 17.00 WIB)</span>
                <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="text-accent-400 hover:text-accent-300 font-medium transition">
                    WA: 0812-1470-0434
                </a>
            </div>
        </div>
    </div>

    {{-- Main Public Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Brand Identity --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="h-10 w-10 rounded-xl bg-brand-900 text-white flex items-center justify-center font-extrabold text-sm tracking-tight shadow-sm group-hover:bg-accent-600 transition">
                        GC
                    </div>
                    <div>
                        <span class="block text-base font-extrabold tracking-tight text-brand-900 leading-none">
                            GRESS COLLECTION
                        </span>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-accent-600 mt-0.5">
                            Kaos &amp; Sablon Cirebon
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                    <a href="{{ url('/') }}" class="text-brand-900 font-semibold hover:text-accent-600 transition">Beranda</a>
                    <a href="#layanan" class="hover:text-accent-600 transition">Layanan</a>
                    <a href="#katalog" class="hover:text-accent-600 transition">Katalog Ready Stock</a>
                    <a href="#custom-order" class="hover:text-accent-600 transition">Custom Order</a>
                    <a href="#kontak" class="hover:text-accent-600 transition">Kontak Workshop</a>
                </nav>

                {{-- Desktop Actions --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <span class="text-xs font-medium text-slate-500">Halo, {{ auth()->user()->name }}</span>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-brand-800 hover:text-accent-600 transition">
                                Masuk
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-brand-900 text-white text-sm font-semibold hover:bg-brand-800 transition shadow-xs">
                                Daftar Pelanggan
                            </a>
                        @endif
                    @endauth
                    <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-lg bg-accent-500 text-brand-950 text-sm font-bold hover:bg-accent-400 transition shadow-xs">
                        Konsultasi Sablon
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <button
                    type="button"
                    data-toggle-target="public-mobile-menu"
                    aria-controls="public-mobile-menu"
                    aria-expanded="false"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-brand-900 hover:bg-slate-100 transition"
                >
                    <span class="sr-only">Buka menu navigasi</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="public-mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-2">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-900 bg-slate-100">Beranda</a>
            <a href="#layanan" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Layanan</a>
            <a href="#katalog" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Katalog Ready Stock</a>
            <a href="#custom-order" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Custom Order</a>
            <a href="#kontak" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Kontak Workshop</a>
            <div class="pt-2 border-t border-slate-100 flex flex-col gap-2">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="w-full text-center px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-brand-900">Masuk</a>
                @endif
                <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="w-full text-center px-4 py-2 rounded-lg bg-accent-500 text-brand-950 text-sm font-bold">
                    Hubungi WhatsApp
                </a>
            </div>
        </div>
    </header>

    {{-- Global Flash Feedback --}}
    @if (session('success') || session('error') || session('warning'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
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

    {{-- Public Footer with Real Gress Collection Cirebon Profile --}}
    <footer id="kontak" class="bg-brand-950 text-slate-300 border-t border-brand-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Brand Column --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-lg bg-accent-500 text-brand-950 flex items-center justify-center font-extrabold text-sm">
                            GC
                        </div>
                        <div>
                            <p class="text-white font-extrabold text-sm tracking-tight">GRESS COLLECTION</p>
                            <p class="text-accent-400 text-xs font-semibold">Kaos &amp; Sablon Cirebon</p>
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">
                        Mitra produksi konveksi kaos, sablon manual &amp; DTF, bordir komputer, seragam instansi, jaket komunitas, serta percetakan promosi berkualitas di Kabupaten Cirebon.
                    </p>
                </div>

                {{-- Services Column --}}
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Layanan Utama</h3>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li>Konveksi Kaos Cotton Combed</li>
                        <li>Sablon Manual (Plastisol/Rubber) &amp; DTF</li>
                        <li>Bordir Komputer Presisi</li>
                        <li>Seragam PDH/PDL, Jersey &amp; Jaket</li>
                        <li>Percetakan Spanduk, Baliho &amp; ID Card</li>
                    </ul>
                </div>

                {{-- Address Column --}}
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Alamat Workshop</h3>
                    <address class="not-italic text-xs leading-relaxed text-slate-400 space-y-2">
                        <p>
                            Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04,<br>
                            Desa Wanakaya, Kec. Gunungjati,<br>
                            Kab. Cirebon, Jawa Barat 45151
                        </p>
                        <p class="text-slate-300 font-medium">Owner: Bapak Selamet Riyadi</p>
                    </address>
                </div>

                {{-- WhatsApp Contacts Column --}}
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Kontak &amp; WhatsApp</h3>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-accent-400 hover:text-accent-300 font-semibold">
                                <span>WA 1:</span> <span>0812-1470-0434</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6282127883011" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-slate-300 hover:text-accent-300">
                                <span>WA 2:</span> <span>0821-2788-3011</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/62898655318" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-slate-300 hover:text-accent-300">
                                <span>WA 3:</span> <span>0898-655-318</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-brand-800/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Gress Collection Kaos &amp; Sablon Cirebon. Seluruh hak cipta dilindungi.</p>
                <p>Gress Collection Integrated Business System</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
