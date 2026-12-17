<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendQuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'estimated_cost' => ['required', 'numeric', 'min:1000'],
            'valid_until' => ['required', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'estimated_cost.required' => 'Estimasi total biaya penawaran wajib diisi.',
            'estimated_cost.numeric' => 'Estimasi biaya harus berupa angka nominal yang valid.',
            'estimated_cost.min' => 'Estimasi biaya penawaran minimal Rp 1.000.',
            'valid_until.required' => 'Tanggal batas berlaku penawaran wajib diisi.',
            'valid_until.date' => 'Format tanggal batas berlaku tidak valid.',
            'valid_until.after_or_equal' => 'Tanggal batas berlaku penawaran tidak boleh di masa lampau.',
        ];
    }
}
