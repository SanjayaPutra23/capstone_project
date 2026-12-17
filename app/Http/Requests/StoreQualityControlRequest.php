<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\QcResult;
use App\Models\Production;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreQualityControlRequest extends FormRequest
{
    public function authorize(): bool
    {
        $production = $this->route('production');

        return $production instanceof Production
            && ($this->user()?->can('recordQc', $production) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'passed_qty' => ['required', 'integer', 'min:0', 'max:100000'],
            'failed_qty' => ['required', 'integer', 'min:0', 'max:100000'],
            'result' => ['required', 'string', Rule::in(QcResult::values())],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $passedQty = (int) $this->input('passed_qty', 0);
                $failedQty = (int) $this->input('failed_qty', 0);
                $result = (string) $this->input('result', '');

                if (($passedQty + $failedQty) < 1) {
                    $validator->errors()->add(
                        'passed_qty',
                        'Total kuantitas yang diperiksa (jumlah lolos + jumlah cacat) minimal 1 pcs.'
                    );

                    return;
                }

                if ($result === QcResult::PASSED->value && $passedQty < 1) {
                    $validator->errors()->add(
                        'passed_qty',
                        'Jumlah produk lolos QC minimal 1 pcs untuk menandai hasil Lolos QC.'
                    );
                }

                if ($result === QcResult::FAILED->value && $failedQty < 1) {
                    $validator->errors()->add(
                        'failed_qty',
                        'Masukkan minimal 1 pcs pada jumlah cacat/gagal apabila hasil pemeriksaan dinyatakan Tidak Lolos QC.'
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
            'passed_qty.required' => 'Jumlah produk lolos QC wajib diisi.',
            'passed_qty.integer' => 'Jumlah produk lolos QC harus berupa angka bulat.',
            'passed_qty.min' => 'Jumlah produk lolos QC tidak boleh negatif.',
            'failed_qty.required' => 'Jumlah produk cacat/revisi wajib diisi (isi 0 jika tidak ada).',
            'failed_qty.integer' => 'Jumlah produk cacat/revisi harus berupa angka bulat.',
            'failed_qty.min' => 'Jumlah produk cacat/revisi tidak boleh negatif.',
            'result.required' => 'Keputusan hasil pemeriksaan QC wajib dipilih.',
            'result.in' => 'Keputusan hasil pemeriksaan QC tidak valid.',
        ];
    }
}
