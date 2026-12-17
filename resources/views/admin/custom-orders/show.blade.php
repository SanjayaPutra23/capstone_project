@extends('layouts.admin')

@section('title', 'Review Custom Order '.$customOrder->order_code)
@section('breadcrumb', $customOrder->order_code)
@section('page_title', 'Review & Quotation '.$customOrder->order_code)
@section('page_subtitle', 'Pelanggan: '.($customOrder->user?->name ?? '-').' • Diajukan pada '.$customOrder->created_at?->format('d M Y, H:i').' WIB')

@section('page_actions')
    <a href="{{ route('admin.custom-orders.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        &larr; Kembali ke Daftar Custom Order
    </a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Specification, Design Files, Material Availability, Production Queue --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Customer & Specification Card --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Spesifikasi Pesanan Pelanggan</h2>
                        <p class="text-xs text-brand-400">
                            {{ $customOrder->user?->name }} ({{ $customOrder->user?->email }}{{ $customOrder->user?->phone ? ' • '.$customOrder->user->phone : '' }})
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold">
                        {{ $customOrder->status->label() }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-2 border-t border-border-subtle">
                    <div>
                        <p class="text-brand-400">Jenis Produk</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $customOrder->product_type }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Metode Sablon / Bordir / Cetak</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $customOrder->printing_type ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Warna Bahan</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $customOrder->color ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Total Kuantitas</p>
                        <p class="font-bold text-sm text-primary-600 mt-0.5">{{ $customOrder->quantity }} pcs</p>
                    </div>
                </div>

                @if (! empty($customOrder->size_breakdown))
                    <div class="pt-3 border-t border-border-subtle space-y-2">
                        <p class="text-xs text-brand-400">Rincian Pembagian Ukuran</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($customOrder->size_breakdown as $sizeKey => $sizeQty)
                                <span class="px-3 py-1 rounded-lg bg-surface-tint border border-border-subtle text-xs font-bold text-brand-800">
                                    {{ $sizeKey }}: {{ $sizeQty }} pcs
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-3 border-t border-border-subtle space-y-1">
                    <p class="text-xs text-brand-400">Rincian Spesifikasi &amp; Penempatan Desain</p>
                    <p class="text-sm text-brand-800 whitespace-pre-line leading-relaxed">{{ $customOrder->specification }}</p>
                </div>

                @if ($customOrder->admin_revision_note)
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-950 space-y-1">
                        <p class="font-bold uppercase tracking-wider text-amber-800">Catatan Revisi / Penolakan Admin Terakhir</p>
                        <p>{{ $customOrder->admin_revision_note }}</p>
                    </div>
                @endif
            </div>

            {{-- Design Files Preview & Download Card --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-semibold text-base text-brand-900">Berkas Desain Pelanggan ({{ $customOrder->files->count() }})</h2>
                    <span class="text-xs text-brand-400">Periksa resolusi &amp; kelayakan cetak</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($customOrder->files as $file)
                        @php
                            $isImage = str_starts_with(strtolower($file->file_type), 'image/')
                                || preg_match('/\.(jpg|jpeg|png)$/i', $file->file_name);
                        @endphp
                        <div class="rounded-xl border border-border-subtle bg-surface-tint p-4 flex flex-col justify-between gap-3">
                            @if ($isImage)
                                <a href="{{ route('custom-order-files.show', $file) }}" target="_blank" rel="noopener noreferrer" class="block h-40 rounded-lg overflow-hidden bg-white border border-border-subtle">
                                    <img
                                        src="{{ route('custom-order-files.show', $file) }}"
                                        alt="{{ $file->file_name }}"
                                        class="size-full object-contain"
                                    >
                                </a>
                            @else
                                <div class="h-40 rounded-lg bg-white border border-border-subtle flex flex-col items-center justify-center text-rose-700 p-4 text-center">
                                    <span class="font-display text-2xl font-extrabold">PDF</span>
                                    <span class="text-[11px] text-brand-500 mt-1">Dokumen Desain / Vektor</span>
                                </div>
                            @endif

                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs font-bold text-brand-900 truncate" title="{{ $file->file_name }}">{{ $file->file_name }}</p>
                                    <p class="text-[11px] text-brand-400">
                                        @if ($file->file_size)
                                            {{ number_format($file->file_size / 1024, 1) }} KB &bull;
                                        @endif
                                        {{ $file->created_at?->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a
                                        href="{{ route('custom-order-files.show', $file) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex-1 text-center py-1.5 rounded-lg bg-white border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50"
                                    >
                                        Pratinjau
                                    </a>
                                    <a
                                        href="{{ route('custom-order-files.download', $file) }}"
                                        class="flex-1 text-center py-1.5 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700"
                                    >
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-full text-xs text-brand-400">Tidak ada berkas desain pada pesanan ini.</p>
                    @endforelse
                </div>
            </div>

            {{-- Raw Material Stock Reference (`kaos_polos` & `bahan_sablon`) --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Referensi Stok Bahan Baku Workshop</h2>
                        <p class="text-xs text-brand-400">Ringkasan ketersediaan kaos polos &amp; bahan sablon sebelum menerbitkan Quotation.</p>
                    </div>
                    <a href="{{ route('admin.inventories.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Buka Gudang &rarr;</a>
                </div>

                <div class="max-h-56 overflow-y-auto divide-y divide-border-subtle text-xs">
                    @forelse ($materialInventories as $mat)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-brand-900 truncate">{{ $mat->name }}</p>
                                <p class="text-[11px] text-brand-400">{{ $mat->category->label() }} &bull; Harga dasar: Rp {{ number_format((float) $mat->price, 0, ',', '.') }}/{{ $mat->unit }}</p>
                            </div>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full font-bold {{ $mat->isLowStock() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $mat->stock }} {{ $mat->unit }}
                            </span>
                        </div>
                    @empty
                        <p class="text-brand-400 py-2">Belum ada stok bahan baku terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Quotation Issuance, Revision Request, Rejection, & History --}}
        <div class="lg:col-span-5 space-y-6">
            @if (in_array($customOrder->status, [
                \App\Enums\CustomOrderStatus::PENDING_REVIEW,
                \App\Enums\CustomOrderStatus::NEEDS_REVISION,
                \App\Enums\CustomOrderStatus::QUOTED,
            ], true))
                {{-- 1. Send / Update Quotation Form --}}
                <form
                    method="POST"
                    action="{{ route('admin.custom-orders.quotation.send', $customOrder) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Terbitkan Penawaran Harga (Quotation)</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Pesanan hanya masuk antrean produksi setelah penawaran ini disetujui oleh Pelanggan.</p>
                    </div>

                    <div>
                        <label for="estimated_cost" class="block text-xs font-semibold text-brand-600 mb-1">Estimasi Total Biaya (Rp) <span class="text-rose-600">*</span></label>
                        <input
                            id="estimated_cost"
                            type="number"
                            name="estimated_cost"
                            min="1000"
                            step="500"
                            value="{{ old('estimated_cost', $customOrder->latestQuotation?->estimated_cost) }}"
                            required
                            placeholder="Contoh: 2450000"
                            class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900"
                        >
                    </div>

                    <div>
                        <label for="valid_until" class="block text-xs font-semibold text-brand-600 mb-1">Berlaku Sampai Tanggal <span class="text-rose-600">*</span></label>
                        <input
                            id="valid_until"
                            type="date"
                            name="valid_until"
                            value="{{ old('valid_until', now()->addDays(7)->toDateString()) }}"
                            required
                            class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-xs font-semibold text-brand-900"
                        >
                    </div>

                    <div>
                        <label for="quote_note" class="block text-xs font-semibold text-brand-600 mb-1">Rincian Estimasi &amp; Estimasi Waktu Pengerjaan</label>
                        <textarea
                            id="quote_note"
                            name="note"
                            rows="3"
                            placeholder="Contoh: Termasuk Cotton Combed 24s, sablon plastisol 4 warna depan-belakang, estimasi selesai 7 hari kerja..."
                            class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                        >{{ old('note', $customOrder->latestQuotation?->note) }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-bold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                    >
                        Kirim Quotation Resmi ke Pelanggan
                    </button>
                </form>

                {{-- 2. Request Revision Form --}}
                <form
                    method="POST"
                    action="{{ route('admin.custom-orders.request-revision', $customOrder) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-3 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Minta Revisi Spesifikasi / Desain</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Gunakan bila resolusi gambar kurang tajam atau rincian ukuran belum lengkap.</p>
                    </div>

                    <textarea
                        name="admin_revision_note"
                        rows="2"
                        required
                        placeholder="Tuliskan poin revisi yang perlu diperbaiki pelanggan..."
                        class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                    >{{ old('admin_revision_note') }}</textarea>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[40px] px-4 rounded-[10px] bg-orange-600 text-white text-xs font-bold hover:bg-orange-700 transition"
                    >
                        Minta Revisi Pelanggan
                    </button>
                </form>
            @endif

            {{-- 3. Reject Custom Order Form (Available before entering production) --}}
            @if (! in_array($customOrder->status, [
                \App\Enums\CustomOrderStatus::IN_PRODUCTION,
                \App\Enums\CustomOrderStatus::COMPLETED,
                \App\Enums\CustomOrderStatus::REJECTED,
                \App\Enums\CustomOrderStatus::CANCELLED,
            ], true))
                <form
                    method="POST"
                    action="{{ route('admin.custom-orders.reject', $customOrder) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-3 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-sm text-rose-700">Tolak Pengajuan Custom Order</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Tolak apabila spesifikasi tidak dapat dikerjakan di workshop.</p>
                    </div>

                    <textarea
                        name="rejection_reason"
                        rows="2"
                        required
                        placeholder="Alasan penolakan..."
                        class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                    >{{ old('rejection_reason') }}</textarea>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[38px] px-4 rounded-[10px] border border-rose-300 bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 transition"
                    >
                        Tolak Pesanan Custom
                    </button>
                </form>
            @endif

            {{-- Quotation History & Production Queue Summary --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Riwayat Quotation ({{ $customOrder->quotations->count() }})</h2>

                <div class="divide-y divide-border-subtle text-xs">
                    @forelse ($customOrder->quotations as $quote)
                        <div class="py-3 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-brand-900">Rp {{ number_format((float) $quote->estimated_cost, 0, ',', '.') }}</span>
                                <span class="font-semibold text-primary-600">{{ $quote->status->label() }}</span>
                            </div>
                            <p class="text-brand-400">
                                Berlaku s.d. {{ $quote->valid_until?->format('d M Y') }}
                                @if ($quote->approved_at)
                                    &bull; Disetujui {{ $quote->approved_at->format('d M Y, H:i') }}
                                @endif
                            </p>
                            @if ($quote->note)
                                <p class="text-brand-700 whitespace-pre-line">{{ $quote->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-brand-400 py-2">Belum ada riwayat penawaran harga.</p>
                    @endforelse
                </div>

                @if ($customOrder->productions->isNotEmpty())
                    @php
                        $prod = $customOrder->productions->first();
                    @endphp
                    <div class="pt-3 border-t border-border-subtle space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-emerald-700">Terdaftar di Antrean Produksi (#{{ $prod->id }})</p>
                            <a href="{{ route('admin.productions.show', $prod) }}" class="font-semibold text-primary-600 hover:underline">
                                Kelola Produksi &rarr;
                            </a>
                        </div>
                        <p class="text-brand-600">Status Produksi Saat Ini: <strong>{{ $prod->status->label() }}</strong></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
