@extends('layouts.admin')

@section('title', 'Input Biaya Produksi #'.$production->id)
@section('breadcrumb', 'Biaya Produksi #'.$production->id)
@section('page_title', ($cost->exists ? 'Perbarui' : 'Catat').' Biaya Produksi: '.$brief['order_code'])
@section('page_subtitle', 'Tiket Workshop #'.$production->id.' • '.$brief['product_title'].' ('.$brief['quantity'].' pcs) • Status: '.$production->status->label())

@section('page_actions')
    <a href="{{ route('admin.productions.show', $production) }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-primary-700 hover:bg-primary-50 transition">
        Lihat Tiket Produksi &rarr;
    </a>
    <a href="{{ route('admin.costs.index') }}" class="inline-flex items-center justify-center min-h-[42px] px-4 rounded-[10px] border border-border-subtle bg-white text-[13px] font-semibold text-brand-700 hover:bg-slate-50 transition">
        &larr; Daftar Biaya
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" data-cost-calculator data-reference-revenue="{{ $referenceRevenue }}">
        {{-- Cost Form --}}
        <form
            method="POST"
            action="{{ route('admin.costs.update', $production) }}"
            class="lg:col-span-7 rounded-2xl bg-white border border-border-subtle p-6 space-y-5 shadow-2xs"
        >
            @csrf
            @method('PUT')

            <div>
                <h2 class="font-display font-semibold text-lg text-brand-900">Komponen Biaya Produksi (HPP)</h2>
                <p class="text-xs text-brand-400 mt-0.5">Total biaya produksi dihitung secara otomatis di sisi server dari penjumlahan ketiga komponen di bawah.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="material_cost" class="block text-xs font-semibold text-brand-700 mb-1">
                        1. Biaya Bahan Baku (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="material_cost"
                        type="number"
                        name="material_cost"
                        min="0"
                        step="0.01"
                        data-cost-input
                        value="{{ old('material_cost', $cost->material_cost ?? 0) }}"
                        required
                        class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                    <p class="text-[11px] text-brand-400 mt-1">Kain/kaos polos, tinta sablon plastisol/rubber/DTF, benang bordir, dan kemasan.</p>
                </div>

                <div>
                    <label for="labor_cost" class="block text-xs font-semibold text-brand-700 mb-1">
                        2. Biaya Tenaga Kerja / Upah Produksi (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="labor_cost"
                        type="number"
                        name="labor_cost"
                        min="0"
                        step="0.01"
                        data-cost-input
                        value="{{ old('labor_cost', $cost->labor_cost ?? 0) }}"
                        required
                        class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                    <p class="text-[11px] text-brand-400 mt-1">Jasa potong pola (cutting), operator sablon/bordir, penjahit, dan finishing.</p>
                </div>

                <div>
                    <label for="other_cost" class="block text-xs font-semibold text-brand-700 mb-1">
                        3. Biaya Operasional Lainnya (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="other_cost"
                        type="number"
                        name="other_cost"
                        min="0"
                        step="0.01"
                        data-cost-input
                        value="{{ old('other_cost', $cost->other_cost ?? 0) }}"
                        required
                        class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] text-sm font-bold text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                    <p class="text-[11px] text-brand-400 mt-1">Listrik heat-press/curing, film afdruk screen, transportasi lokal, atau biaya tak terduga.</p>
                </div>

                <div>
                    <label for="note" class="block text-xs font-semibold text-brand-700 mb-1">Catatan Rincian Biaya (Opsional)</label>
                    <textarea
                        id="note"
                        name="note"
                        rows="3"
                        placeholder="Contoh: 8 kg kain Combed 24s Navy + jasa sablon 4 warna 30 pcs + plastik klip..."
                        class="w-full p-3.5 rounded-[10px] border border-[#d0d5dd] text-sm text-brand-900 focus:outline-none focus:border-primary-600"
                    >{{ old('note', $cost->note) }}</textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-border-subtle flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center min-h-[45px] px-6 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                >
                    Simpan Rincian Biaya Produksi
                </button>
                <a
                    href="{{ route('admin.costs.index') }}"
                    class="inline-flex items-center justify-center min-h-[45px] px-5 rounded-[10px] border border-border-subtle text-xs font-semibold text-brand-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
            </div>
        </form>

        {{-- Live Cost & Estimated Profit Summary Card --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-2xl bg-white border border-border-subtle p-6 space-y-4 shadow-2xs">
                <h2 class="font-display font-semibold text-base text-brand-900">Kalkulasi HPP &amp; Estimasi Keuntungan</h2>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-brand-500">Nilai Penjualan Pesanan</span>
                        <span class="font-bold text-brand-900">Rp {{ number_format($referenceRevenue, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-brand-500">Total Biaya Produksi (HPP)</span>
                        <span class="font-display text-lg font-bold text-primary-600" data-total-cost-display>
                            Rp {{ number_format((float) ($cost->total_cost ?? 0), 0, ',', '.') }}
                        </span>
                    </div>

                    @php
                        $initialMargin = $referenceRevenue - (float) ($cost->total_cost ?? 0);
                    @endphp
                    <div class="pt-3 border-t border-border-subtle flex items-center justify-between">
                        <span class="font-bold text-brand-700">Estimasi Keuntungan Tiket Ini</span>
                        <span class="font-display text-xl font-bold {{ $initialMargin >= 0 ? 'text-emerald-700' : 'text-rose-700' }}" data-estimated-margin-display>
                            Rp {{ number_format($initialMargin, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-surface-tint border border-border-subtle p-5 space-y-2.5 text-xs">
                <h3 class="font-display font-semibold text-sm text-brand-900">Ringkasan Spesifikasi Pekerjaan</h3>
                <p class="text-brand-700"><strong>Pelanggan:</strong> {{ $brief['customer_name'] }}</p>
                <p class="text-brand-700"><strong>Produk:</strong> {{ $brief['product_title'] }} ({{ $brief['quantity'] }} pcs)</p>
                <p class="text-brand-700"><strong>Metode:</strong> {{ $brief['printing_type'] }} &bull; Warna: {{ $brief['color'] }}</p>
                <p class="text-brand-500 whitespace-pre-line">{{ $brief['specification'] }}</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.querySelector('[data-cost-calculator]');
            if (!root) return;

            var revenue = parseFloat(root.getAttribute('data-reference-revenue') || '0') || 0;
            var inputs = root.querySelectorAll('[data-cost-input]');
            var totalEl = root.querySelector('[data-total-cost-display]');
            var marginEl = root.querySelector('[data-estimated-margin-display]');
            var fmt = new Intl.NumberFormat('id-ID');

            var recalc = function () {
                var sum = 0;
                inputs.forEach(function (inp) {
                    var val = parseFloat(inp.value || '0');
                    if (!isNaN(val) && val > 0) sum += val;
                });

                var margin = revenue - sum;
                if (totalEl) totalEl.textContent = 'Rp ' + fmt.format(Math.round(sum));
                if (marginEl) {
                    marginEl.textContent = 'Rp ' + fmt.format(Math.round(margin));
                    marginEl.classList.toggle('text-emerald-700', margin >= 0);
                    marginEl.classList.toggle('text-rose-700', margin < 0);
                }
            };

            inputs.forEach(function (inp) {
                inp.addEventListener('input', recalc);
            });
        });
    </script>
@endpush
