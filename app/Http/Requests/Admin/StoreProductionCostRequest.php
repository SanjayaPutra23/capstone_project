<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductionCostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'material_cost' => $this->input('material_cost', 0) === '' ? 0 : $this->input('material_cost', 0),
            'labor_cost' => $this->input('labor_cost', 0) === '' ? 0 : $this->input('labor_cost', 0),
            'other_cost' => $this->input('other_cost', 0) === '' ? 0 : $this->input('other_cost', 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'material_cost' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'labor_cost' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'other_cost' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'material_cost.required' => 'Biaya bahan baku wajib diisi (isi 0 jika belum ada).',
            'material_cost.numeric' => 'Biaya bahan baku harus berupa angka nominal yang valid.',
            'material_cost.min' => 'Biaya bahan baku tidak boleh bernilai negatif.',
            'labor_cost.required' => 'Biaya tenaga kerja wajib diisi (isi 0 jika belum ada).',
            'labor_cost.numeric' => 'Biaya tenaga kerja harus berupa angka nominal yang valid.',
            'labor_cost.min' => 'Biaya tenaga kerja tidak boleh bernilai negatif.',
            'other_cost.required' => 'Biaya operasional lainnya wajib diisi (isi 0 jika belum ada).',
            'other_cost.numeric' => 'Biaya operasional lainnya harus berupa angka nominal yang valid.',
            'other_cost.min' => 'Biaya operasional lainnya tidak boleh bernilai negatif.',
            'note.max' => 'Catatan rincian biaya maksimal 2.000 karakter.',
        ];
    }
}
