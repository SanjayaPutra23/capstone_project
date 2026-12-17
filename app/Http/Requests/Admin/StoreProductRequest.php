<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $rawSlug = $this->input('slug');
        $rawName = $this->input('name');

        $slug = is_string($rawSlug) && trim($rawSlug) !== ''
            ? Str::slug($rawSlug)
            : (is_string($rawName) ? Str::slug($rawName) : '');

        $this->merge([
            'slug' => $slug,
            'status' => $this->input('status', ProductStatus::ACTIVE->value),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')],
            'description' => ['nullable', 'string', 'max:5000'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori produk tidak ditemukan.',
            'name.required' => 'Nama produk wajib diisi.',
            'slug.unique' => 'Slug produk sudah digunakan.',
            'base_price.required' => 'Harga dasar produk wajib diisi.',
            'base_price.min' => 'Harga dasar tidak boleh bernilai negatif.',
            'image.image' => 'File gambar produk tidak valid.',
            'image.mimes' => 'Format gambar produk harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar produk maksimal 5 MB.',
        ];
    }
}
