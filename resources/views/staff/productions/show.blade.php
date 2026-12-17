@extends('layouts.staff')

@section('title', 'Lembar Kerja Produksi '.$brief['order_code'])
@section('page_title', 'Lembar Kerja Produksi: '.$brief['order_code'])
@section('page_subtitle', 'Tiket Workshop #'.$production->id.' • '.$brief['type_label'].' • Prioritas: '.\App\Services\ProductionService::priorityLabel($production->priority))

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Revision Warning Banner when QC Failed --}}
    @if ($production->status === \App\Enums\ProductionStatus::REVISION)
        <div class="rounded-2xl border-2 border-rose-400 bg-rose-50 p-5 space-y-1.5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-rose-800">PERHATIAN WORKSHOP — PEKERJAAN DALAM REVISI QC</p>
            <p class="text-sm font-semibold text-rose-950">
                Pemeriksaan terakhir menemukan unit cacat/belum sesuai standar ({{ $production->latestQualityControl?->failed_qty ?? 0 }} pcs gagal).
            </p>
            @if ($production->latestQualityControl?->note)
                <p class="text-xs text-rose-800">
                    Catatan Pemeriksa QC: <strong>{{ \App\Services\ProductionService::sanitizeTextForStaff($production->latestQualityControl->note) }}</strong>
                </p>
            @endif
            <p class="text-xs text-rose-700">Lakukan perbaikan di tahapan terkait (Cutting / Sablon / Jahit), kembalikan ke tahap QC, lalu catat hasil pemeriksaan QC ulang.</p>
        </div>
    @endif

    {{-- High-Contrast Workshop Stage Stepper --}}
    @php
        $pipeline = [
            \App\Enums\ProductionStatus::QUEUED->value => '1. Antrean',
            \App\Enums\ProductionStatus::CUTTING->value => '2. Cutting',
            \App\Enums\ProductionStatus::PRINTING_EMBROIDERY->value => '3. Sablon / Bordir',
            \App\Enums\ProductionStatus::SEWING_FINISHING->value => '4. Jahit & Finishing',
            \App\Enums\ProductionStatus::QC->value => '5. Pemeriksaan QC',
            \App\Enums\ProductionStatus::COMPLETED->value => '6. Selesai',
        ];
        $pipelineKeys = array_keys($pipeline);
        $activeStepIdx = array_search($production->status->value, $pipelineKeys, true);
    @endphp
    <div class="rounded-2xl bg-white border border-border-subtle p-5">
        <div class="grid grid-cols-2 sm:grid-cols-6 gap-2.5">
            @foreach ($pipeline as $stepKey => $stepLabel)
                @php
                    $idx = array_search($stepKey, $pipelineKeys, true);
                    $isDoneOrCurrent = $activeStepIdx !== false && $idx <= $activeStepIdx;
                @endphp
                <div class="rounded-xl px-3 py-2.5 border text-xs font-bold {{ $isDoneOrCurrent ? 'border-primary-600 bg-primary-600 text-white' : 'border-border-subtle bg-surface-tint text-brand-500' }}">
                    {{ $stepLabel }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Garment Specs, Size Breakdown, Design Files, & Production Logs --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Technical Garment & Printing Specification (Strictly Non-Financial) --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display font-semibold text-lg text-brand-900">Spesifikasi Teknis Pengerjaan</h2>
                        <p class="text-xs text-brand-400">Pelanggan: {{ $brief['customer_name'] }}</p>
                    </div>
                    <span class="px-3.5 py-1.5 rounded-full bg-brand-900 text-white text-xs font-bold">
                        {{ $production->status->label() }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs pt-3 border-t border-border-subtle">
                    <div>
                        <p class="text-brand-400">Jenis Pakaian / Produk</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $brief['product_title'] }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Metode Sablon / Bordir</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $brief['printing_type'] }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Warna Bahan</p>
                        <p class="font-bold text-sm text-brand-900 mt-0.5">{{ $brief['color'] }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Total Target Produksi</p>
                        <p class="font-display font-extrabold text-base text-primary-600 mt-0.5">{{ $brief['quantity'] }} pcs</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Tanggal Mulai</p>
                        <p class="font-semibold text-brand-800 mt-0.5">{{ $production->start_date ? $production->start_date->format('d M Y') : 'Belum dimulai' }}</p>
                    </div>
                    <div>
                        <p class="text-brand-400">Target Selesai</p>
                        <p class="font-semibold text-brand-800 mt-0.5">{{ $production->due_date ? $production->due_date->format('d M Y') : 'Sesuai antrean' }}</p>
                    </div>
                </div>

                @if (! empty($brief['size_breakdown']))
                    <div class="pt-4 border-t border-border-subtle space-y-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-500">Rincian Kuantitas per Ukuran</p>
                        <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                            @foreach ($brief['size_breakdown'] as $sizeKey => $sizeQty)
                                <div class="rounded-xl bg-surface-tint border border-border-subtle p-3 text-center">
                                    <p class="text-[11px] font-bold text-brand-400 uppercase">Ukuran {{ $sizeKey }}</p>
                                    <p class="font-display text-xl font-extrabold text-brand-900 mt-0.5">{{ $sizeQty }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($brief['items']))
                    <div class="pt-4 border-t border-border-subtle space-y-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-500">Daftar Varian Produk</p>
                        <ul class="divide-y divide-border-subtle text-xs">
                            @foreach ($brief['items'] as $item)
                                <li class="py-2 flex items-center justify-between">
                                    <span class="font-semibold text-brand-900">{{ $item['name'] }} ({{ $item['size'] }} / {{ $item['color'] }})</span>
                                    <span class="font-bold text-primary-700">{{ $item['quantity'] }} pcs</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="pt-4 border-t border-border-subtle space-y-1.5">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-500">Instruksi &amp; Catatan Spesifikasi</p>
                    <p class="text-sm text-brand-800 whitespace-pre-line leading-relaxed bg-surface-tint rounded-xl p-4 border border-border-subtle">{{ $brief['specification'] }}</p>
                </div>
            </div>

            {{-- Design Files Card (Protected via CustomOrderPolicy::viewFile) --}}
            @if ($brief['files']->isNotEmpty())
                <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                    <h2 class="font-display font-semibold text-base text-brand-900">Berkas Desain &amp; Pola Cetak ({{ $brief['files']->count() }})</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($brief['files'] as $file)
                            @php
                                $isImage = str_starts_with(strtolower($file->file_type), 'image/')
                                    || preg_match('/\.(jpg|jpeg|png)$/i', $file->file_name);
                            @endphp
                            <div class="rounded-xl border border-border-subtle bg-surface-tint p-4 space-y-3">
                                @if ($isImage)
                                    <a href="{{ route('custom-order-files.show', $file) }}" target="_blank" rel="noopener noreferrer" class="block h-36 rounded-lg overflow-hidden bg-white border border-border-subtle">
                                        <img src="{{ route('custom-order-files.show', $file) }}" alt="{{ $file->file_name }}" class="size-full object-contain">
                                    </a>
                                @else
                                    <div class="h-36 rounded-lg bg-white border border-border-subtle flex flex-col items-center justify-center text-rose-700">
                                        <span class="font-display text-2xl font-extrabold">PDF</span>
                                        <span class="text-[11px] text-brand-500 mt-1">Master Desain / Pola</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-xs font-bold text-brand-900 truncate">{{ $file->file_name }}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <a href="{{ route('custom-order-files.show', $file) }}" target="_blank" rel="noopener noreferrer" class="flex-1 text-center py-1.5 rounded-lg bg-white border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50">
                                            Pratinjau
                                        </a>
                                        <a href="{{ route('custom-order-files.download', $file) }}" class="flex-1 text-center py-1.5 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-700">
                                            Unduh
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Production Stage Audit Logs --}}
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Riwayat Log Tahapan Produksi ({{ $production->logs->count() }})</h2>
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
                                        &bull; {{ $log->updater->name }}
                                    @endif
                                </span>
                            </div>
                            @if ($log->note)
                                <p class="text-brand-700">{{ \App\Services\ProductionService::sanitizeTextForStaff($log->note) }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-brand-400">Belum ada catatan log produksi.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Stage Progression Form & Quality Control Form --}}
        <div class="lg:col-span-5 space-y-6">
            @if ($production->status !== \App\Enums\ProductionStatus::COMPLETED)
                {{-- 1. Update Production Stage Form --}}
                <form
                    method="POST"
                    action="{{ route('staff.productions.stage.update', $production) }}"
                    class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    @method('PATCH')
                    <div>
                        <h2 class="font-display font-semibold text-base text-brand-900">Perbarui Tahapan Lini Produksi</h2>
                        <p class="text-xs text-brand-400 mt-0.5">Catat perpindahan proses dari Cutting, Sablon/Bordir, Penjahitan, hingga siap QC.</p>
                    </div>

                    <div>
                        <label for="stage_status" class="block text-xs font-semibold text-brand-700 mb-1">Pilih Tahapan Pengerjaan</label>
                        <select
                            id="stage_status"
                            name="status"
                            required
                            class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm font-semibold text-brand-900"
                        >
                            @foreach ($operationalStages as $stageOption)
                                <option value="{{ $stageOption->value }}" {{ old('status', $production->status->value) === $stageOption->value ? 'selected' : '' }}>
                                    {{ $stageOption->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="stage_note" class="block text-xs font-semibold text-brand-700 mb-1">Catatan Pengerjaan Operator</label>
                        <textarea
                            id="stage_note"
                            name="note"
                            rows="3"
                            placeholder="Contoh: Pemotongan pola 30 pcs selesai sesuai rincian ukuran M–XL, lanjut ke meja sablon..."
                            class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                        >{{ old('note') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[45px] px-5 rounded-[10px] bg-primary-600 text-white text-xs font-bold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                    >
                        Simpan Progres Tahapan
                    </button>
                </form>

                {{-- 2. Quality Control Inspection Form --}}
                <form
                    method="POST"
                    action="{{ route('staff.productions.qc.store', $production) }}"
                    class="rounded-2xl bg-white border-2 border-indigo-200 p-6 space-y-4 shadow-2xs"
                >
                    @csrf
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10.5px] font-extrabold uppercase tracking-wider">QUALITY CONTROL WORKSHOP</span>
                        <h2 class="mt-1.5 font-display font-semibold text-base text-brand-900">Formulir Pemeriksaan Kualitas (QC)</h2>
                        <p class="text-xs text-brand-400 mt-0.5">
                            Target pesanan: <strong>{{ $brief['quantity'] }} pcs</strong>. Pilih <strong>Tidak Lolos QC</strong> bila terdapat cacat sablon/jahitan yang memerlukan revisi.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="passed_qty" class="block text-xs font-semibold text-emerald-800 mb-1">Jumlah Lolos (pcs)</label>
                            <input
                                id="passed_qty"
                                type="number"
                                name="passed_qty"
                                min="0"
                                value="{{ old('passed_qty', $brief['quantity']) }}"
                                required
                                class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900"
                            >
                        </div>
                        <div>
                            <label for="failed_qty" class="block text-xs font-semibold text-rose-800 mb-1">Jumlah Cacat / Revisi</label>
                            <input
                                id="failed_qty"
                                type="number"
                                name="failed_qty"
                                min="0"
                                value="{{ old('failed_qty', 0) }}"
                                required
                                class="w-full h-[42px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="qc_result" class="block text-xs font-semibold text-brand-700 mb-1">Keputusan Hasil QC</label>
                        <select
                            id="qc_result"
                            name="result"
                            required
                            class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm font-semibold text-brand-900"
                        >
                            <option value="{{ \App\Enums\QcResult::PASSED->value }}" {{ old('result') === \App\Enums\QcResult::PASSED->value ? 'selected' : '' }}>
                                Lolos QC — Selesaikan Produksi
                            </option>
                            <option value="{{ \App\Enums\QcResult::FAILED->value }}" {{ old('result') === \App\Enums\QcResult::FAILED->value ? 'selected' : '' }}>
                                Tidak Lolos QC — Kembalikan ke Revisi Produksi
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="qc_note" class="block text-xs font-semibold text-brand-700 mb-1">Catatan Pemeriksaan QC</label>
                        <textarea
                            id="qc_note"
                            name="note"
                            rows="3"
                            placeholder="Catat hasil pengecekan kerapatan sablon/bordir, kerapian benang jahit, atau detail bagian yang perlu diperbaiki..."
                            class="w-full p-3 rounded-[10px] border border-[#d0d5dd] text-xs text-brand-900"
                        >{{ old('note') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[45px] px-5 rounded-[10px] bg-brand-900 text-white text-xs font-bold hover:bg-brand-800 transition"
                    >
                        Simpan Hasil Pemeriksaan QC
                    </button>
                </form>
            @else
                <div class="rounded-2xl border border-emerald-300 bg-emerald-50 p-6 space-y-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">PRODUKSI SELESAI &amp; LOLOS QC</p>
                    <p class="text-sm font-semibold text-emerald-950">
                        Pekerjaan produksi ini telah selesai pada {{ $production->end_date?->format('d M Y') ?? now()->format('d M Y') }}.
                    </p>
                    <p class="text-xs text-emerald-800">Status pesanan pelanggan telah disinkronkan secara otomatis.</p>
                </div>
            @endif

            {{-- Past QC Checks History --}}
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
                                Lolos: <strong>{{ $qc->passed_qty }} pcs</strong> &bull; Cacat/Revisi: <strong>{{ $qc->failed_qty }} pcs</strong>
                                @if ($qc->checker)
                                    &bull; Pemeriksa: {{ $qc->checker->name }}
                                @endif
                            </p>
                            @if ($qc->note)
                                <p class="text-brand-500">{{ \App\Services\ProductionService::sanitizeTextForStaff($qc->note) }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-brand-400 py-2">Belum ada riwayat pemeriksaan QC untuk pekerjaan ini.</p>
                    @endforelse
                </div>
            </div>

            <a
                href="{{ route('staff.productions.index') }}"
                class="inline-flex items-center text-xs font-semibold text-brand-500 hover:text-brand-900"
            >
                &larr; Kembali ke Daftar Antrean Produksi
            </a>
        </div>
    </div>
@endsection
