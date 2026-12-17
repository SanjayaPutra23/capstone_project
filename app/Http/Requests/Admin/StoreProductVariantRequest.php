<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductVariantRequest extends FormRequest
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
            'size' => ['required', 'string', 'max:30'],
            'color' => ['required', 'string', 'max:60'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'inventory_id' => ['nullable', 'integer', 'exists:inventories,id'],
            'auto_create_inventory' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'size.required' => 'Ukuran varian wajib diisi (contoh: M, L, XL).',
            'color.required' => 'Warna varian wajib diisi.',
            'stock.required' => 'Stok varian wajib diisi.',
            'stock.min' => 'Stok varian tidak boleh negatif.',
            'price.required' => 'Harga varian wajib diisi.',
            'price.min' => 'Harga varian tidak boleh negatif.',
            'inventory_id.exists' => 'Item inventaris yang dipilih tidak ditemukan.',
        ];
    }
}
