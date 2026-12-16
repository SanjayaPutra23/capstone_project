@extends('layouts.public')

@section('title', 'Kontak Workshop')

@section('content')
    {{-- Figma Node 2:3546 — Kontak Header --}}
    <section class="bg-surface-tint border-b border-border-subtle py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] flex items-start justify-between gap-8">
            <div class="max-w-[780px] space-y-4">
                <nav class="flex items-center gap-2 text-[12.5px] text-brand-400">
                    <a href="{{ route('home') }}" class="font-medium text-brand-500 hover:text-primary-600">Beranda</a>
                    <span>&rsaquo;</span>
                    <span>Kontak</span>
                </nav>

                <div class="inline-flex items-center gap-2.5 pt-2">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">KONTAK</span>
                </div>

                <h1 class="font-display font-semibold text-3xl sm:text-5xl lg:text-[54px] lg:leading-[60px] tracking-[-1.3px] text-brand-900">
                    Mari Diskusikan Kebutuhan Produksi Anda.
                </h1>

                <p class="text-[15.5px] leading-[26px] text-brand-500 max-w-[620px]">
                    Sampaikan rencana pembuatan pakaian atau percetakan Anda dan tim workshop Gress Collection Cirebon siap membantu mengarahkannya.
                </p>
            </div>

            <span class="hidden lg:block text-[11px] font-bold tracking-[2.2px] text-brand-400 uppercase pt-6">
                KONTAK / 05
            </span>
        </div>
    </section>

    {{-- Contact Details + Form (Figma Node 2:3627) --}}
    <section class="bg-white py-20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">
                {{-- Left Column: Real Gress Collection Details --}}
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                            <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">HUBUNGI KAMI</span>
                        </div>
                        <h2 class="mt-3 font-display font-semibold text-3xl text-brand-900">
                            Gress Collection, Wanakaya &mdash; Cirebon.
                        </h2>
                    </div>

                    <div class="divide-y divide-border-subtle border-t border-border-subtle">
                        <div class="py-4">
                            <p class="text-[11px] font-bold tracking-[1.3px] uppercase text-brand-400">ALAMAT WORKSHOP</p>
                            <p class="mt-1.5 text-[14.5px] leading-relaxed text-brand-900">
                                Jl. Raya Sunan Gunung Jati No. 05 (No. 347/04), Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-[11px] font-bold tracking-[1.3px] uppercase text-brand-400">PEMILIK USAHA</p>
                            <p class="mt-1.5 text-[14.5px] text-brand-900 font-medium">
                                Bapak Selamet Riyadi &mdash; Gress Collection Kaos &amp; Sablon
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-[11px] font-bold tracking-[1.3px] uppercase text-brand-400">LAYANAN WHATSAPP &amp; TELEPON</p>
                            <div class="mt-2 flex flex-col gap-2 text-sm">
                                <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-surface-tint border border-border-subtle font-semibold text-brand-900 hover:border-primary-500 transition">
                                    <span>WhatsApp Utama: 081214700434</span>
                                    <span class="text-xs text-primary-600">Chat Sekarang &rarr;</span>
                                </a>
                                <a href="https://wa.me/6282127883011" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-surface-tint border border-border-subtle font-semibold text-brand-900 hover:border-primary-500 transition">
                                    <span>WhatsApp Produksi: 082127883011</span>
                                    <span class="text-xs text-primary-600">Chat Sekarang &rarr;</span>
                                </a>
                                <a href="https://wa.me/62898655318" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-surface-tint border border-border-subtle font-semibold text-brand-900 hover:border-primary-500 transition">
                                    <span>WhatsApp Admin: 0898655318</span>
                                    <span class="text-xs text-primary-600">Chat Sekarang &rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="py-4">
                            <p class="text-[11px] font-bold tracking-[1.3px] uppercase text-brand-400">JAM OPERASIONAL</p>
                            <p class="mt-1.5 text-[14.5px] text-brand-900">Senin &ndash; Sabtu, Pukul 08.00 &ndash; 17.00 WIB</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('public.location') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-brand-900 text-white text-[13.5px] font-semibold hover:bg-brand-800 transition"
                        >
                            Lihat Peta Lokasi &rarr;
                        </a>
                    </div>
                </div>

                {{-- Right Column: Consultation Message Form (Figma Node 2:3667) --}}
                <div class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6 sm:p-8 shadow-2xs">
                    <h3 class="font-display font-semibold text-2xl text-brand-900">Kirim Pesan</h3>
                    <p class="mt-1 text-[13.5px] text-brand-400">
                        Isi formulir berikut untuk konsultasi produk siap pakai maupun pesanan custom.
                    </p>

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.contact.send') }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="contact_name" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nama Lengkap</label>
                            <input
                                id="contact_name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                placeholder="Masukkan nama lengkap Anda"
                                class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact_email" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Alamat Email</label>
                                <input
                                    id="contact_email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="nama@email.com"
                                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                                >
                            </div>

                            <div>
                                <label for="contact_topic" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Topik Pesan</label>
                                <input
                                    id="contact_topic"
                                    name="topic"
                                    type="text"
                                    value="{{ old('topic') }}"
                                    required
                                    placeholder="Contoh: Pesanan seragam tim"
                                    class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="contact_message" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Isi Pesan / Rencana Pesanan</label>
                            <textarea
                                id="contact_message"
                                name="message"
                                rows="5"
                                required
                                placeholder="Tuliskan perkiraan jumlah, jenis bahan/sablon, dan jadwal kebutuhan Anda..."
                                class="w-full p-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 focus:outline-none focus:border-primary-600"
                            >{{ old('message') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.32)] hover:bg-primary-700 transition"
                        >
                            Kirim Pesan Konsultasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
