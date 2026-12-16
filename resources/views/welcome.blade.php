@extends('layouts.public')

@section('title', 'Phase 1 Foundation Ready')

@section('content')
    {{-- Hero Foundation Verification Banner (Aligned with GS-COLLECTION Figma Design Tokens) --}}
    <section class="relative overflow-hidden bg-brand-900 text-white border-b border-white/10">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] py-16 sm:py-20">
            <div class="max-w-3xl space-y-5">
                <div class="inline-flex items-center gap-2.5 text-[11.5px] font-bold uppercase tracking-[1.4px] text-primary-300">
                    <span class="inline-block w-6 h-0.5 bg-primary-400"></span>
                    <span>CAPSTONE PROJECT MODUL 3 &mdash; FIGMA DESIGN SYNCED</span>
                </div>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                    Gress Collection Integrated Business System &mdash;
                    <span class="text-primary-300">Phase 1 Foundation Ready</span>
                </h1>

                <p class="text-base sm:text-[16.5px] text-[#c8c8c8] leading-relaxed">
                    Fondasi arsitektur <strong>MVC + Service Layer</strong>, skema database <strong>PostgreSQL 24 tabel</strong>,
                    <strong>13 PHP Backed Enums</strong>, <strong>24 Eloquent Models</strong>, seeder realistis, serta sistem desain
                    <strong>Poppins + Inter</strong> dan 3 base layout yang telah disinkronkan langsung dengan file Figma
                    <strong>GS-COLLECTION</strong> siap menuju Phase 2&ndash;7.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#layanan"
                        class="inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_16px_rgba(36,87,214,0.35)] hover:bg-primary-700 transition"
                    >
                        Lihat Ringkasan Fondasi &rarr;
                    </a>
                    <a
                        href="https://wa.me/6281214700434"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-brand-800 text-white border border-white/15 text-[13.5px] font-semibold hover:bg-brand-700 transition"
                    >
                        Workshop Gunungjati, Cirebon
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Phase 1 Architecture Readiness Summary --}}
    <section id="layanan" class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] py-14">
        <div class="mb-8">
            <h2 class="font-display text-xl sm:text-2xl font-bold text-brand-900">Ringkasan Kesiapan Infrastruktur Phase 1</h2>
            <p class="text-sm text-brand-400 mt-1">Seluruh komponen inti dibangun mengikuti SRS, Class Diagram, dan Design System Figma GS-COLLECTION.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-surface-card border border-border-subtle p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-primary-50 px-2.5 py-1 text-xs font-bold text-primary-600">PostgreSQL</span>
                <p class="mt-4 font-display text-2xl font-bold text-brand-900">24 Tabel</p>
                <p class="mt-1 text-xs text-brand-500 leading-relaxed">
                    Skema relasional utuh dengan Foreign Key ketat, presisi finansial <code class="font-mono text-brand-800">decimal(15,2)</code>, dan composite index.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-border-subtle p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-primary-50 px-2.5 py-1 text-xs font-bold text-primary-600">Domain Layer</span>
                <p class="mt-4 font-display text-2xl font-bold text-brand-900">24 Model &amp; 13 Enum</p>
                <p class="mt-1 text-xs text-brand-500 leading-relaxed">
                    Eloquent Models dengan Enum casting, relasi polimorfik produksi, serta label status Bahasa Indonesia.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-border-subtle p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Seeders</span>
                <p class="mt-4 font-display text-2xl font-bold text-brand-900">3 Peran &amp; Katalog</p>
                <p class="mt-1 text-xs text-brand-500 leading-relaxed">
                    Akun Owner, Staf Workshop, Pelanggan Demo, profil nyata Cirebon, katalog varian, dan simulasi low-stock alert.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-border-subtle p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-brand-900 px-2.5 py-1 text-xs font-bold text-primary-300">Figma Synced UI</span>
                <p class="mt-4 font-display text-2xl font-bold text-brand-900">3 Base Layouts</p>
                <p class="mt-1 text-xs text-brand-500 leading-relaxed">
                    Shell <code class="font-mono text-brand-800">public</code>, <code class="font-mono text-brand-800">admin</code>, dan <code class="font-mono text-brand-800">staff</code> selaras dengan token Figma (<code class="font-mono">#171c28</code> &amp; <code class="font-mono">#2457d6</code>).
                </p>
            </div>
        </div>
    </section>
@endsection
