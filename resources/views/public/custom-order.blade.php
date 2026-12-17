@extends('layouts.public')

@section('title', 'Layanan Pesanan Custom')

@section('content')
    {{-- Figma Node 5:8244 — Pesanan Custom Overview --}}
    <section
        class="text-white py-16 lg:py-20"
        style="background-image: linear-gradient(155deg, #171c28 5%, #173b8f 95%);"
    >
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-[86px] grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="h-[2px] w-6 rounded bg-primary-400"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">
                        LAYANAN MANUFAKTUR KREATIF &middot; PESANAN CUSTOM
                    </span>
                </div>

                <h1 class="font-display font-bold text-3xl sm:text-5xl leading-tight">
                    Wujudkan Desainmu Bersama Gress Collection.
                </h1>

                <p class="text-base text-[#d6e0f5] leading-relaxed max-w-2xl">
                    Kirim spesifikasi kaos, jaket, seragam PDH/PDL, maupun jersey komunitas beserta file desain Anda. Tim kami meninjau spesifikasi dan menerbitkan penawaran harga resmi secara transparan sebelum masuk ke lantai produksi.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="#form-pesanan-custom" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.4)] hover:bg-primary-500 transition">
                        Isi Formulir Custom Order &darr;
                    </a>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <a href="{{ route('customer.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Riwayat Custom Order Saya &rarr;
                            </a>
                        @elseif (auth()->user()->isAdmin())
                            <a href="{{ route('admin.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                                Kelola Pengajuan di Panel Admin &rarr;
                            </a>
                        @endif
                    @else
                        <a href="https://wa.me/6281214700434" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-[10px] bg-[#dce8ff] text-primary-800 text-[14px] font-semibold hover:bg-white transition">
                            Konsultasi Cepat WhatsApp
                        </a>
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-5 rounded-2xl bg-brand-900/75 border border-white/15 p-6 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-primary-300">3 Tahap Pemesanan Custom Terukur</p>
                <div class="space-y-3 text-sm">
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">01 &middot; Pengajuan Spesifikasi &amp; Desain</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Pilih jenis pakaian, rincian ukuran (S–XXL), metode sablon/bordir, dan unggah file desain.</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">02 &middot; Review Admin &amp; Quotation Resmi</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Admin memverifikasi kelayakan teknis desain dan mengirimkan estimasi biaya resmi untuk Anda setujui.</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4">
                        <p class="font-bold text-white">03 &middot; Produksi Workshop &amp; Quality Control</p>
                        <p class="text-xs text-[#d6e0f5] mt-1">Pesanan masuk antrean produksi hanya setelah penawaran harga resmi Anda setujui.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Custom Order Form Section (FR-CUST-01 & FR-CUST-02) --}}
    <section id="form-pesanan-custom" class="bg-white py-16 lg:py-20">
        <div class="max-w-[1140px] mx-auto px-4 sm:px-8 space-y-8">
            <div class="max-w-2xl space-y-2">
                <div class="inline-flex items-center gap-2.5">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">PENGAJUAN SPESIFIKASI &amp; DESAIN</span>
                </div>
                <h2 class="font-display font-semibold text-2xl sm:text-3xl text-brand-900">
                    Formulir Pengajuan Pesanan Custom
                </h2>
                <p class="text-sm text-brand-500">
                    Lengkapi spesifikasi produk dan unggah berkas desain Anda (`JPG`, `JPEG`, `PNG`, atau `PDF` maksimal 10 MB per berkas).
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @auth
                @if (auth()->user()->isCustomer())
                    <form
                        method="POST"
                        action="{{ route('customer.custom-orders.store') }}"
                        enctype="multipart/form-data"
                        class="rounded-2xl bg-white border border-border-subtle p-6 sm:p-8 space-y-6 shadow-xs"
                    >
                        @csrf
                        @include('customer.custom-orders._form-fields', [
                            'productTypes' => $productTypes,
                            'printingTypes' => $printingTypes,
                            'standardSizes' => $standardSizes,
                        ])

                        <div class="pt-3 border-t border-border-subtle flex flex-wrap items-center justify-between gap-4">
                            <p class="text-xs text-brand-400">
                                Pesanan tidak langsung diproduksi sebelum Anda menyetujui penawaran harga resmi dari Admin.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                            >
                                Kirim Pengajuan Custom Order &rarr;
                            </button>
                        </div>
                    </form>
                @else
                    <div class="rounded-2xl border border-border-subtle bg-surface-tint p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="font-display font-semibold text-base text-brand-900">Anda sedang masuk sebagai {{ auth()->user()->role?->name === 'admin' ? 'Pemilik & Admin' : 'Staf Produksi' }}</p>
                            <p class="text-xs text-brand-500 mt-0.5">Pengajuan pesanan custom dilakukan melalui akun Pelanggan.</p>
                        </div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition">
                                Buka Daftar Custom Order Admin &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-border-subtle bg-surface-tint p-7 sm:p-9 space-y-5">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-border-subtle">
                        <div class="space-y-1">
                            <h3 class="font-display font-semibold text-lg text-brand-900">Masuk sebagai Pelanggan untuk Mengirim Spesifikasi &amp; Desain</h3>
                            <p class="text-xs text-brand-500">
                                Akun pelanggan memastikan file desain Anda tersimpan aman dan status penawaran harga (Quotation) dapat dipantau maupun disetujui secara transparan.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 shrink-0">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
                                Masuk Akun Pelanggan
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle bg-white text-xs font-semibold text-brand-800 hover:bg-slate-50 transition">
                                Daftar Akun Baru
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div class="rounded-xl bg-white border border-border-subtle p-4">
                            <p class="font-bold text-brand-900">Format Desain Fleksibel</p>
                            <p class="text-brand-500 mt-1">Mendukung unggah mockup &amp; dokumen spesifikasi `JPG`, `JPEG`, `PNG`, dan `PDF` hingga 10 MB per file.</p>
                        </div>
                        <div class="rounded-xl bg-white border border-border-subtle p-4">
                            <p class="font-bold text-brand-900">Rincian Ukuran S–XXL</p>
                            <p class="text-brand-500 mt-1">Atur pembagian ukuran kaos, jaket, atau seragam secara presisi dengan kalkulasi kuantitas otomatis.</p>
                        </div>
                        <div class="rounded-xl bg-white border border-border-subtle p-4">
                            <p class="font-bold text-brand-900">Quotation Tanpa Biaya Awal</p>
                            <p class="text-brand-500 mt-1">Tinjau estimasi biaya resmi dari Admin terlebih dahulu sebelum menyetujui masuk ke antrean produksi.</p>
                        </div>
                    </div>
                </div>
            @endauth

            @if ($orderGuidePage)
                <div class="rounded-2xl border border-border-subtle bg-surface-tint p-7 space-y-2.5">
                    <h3 class="font-display font-semibold text-xl text-brand-900">{{ $orderGuidePage->title }}</h3>
                    <p class="text-sm leading-relaxed text-brand-500">{{ $orderGuidePage->content }}</p>
                </div>
            @endif
        </div>
    </section>
@endsection
