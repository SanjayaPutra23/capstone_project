<?php

declare(strict_types=1);

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'proof.required' => 'Berkas bukti pembayaran wajib dipilih.',
            'proof.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
            'proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau PDF.',
            'proof.max' => 'Ukuran berkas bukti pembayaran maksimal 10 MB.',
        ];
    }
}
