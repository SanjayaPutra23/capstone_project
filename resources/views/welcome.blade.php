@extends('layouts.public')

@section('title', 'Phase 1 Foundation Ready')

@section('content')
    {{-- Hero Foundation Verification Banner --}}
    <section class="relative overflow-hidden bg-brand-900 text-white border-b border-brand-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="max-w-3xl space-y-5">
                <div class="inline-flex items-center gap-2 rounded-full bg-accent-500/15 border border-accent-500/40 px-3.5 py-1 text-xs font-bold text-accent-400">
                    <span class="h-2 w-2 rounded-full bg-accent-400"></span>
                    <span>CAPSTONE PROJECT MODUL 3 — PHASE 1 VERIFIED</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Gress Collection Integrated Business System —
                    <span class="text-accent-400">Phase 1 Foundation Ready</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                    Fondasi arsitektur <strong>MVC + Service Layer</strong>, skema database <strong>PostgreSQL 24 tabel</strong>,
                    <strong>13 PHP Backed Enums</strong>, <strong>24 Eloquent Models</strong>, data awal realistis, serta sistem desain
                    <strong>Laravel Blade + Tailwind CSS (Vite)</strong> untuk <strong>Gress Collection Kaos &amp; Sablon Cirebon</strong> telah siap menuju Phase 2–7.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="#layanan" class="px-5 py-2.5 rounded-xl bg-accent-500 text-brand-950 text-sm font-extrabold hover:bg-accent-400 transition shadow-sm">
                        Lihat Ringkasan Fondasi
                    </a>
                    <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-brand-800 text-white border border-brand-700 text-sm font-semibold hover:bg-brand-700 transition">
                        Workshop Gunungjati, Cirebon
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Phase 1 Architecture Readiness Summary --}}
    <section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="mb-8">
            <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900">Ringkasan Kesiapan Infrastruktur Phase 1</h2>
            <p class="text-sm text-slate-600 mt-1">Seluruh komponen inti dibangun mengikuti spesifikasi SRS &amp; Class Diagram Gress Collection.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-surface-card border border-slate-200 p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-brand-900 px-2.5 py-1 text-xs font-bold text-accent-400">PostgreSQL</span>
                <p class="mt-4 text-2xl font-extrabold text-brand-900">24 Tabel</p>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                    Skema relasional utuh dengan Foreign Key ketat, presisi finansial <code class="font-mono text-brand-800">decimal(15,2)</code>, dan composite index.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-slate-200 p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-accent-100 px-2.5 py-1 text-xs font-bold text-accent-800">Domain Layer</span>
                <p class="mt-4 text-2xl font-extrabold text-brand-900">24 Model &amp; 13 Enum</p>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                    Eloquent Models dengan Enum casting, relasi polimorfik produksi, serta label status Bahasa Indonesia.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-slate-200 p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Seeders</span>
                <p class="mt-4 text-2xl font-extrabold text-brand-900">3 Peran &amp; Katalog</p>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                    Akun Owner, Staf Workshop, Pelanggan Demo, profil nyata Cirebon, katalog varian, dan simulasi low-stock alert.
                </p>
            </div>

            <div class="rounded-2xl bg-surface-card border border-slate-200 p-6 shadow-xs">
                <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-brand-800">UI Foundation</span>
                <p class="mt-4 text-2xl font-extrabold text-brand-900">3 Base Layouts</p>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">
                    Layout responsif <code class="font-mono text-brand-800">public</code>, <code class="font-mono text-brand-800">admin</code>, dan <code class="font-mono text-brand-800">staff</code> bertenaga Tailwind CSS &amp; Vite.
                </p>
            </div>
        </div>
    </section>
@endsection
