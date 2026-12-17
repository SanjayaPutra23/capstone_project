<?php

declare(strict_types=1);

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'delivery_method' => ['required', 'string', 'in:pickup,delivery'],
            'shipping_address' => ['nullable', 'required_if:delivery_method,delivery', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'delivery_method.required' => 'Metode pengambilan/pengiriman wajib dipilih.',
            'delivery_method.in' => 'Metode pengiriman tidak valid.',
            'shipping_address.required_if' => 'Alamat pengiriman lengkap wajib diisi untuk metode kirim kurir.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
            'payment_proof.mimes' => 'Bukti pembayaran hanya mendukung format JPG, JPEG, PNG, atau PDF.',
            'payment_proof.max' => 'Ukuran berkas bukti pembayaran maksimal 10 MB.',
        ];
    }
}
