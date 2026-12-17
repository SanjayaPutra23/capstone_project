<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\InventoryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::enum(InventoryCategory::class)],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama item inventaris wajib diisi.',
            'category.required' => 'Kategori inventaris wajib dipilih.',
            'unit.required' => 'Satuan barang (contoh: pcs, kaleng, roll) wajib diisi.',
            'stock.required' => 'Stok awal wajib diisi.',
            'stock.min' => 'Stok awal tidak boleh bernilai negatif.',
            'min_stock.required' => 'Batas stok minimum wajib diisi.',
            'min_stock.min' => 'Batas stok minimum tidak boleh bernilai negatif.',
            'price.required' => 'Harga referensi satuan wajib diisi.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
        ];
    }
}
