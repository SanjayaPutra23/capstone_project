@extends('layouts.admin')

@section('title', 'Detail Produksi #'.$production->id.' — '.$brief['order_code'])
@section('breadcrumb', 'Produksi #'.$production->id)
@section('page_title', 'Pemantauan Produksi '.$brief['order_code'])
@section('page_subtitle', 'Tiket Workshop #'.$production->id.' • Pelanggan: '.$brief['customer_name'].' • Status: '.$production->status->label())

@section('page_actions')
    <a href="{{ route('admin.costs.edit', $production) }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] bg-primary-600 text-white text-[13px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition">
        {{ $production->cost ? 'Ubah Biaya Produksi (HPP)' : '+ Input Biaya Produksi' }}
    </a>
    @if ($production->reference instanceof \App\Models\CustomOrder)
        <a href="{{ route('admin.custom-orders.show', $production->reference) }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-primary-700 hover:bg-primary-50 transition">
            Lihat Custom Order &rarr;
        </a>
    @elseif ($production->reference instanceof \App\Models\Order)
        <a href="{{ route('admin.orders.show', $production->reference) }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-primary-700 hover:bg-primary-50 transition">
            Lihat Pesanan Ready Stock &rarr;
        </a>
    @endif
    <a href="{{ route('admin.productions.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        &larr; Daftar Produksi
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
        {{-- Left Column: Specification, Design Files, & Production Logs --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display font-semibold text-base text-brand-900">Ringkasan Spesifikasi &amp; Jadwal</h2>
                    <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-xs font-bold">
                        {{ $production->status->label() }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs pt-2 border-t border-border-subtle">
                    <div>
                        <p class="text-brand-400">Jenis Produk</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $brief['product_title'] }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Metode Pengerjaan</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $brief['printing_type'] }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Kuantitas</p>
                        <p class="font-bold text-sm text-primary-600 mt-0.5">{{ $brief['quantity'] }} pcs</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Prioritas</p>
                        <p class="font-bold text-brand-900 mt-0.5">{{ \App\Services\ProductionService::priorityLabel($production->priority) }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Mulai Produksi</p>
                        <p class="font-semibold text-brand-800 mt-0.5">{{ $production->start_date ? $production->start_date->format('d M Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Selesai / Target</p>
                        <p class="font-semibold text-brand-800 mt-0.5">
                            @if ($production->end_date)
                                Selesai {{ $production->end_date->format('d M Y') }}
                            @elseif ($production->due_date)
                                Target {{ $production->due_date->format('d M Y') }}
                            @else
                                Belum dijadwalkan
                            @endif
                        </p>
                    </div>
                </div>

                @if (! empty($brief['size_breakdown']))
                    <div class="pt-3 border-t border-border-subtle space-y-2">
                        <p class="text-xs text-brand-400">Rincian Ukuran</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($brief['size_breakdown'] as $sizeKey => $sizeQty)
                                <span class="px-3 py-1 rounded-lg bg-surface-tint border border-border-subtle text-xs font-bold text-brand-800">
                                    {{ $sizeKey }}: {{ $sizeQty }} pcs
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-3 border-t border-border-subtle space-y-1">
                    <p class="text-xs text-brand-400">Spesifikasi Teknis</p>
                    <p class="text-sm text-brand-800 whitespace-pre-line">{{ $brief['specification'] }}</p>
                </div>
            </div>

            @if ($brief['files']->isNotEmpty())
                <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                    <h2 class="font-display font-semibold text-base text-brand-900">Berkas Desain ({{ $brief['files']->count() }})</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($brief['files'] as $file)
                            <div class="rounded-xl border border-border-subtle bg-surface-tint p-3.5 flex items-center justify-between gap-3">
                                <span class="text-xs font-bold text-brand-900 truncate">{{ $file->file_name }}</span>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('custom-order-files.show', $file) }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-semibold text-brand-700">Lihat</a>
                                    <a href="{{ route('custom-order-files.download', $file) }}" class="px-2.5 py-1 rounded bg-primary-600 text-white text-xs font-semibold">Unduh</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Production Logs Timeline --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Log Aktivitas Tahapan Produksi ({{ $production->logs->count() }})</h2>
                <div class="space-y-3 text-xs">
                    @forelse ($production->logs as $log)
                        @php
                            $stepEnum = \App\Enums\ProductionStatus::tryFrom($log->step);
                        @endphp
                        <div class="rounded-xl bg-surface-tint border border-border-subtle p-3.5 space-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-brand-900">{{ $stepEnum ? $stepEnum->label() : strtoupper($log->step) }}</span>
                                <span class="text-brand-400">
                                    {{ $log->created_at?->format('d M Y, H:i') }}
                                    @if ($log->updater)
                                        &bull; oleh <strong>{{ $log->updater->name }}</strong>
                                    @endif
                                </span>
                            </div>
                            @if ($log->note)
                                <p class="text-brand-700">{{ $log->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-brand-400">Belum ada log aktivitas produksi.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Schedule & Stage Update + Quality Control --}}
        <div class="lg:col-span-5 space-y-6">
            @if ($production->status !== \App\Enums\ProductionStatus::COMPLETED)
                {{-- Schedule, Priority & Stage Form --}}
                <form
                    method="POST"
                    action="{{ route('admin.productions.stage.update', $production) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    @method('PATCH')
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Atur Jadwal, Prioritas &amp; Tahapan</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Tetapkan tenggat penyelesaian dan prioritas pengerjaan bagi tim workshop.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-brand-600 mb-1">Prioritas</label>
                            <select name="priority" class="w-full h-[42px] px-3 rounded-[10px] border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-900">
                                @foreach ($priorityOptions as $pKey => $pLabel)
                                    <option value="{{ $pKey }}" {{ old('priority', $production->priority) === $pKey ? 'selected' : '' }}>
                                        {{ $pLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-600 mb-1">Target Tanggal Selesai</label>
                            <input
                                type="date"
                                name="due_date"
                                value="{{ old('due_date', $production->due_date?->toDateString()) }}"
                                class="w-full h-[42px] px-3 rounded-[10px] border border-[#d0d5dd] text-xs font-semibold text-brand-900"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-600 mb-1">Tahapan Produksi</label>
                        <select name="status" required class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-900">
                            @foreach ($operationalStages as $stageOption)
                                <option value="{{ $stageOption->value }}" {{ old('status', $production->status->value) === $stageOption->value ? 'selected' : '' }}>
                                    {{ $stageOption->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-600 mb-1">Catatan Arahan / Progres</label>
                        <textarea
                            name="note"
                            rows="2"
                            placeholder="Catatan untuk staf produksi atau pembaruan progres..."
                            class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                        >{{ old('note') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-bold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                    >
                        Simpan Jadwal &amp; Tahapan
                    </button>
                </form>

                {{-- Admin Quality Control Override / Recording --}}
                <form
                    method="POST"
                    action="{{ route('admin.productions.qc.store', $production) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Catat Pemeriksaan Kualitas (QC)</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Verifikasi kualitas hasil akhir sebelum pesanan diserahkan ke pelanggan.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-emerald-800 mb-1">Jumlah Lolos (pcs)</label>
                            <input type="number" name="passed_qty" min="0" value="{{ old('passed_qty', $brief['quantity']) }}" required class="w-full h-10 px-3 rounded-[10px] border border-[#d0d5dd] text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-rose-800 mb-1">Jumlah Cacat / Revisi</label>
                            <input type="number" name="failed_qty" min="0" value="{{ old('failed_qty', 0) }}" required class="w-full h-10 px-3 rounded-[10px] border border-[#d0d5dd] text-xs font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-600 mb-1">Keputusan Hasil QC</label>
                        <select name="result" required class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-900">
                            <option value="{{ \App\Enums\QcResult::PASSED->value }}">Lolos QC — Selesaikan Produksi</option>
                            <option value="{{ \App\Enums\QcResult::FAILED->value }}">Tidak Lolos QC — Revisi Produksi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-600 mb-1">Catatan QC</label>
                        <textarea name="note" rows="2" placeholder="Catatan hasil pemeriksaan akhir..." class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900">{{ old('note') }}</textarea>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center min-h-[42px] px-5 rounded-[10px] bg-brand-900 text-white text-xs font-bold hover:bg-brand-800 transition">
                        Simpan Hasil QC
                    </button>
                </form>
            @endif

            {{-- Production Cost Breakdown Card (Phase 6) --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display font-semibold text-base text-brand-900">Biaya Produksi (HPP)</h2>
                    <a href="{{ route('admin.costs.edit', $production) }}" class="text-xs font-semibold text-primary-600 hover:underline">
                        {{ $production->cost ? 'Perbarui Rincian &rarr;' : '+ Catat Biaya &rarr;' }}
                    </a>
                </div>

                @if ($production->cost)
                    <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Biaya Bahan Baku</span>
                            <span class="font-semibold text-brand-900">Rp {{ number_format((float) $production->cost->material_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Biaya Tenaga Kerja</span>
                            <span class="font-semibold text-brand-900">Rp {{ number_format((float) $production->cost->labor_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-brand-500">Biaya Lainnya</span>
                            <span class="font-semibold text-brand-900">Rp {{ number_format((float) $production->cost->other_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-2 border-t border-border-subtle flex items-center justify-between">
                            <span class="font-bold text-brand-800">Total HPP</span>
                            <span class="font-display text-base font-bold text-primary-600">Rp {{ number_format((float) $production->cost->total_cost, 0, ',', '.') }}</span>
                        </div>
                        @if ($production->cost->note)
                            <p class="pt-1 text-brand-500">{{ $production->cost->note }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-xs text-brand-400">Rincian biaya produksi untuk tiket ini belum dicatat.</p>
                @endif
            </div>

            {{-- QC History Card --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Riwayat Pemeriksaan QC ({{ $production->qualityControls->count() }})</h2>
                <div class="divide-y divide-border-subtle text-xs">
                    @forelse ($production->qualityControls as $qc)
                        <div class="py-3 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold {{ $qc->result === \App\Enums\QcResult::PASSED ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $qc->result->label() }}
                                </span>
                                <span class="text-brand-400">{{ $qc->checked_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-brand-700">
                                Lolos: <strong>{{ $qc->passed_qty }} pcs</strong> &bull; Cacat: <strong>{{ $qc->failed_qty }} pcs</strong>
                                @if ($qc->checker)
                                    &bull; oleh {{ $qc->checker->name }}
                                @endif
                            </p>
                            @if ($qc->note)
                                <p class="text-brand-500">{{ $qc->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-brand-400 py-2">Belum ada pemeriksaan QC tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
