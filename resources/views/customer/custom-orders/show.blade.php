@extends('layouts.customer')

@section('title', 'Detail Custom Order '.$customOrder->order_code)
@section('breadcrumb', $customOrder->order_code)
@section('page_title', 'Pesanan Custom '.$customOrder->order_code)
@section('page_subtitle', 'Diajukan pada '.$customOrder->created_at?->format('d M Y, H:i').' WIB')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Admin Revision Note Alert --}}
    @if ($customOrder->status === \App\Enums\CustomOrderStatus::NEEDS_REVISION && $customOrder->admin_revision_note)
        <div class="rounded-2xl border border-orange-300 bg-orange-50 p-5 space-y-1.5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-orange-800">Permintaan Revisi Spesifikasi / Desain dari Admin</p>
            <p class="text-sm text-orange-950 font-medium">{{ $customOrder->admin_revision_note }}</p>
            <p class="text-xs text-orange-800">Silakan perbarui spesifikasi dan/atau unggah berkas desain revisi melalui formulir di bagian bawah halaman ini.</p>
        </div>
    @endif

    {{-- Rejection Alert --}}
    @if ($customOrder->status === \App\Enums\CustomOrderStatus::REJECTED && $customOrder->admin_revision_note)
        <div class="rounded-2xl border border-rose-300 bg-rose-50 p-5 space-y-1.5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-rose-800">Pengajuan Pesanan Custom Ditolak</p>
            <p class="text-sm text-rose-900 font-medium">{{ $customOrder->admin_revision_note }}</p>
        </div>
    @endif

    {{-- Verification Gate & Lifecycle Timeline --}}
    @php
        $stageIndex = match ($customOrder->status) {
            \App\Enums\CustomOrderStatus::PENDING_REVIEW, \App\Enums\CustomOrderStatus::NEEDS_REVISION => 0,
            \App\Enums\CustomOrderStatus::QUOTED => 1,
            \App\Enums\CustomOrderStatus::APPROVED => 2,
            \App\Enums\CustomOrderStatus::IN_PRODUCTION => 3,
            \App\Enums\CustomOrderStatus::COMPLETED => 4,
            default => -1,
        };
        $stages = [
            '1. Review Spesifikasi Admin',
            '2. Quotation Diterbitkan',
            '3. Persetujuan Pelanggan',
            '4. Produksi Workshop',
            '5. Selesai & Lolos QC',
        ];
    @endphp
    <div class="rounded-2xl bg-white border border-border-subtle p-5">
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
            @foreach ($stages as $idx => $stageLabel)
                <div class="rounded-xl px-3.5 py-2.5 border text-xs font-semibold {{ $stageIndex >= $idx ? 'border-primary-600 bg-primary-50 text-primary-800' : 'border-border-subtle bg-surface-tint text-brand-400' }}">
                    {{ $stageLabel }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Specification, Design Files, & Revision Form --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Specification Card --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display font-semibold text-base text-brand-900">Spesifikasi Teknis Pesanan</h2>
                    <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold">
                        {{ $customOrder->status->label() }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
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
                    <p class="text-xs text-brand-400">Catatan &amp; Rincian Penempatan Desain</p>
                    <p class="text-sm text-brand-800 whitespace-pre-line leading-relaxed">{{ $customOrder->specification }}</p>
                </div>
            </div>

            {{-- Uploaded Design Files Card --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-semibold text-base text-brand-900">Berkas Desain Terunggah ({{ $customOrder->files->count() }})</h2>
                    <span class="text-xs text-brand-400">Akses terproteksi akun Anda</span>
                </div>

                <div class="divide-y divide-border-subtle">
                    @forelse ($customOrder->files as $file)
                        @php
                            $isImage = str_starts_with(strtolower($file->file_type), 'image/')
                                || preg_match('/\.(jpg|jpeg|png)$/i', $file->file_name);
                        @endphp
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($isImage)
                                    <img
                                        src="{{ route('custom-order-files.show', $file) }}"
                                        alt="{{ $file->file_name }}"
                                        class="size-12 rounded-lg object-cover border border-border-subtle shrink-0 bg-slate-100"
                                    >
                                @else
                                    <div class="size-12 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center text-xs font-extrabold shrink-0">
                                        PDF
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-brand-900 truncate">{{ $file->file_name }}</p>
                                    <p class="text-[11px] text-brand-400">
                                        {{ strtoupper($file->file_type) }}
                                        @if ($file->file_size)
                                            &bull; {{ number_format($file->file_size / 1024, 1) }} KB
                                        @endif
                                        &bull; {{ $file->created_at?->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a
                                    href="{{ route('custom-order-files.show', $file) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50"
                                >
                                    Pratinjau
                                </a>
                                <a
                                    href="{{ route('custom-order-files.download', $file) }}"
                                    class="px-3 py-1.5 rounded-lg bg-primary-50 text-primary-700 text-xs font-semibold hover:bg-primary-100"
                                >
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-brand-400 py-3">Belum ada berkas desain yang diunggah.</p>
                    @endforelse
                </div>
            </div>

            {{-- Customer Revision Form (Active when `needs_revision` or `quoted`) --}}
            @can('revise', $customOrder)
                <form
                    method="POST"
                    action="{{ route('customer.custom-orders.revise', $customOrder) }}"
                    enctype="multipart/form-data"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs"
                >
                    @csrf
                    @method('PUT')
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">
                            {{ $customOrder->status === \App\Enums\CustomOrderStatus::NEEDS_REVISION ? 'Kirim Revisi Spesifikasi & Berkas Desain' : 'Ajukan Perubahan Spesifikasi / Negosiasi Ulang' }}
                        </h2>
                        <p class="text-xs text-brand-400 mt-0.5">
                            Mengirim perubahan spesifikasi akan mengembalikan status ke <strong>Menunggu Review Admin</strong> untuk penyesuaian penawaran harga.
                        </p>
                    </div>

                    @include('customer.custom-orders._form-fields', [
                        'productTypes' => $productTypes,
                        'printingTypes' => $printingTypes,
                        'standardSizes' => $standardSizes,
                        'defaultProductType' => $customOrder->product_type,
                        'defaultPrintingType' => $customOrder->printing_type,
                        'defaultColor' => $customOrder->color,
                        'defaultQuantity' => $customOrder->quantity,
                        'defaultBreakdown' => $customOrder->size_breakdown ?? [],
                        'defaultSpecification' => $customOrder->specification,
                        'isRevision' => true,
                    ])

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-[10px] bg-brand-900 text-white text-xs font-semibold hover:bg-brand-800 transition"
                    >
                        Simpan &amp; Kirim Revisi ke Admin
                    </button>
                </form>
            @endcan
        </div>

        {{-- Right Column: Quotation Review & Strict Verification Gate + Production Queue --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Penawaran Harga Resmi (Quotation)</h2>

                @if ($customOrder->latestQuotation)
                    @php
                        $quote = $customOrder->latestQuotation;
                        $isExpired = $quote->status === \App\Enums\QuotationStatus::SENT
                            && $quote->valid_until !== null
                            && $quote->valid_until->copy()->endOfDay()->isPast();
                    @endphp
                    <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Status Penawaran</span>
                            <span class="font-bold text-brand-900">{{ $isExpired ? 'Kedaluwarsa' : $quote->status->label() }}</span>
                        </div>

                        <div>
                            <p class="text-brand-400">Estimasi Total Biaya Produksi</p>
                            <p class="font-display text-2xl font-bold text-primary-600 mt-0.5">
                                Rp {{ number_format((float) $quote->estimated_cost, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Berlaku Sampai</span>
                            <span class="font-semibold {{ $isExpired ? 'text-rose-600' : 'text-brand-800' }}">
                                {{ $quote->valid_until?->format('d M Y') }}
                            </span>
                        </div>

                        @if ($quote->note)
                            <div class="pt-2 border-t border-border-subtle">
                                <p class="text-brand-400">Rincian &amp; Catatan Admin</p>
                                <p class="text-brand-800 mt-0.5 whitespace-pre-line">{{ $quote->note }}</p>
                            </div>
                        @endif

                        @if ($quote->approved_at)
                            <p class="text-emerald-700 font-semibold pt-1">
                                Disetujui pada {{ $quote->approved_at->format('d M Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                    @can('respondQuotation', $customOrder)
                        @if ($quote->status === \App\Enums\QuotationStatus::SENT)
                            @if ($isExpired)
                                <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900 space-y-1">
                                    <p class="font-bold">Masa Berlaku Penawaran Telah Berakhir</p>
                                    <p>Silakan kirim revisi/konfirmasi ulang melalui formulir di sebelah kiri atau hubungi Admin agar diterbitkan Quotation terbaru.</p>
                                </div>
                            @else
                                <div class="pt-3 border-t border-border-subtle space-y-3">
                                    <form method="POST" action="{{ route('customer.custom-orders.quotation.respond', $customOrder) }}">
                                        @csrf
                                        <input type="hidden" name="decision" value="approve">
                                        <button
                                            type="submit"
                                            class="w-full inline-flex items-center justify-center min-h-[46px] px-5 rounded-[10px] bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition"
                                        >
                                            Setujui Penawaran &amp; Masukkan ke Antrean Produksi
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('customer.custom-orders.quotation.respond', $customOrder) }}" class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="decision" value="reject">
                                        <input
                                            type="text"
                                            name="customer_note"
                                            placeholder="Alasan menolak/membatalkan penawaran (opsional)..."
                                            class="w-full h-9 px-3 rounded-lg border border-[#d0d5dd] text-xs text-brand-900"
                                        >
                                        <button
                                            type="submit"
                                            class="w-full inline-flex items-center justify-center min-h-[38px] px-4 rounded-[10px] border border-rose-300 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition"
                                        >
                                            Tolak Penawaran &amp; Batalkan Pengajuan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    @endcan
                @else
                    <p class="text-xs text-brand-400 leading-relaxed">
                        Tim Admin Gress Collection sedang memeriksa kelayakan teknis desain dan ketersediaan bahan sebelum menerbitkan penawaran harga resmi untuk Anda.
                    </p>
                @endif
            </div>

            {{-- Production Queue & Real-Time Quality Control Tracking Card --}}
            @if ($customOrder->productions->isNotEmpty())
                @php
                    $production = $customOrder->productions->first();
                    $latestQc = $production->latestQualityControl;
                @endphp
                <div class="rounded-2xl bg-white border border-emerald-200 p-6 space-y-4 shadow-2xs">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-display font-semibold text-base text-brand-900">Pelacakan Produksi &amp; QC Workshop</h2>
                            <p class="text-[11.5px] text-brand-400">
                                @if ($production->end_date)
                                    Selesai pada {{ $production->end_date->format('d M Y') }}
                                @elseif ($production->due_date)
                                    Estimasi target selesai: {{ $production->due_date->format('d M Y') }}
                                @else
                                    Diproses sesuai antrean workshop Gunungjati
                                @endif
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">
                            {{ $production->status->label() }}
                        </span>
                    </div>

                    @if ($latestQc)
                        <div class="rounded-xl border p-3.5 text-xs space-y-1 {{ $latestQc->result === \App\Enums\QcResult::PASSED ? 'border-emerald-200 bg-emerald-50 text-emerald-950' : 'border-amber-200 bg-amber-50 text-amber-950' }}">
                            <div class="flex items-center justify-between font-bold">
                                <span>Hasil Quality Control: {{ $latestQc->result->label() }}</span>
                                <span class="text-[11px] font-normal opacity-75">{{ $latestQc->checked_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <p>
                                Lolos Pemeriksaan: <strong>{{ $latestQc->passed_qty }} pcs</strong>
                                @if ($latestQc->failed_qty > 0)
                                    &bull; Sedang Diperbaiki Ulang: <strong>{{ $latestQc->failed_qty }} pcs</strong>
                                @endif
                            </p>
                            @if ($latestQc->note)
                                <p class="opacity-85">{{ $latestQc->note }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="space-y-2.5 text-xs">
                        <p class="font-bold uppercase tracking-wider text-brand-400 text-[11px]">Riwayat Tahapan Workshop</p>
                        @foreach ($production->logs as $log)
                            @php
                                $stepEnum = \App\Enums\ProductionStatus::tryFrom($log->step);
                            @endphp
                            <div class="rounded-xl bg-surface-tint border border-border-subtle p-3">
                                <div class="flex items-center justify-between font-bold text-brand-900">
                                    <span>{{ $stepEnum ? $stepEnum->label() : strtoupper($log->step) }}</span>
                                    <span class="text-[11px] font-normal text-brand-400">{{ $log->created_at?->format('d M Y, H:i') }}</span>
                                </div>
                                @if ($log->note)
                                    <p class="text-brand-600 mt-1">{{ $log->note }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <a
                href="{{ route('customer.custom-orders.index') }}"
                class="inline-flex items-center text-xs font-semibold text-brand-500 hover:text-brand-900"
            >
                &larr; Kembali ke Riwayat Pesanan Custom
            </a>
        </div>
    </div>
@endsection
