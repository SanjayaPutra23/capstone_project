@php
    $existingBreakdown = old('size_breakdown', $defaultBreakdown ?? []);
@endphp

<div class="space-y-5" data-custom-order-calculator>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="product_type" class="block text-xs font-semibold text-brand-600 mb-1">Jenis Produk Custom <span class="text-rose-600">*</span></label>
            <select
                id="product_type"
                name="product_type"
                required
                class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm text-brand-900 focus:outline-none focus:border-primary-600"
            >
                <option value="">-- Pilih Jenis Produk --</option>
                @foreach ($productTypes as $typeOption)
                    <option value="{{ $typeOption }}" {{ old('product_type', $defaultProductType ?? '') === $typeOption ? 'selected' : '' }}>
                        {{ $typeOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="printing_type" class="block text-xs font-semibold text-brand-600 mb-1">Metode Sablon / Bordir / Cetak</label>
            <select
                id="printing_type"
                name="printing_type"
                class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm text-brand-900 focus:outline-none focus:border-primary-600"
            >
                <option value="">-- Pilih Metode Pengerjaan --</option>
                @foreach ($printingTypes as $printOption)
                    <option value="{{ $printOption }}" {{ old('printing_type', $defaultPrintingType ?? '') === $printOption ? 'selected' : '' }}>
                        {{ $printOption }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="color" class="block text-xs font-semibold text-brand-600 mb-1">Warna Bahan Utama</label>
            <input
                id="color"
                type="text"
                name="color"
                value="{{ old('color', $defaultColor ?? '') }}"
                placeholder="Contoh: Hitam Jet Black / Navy Dongker / Maroon"
                class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm text-brand-900 focus:outline-none focus:border-primary-600"
            >
        </div>

        <div>
            <label for="quantity" class="block text-xs font-semibold text-brand-600 mb-1">
                Total Kuantitas (pcs) <span class="text-rose-600">*</span>
                <span class="font-normal text-brand-400">(Otomatis mengikuti jumlah ukuran bila diisi)</span>
            </label>
            <input
                id="quantity"
                type="number"
                name="quantity"
                min="1"
                data-total-quantity
                value="{{ old('quantity', $defaultQuantity ?? '') }}"
                required
                placeholder="Contoh: 24"
                class="w-full h-[44px] px-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm font-bold text-brand-900 focus:outline-none focus:border-primary-600"
            >
        </div>
    </div>

    <div class="rounded-xl bg-surface-tint border border-border-subtle p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-xs font-semibold text-brand-700">Rincian Ukuran Pakaian (Opsional untuk produk non-pakaian)</p>
            <span class="text-[11px] text-brand-400">Isi angka per ukuran S s.d. XXL</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach ($standardSizes as $sizeLabel)
                <div>
                    <label for="size_{{ $sizeLabel }}" class="block text-[11px] font-bold text-brand-500 mb-1">Ukuran {{ $sizeLabel }}</label>
                    <input
                        id="size_{{ $sizeLabel }}"
                        type="number"
                        min="0"
                        name="size_breakdown[{{ $sizeLabel }}]"
                        data-size-input
                        value="{{ $existingBreakdown[$sizeLabel] ?? 0 }}"
                        class="w-full h-10 px-3 rounded-lg border border-[#d0d5dd] bg-white text-xs font-semibold text-brand-900 focus:outline-none focus:border-primary-600"
                    >
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <label for="specification" class="block text-xs font-semibold text-brand-600 mb-1">
            Rincian Spesifikasi Teknis &amp; Penempatan Desain <span class="text-rose-600">*</span>
        </label>
        <textarea
            id="specification"
            name="specification"
            rows="4"
            required
            placeholder="Jelaskan detail gramasi bahan (mis. Cotton Combed 24s), posisi & ukuran sablon/bordir (dada kiri 8cm, punggung A3), jumlah warna tinta, atau tenggat acara..."
            class="w-full p-3.5 rounded-[10px] border border-[#d0d5dd] bg-white text-sm text-brand-900 focus:outline-none focus:border-primary-600"
        >{{ old('specification', $defaultSpecification ?? '') }}</textarea>
    </div>

    <div>
        <label for="design_files" class="block text-xs font-semibold text-brand-600 mb-1">
            {{ ! empty($isRevision) ? 'Unggah Berkas Desain Revisi / Tambahan (Opsional)' : 'Unggah Berkas Desain / Mockup' }}
            @if (empty($isRevision))
                <span class="text-rose-600">*</span>
            @endif
            <span class="font-normal text-brand-400">(JPG, JPEG, PNG, PDF &bull; Maks. 10 MB per berkas, hingga 5 berkas)</span>
        </label>
        <input
            id="design_files"
            type="file"
            name="design_files[]"
            multiple
            {{ empty($isRevision) ? 'required' : '' }}
            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
            class="w-full rounded-[10px] border border-[#d0d5dd] bg-white px-3.5 py-2.5 text-xs text-brand-700"
        >
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-custom-order-calculator]').forEach(function (container) {
                    var sizeInputs = container.querySelectorAll('[data-size-input]');
                    var totalInput = container.querySelector('[data-total-quantity]');
                    if (!sizeInputs.length || !totalInput) return;

                    var recalc = function () {
                        var sum = 0;
                        sizeInputs.forEach(function (inp) {
                            var val = parseInt(inp.value || '0', 10);
                            if (!isNaN(val) && val > 0) sum += val;
                        });
                        if (sum > 0) {
                            totalInput.value = sum;
                        }
                    };

                    sizeInputs.forEach(function (inp) {
                        inp.addEventListener('input', recalc);
                        inp.addEventListener('change', recalc);
                    });
                });
            });
        </script>
    @endpush
@endonce
