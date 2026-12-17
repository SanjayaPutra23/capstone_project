<?php

declare(strict_types=1);

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCustomOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $rawBreakdown = $this->input('size_breakdown');
        $normalizedBreakdown = [];
        $breakdownSum = 0;

        if (is_array($rawBreakdown)) {
            foreach ($rawBreakdown as $size => $qty) {
                $cleanSize = strtoupper(trim((string) $size));
                if ($cleanSize === '' || $qty === null || $qty === '') {
                    continue;
                }

                if (is_numeric($qty)) {
                    $intQty = (int) $qty;
                    $normalizedBreakdown[$cleanSize] = $intQty;
                    if ($intQty > 0) {
                        $breakdownSum += $intQty;
                    }
                } else {
                    $normalizedBreakdown[$cleanSize] = $qty;
                }
            }
        }

        $mergeData = [
            'size_breakdown' => $normalizedBreakdown,
        ];

        if ($breakdownSum > 0 && (! $this->filled('quantity') || (int) $this->input('quantity') === 0)) {
            $mergeData['quantity'] = $breakdownSum;
        }

        $this->merge($mergeData);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_type' => ['required', 'string', 'max:150'],
            'color' => ['nullable', 'string', 'max:100'],
            'size_breakdown' => ['nullable', 'array'],
            'size_breakdown.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'printing_type' => ['nullable', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'specification' => ['required', 'string', 'min:10', 'max:5000'],
            'design_files' => ['required', 'array', 'min:1', 'max:5'],
            'design_files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $breakdown = $this->input('size_breakdown', []);
                if (! is_array($breakdown)) {
                    return;
                }

                $breakdownSum = array_sum(array_map(static fn ($v): int => max(0, (int) $v), $breakdown));
                $quantity = (int) $this->input('quantity', 0);

                if ($breakdownSum > 0 && $quantity !== $breakdownSum) {
                    $validator->errors()->add(
                        'quantity',
                        sprintf(
                            'Total jumlah pesanan (%d pcs) harus sesuai dengan total rincian ukuran (%d pcs).',
                            $quantity,
                            $breakdownSum
                        )
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_type.required' => 'Jenis produk custom wajib dipilih.',
            'quantity.required' => 'Total kuantitas pesanan wajib diisi.',
            'quantity.min' => 'Kuantitas pesanan minimal 1 pcs.',
            'specification.required' => 'Rincian spesifikasi desain, bahan, dan penempatan sablon/bordir wajib diisi.',
            'specification.min' => 'Rincian spesifikasi minimal 10 karakter agar tim produksi memahami kebutuhan Anda.',
            'design_files.required' => 'Unggah minimal 1 berkas desain atau referensi (JPG, JPEG, PNG, atau PDF).',
            'design_files.min' => 'Unggah minimal 1 berkas desain atau referensi.',
            'design_files.max' => 'Maksimal 5 berkas desain dalam satu pengajuan.',
            'design_files.*.mimes' => 'Berkas desain hanya mendukung format JPG, JPEG, PNG, atau PDF.',
            'design_files.*.max' => 'Ukuran setiap berkas desain maksimal 10 MB.',
        ];
    }
}
