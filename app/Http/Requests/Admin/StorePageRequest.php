<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\PageStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $rawSlug = $this->input('slug');
        $rawTitle = $this->input('title');

        $slug = is_string($rawSlug) && trim($rawSlug) !== ''
            ? Str::slug($rawSlug)
            : (is_string($rawTitle) ? Str::slug($rawTitle) : '');

        $this->merge([
            'slug' => $slug,
            'status' => $this->input('status', PageStatus::PUBLISHED->value),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::enum(PageStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul halaman wajib diisi.',
            'slug.required' => 'Slug URL halaman wajib diisi.',
            'slug.unique' => 'Slug URL tersebut sudah digunakan oleh halaman lain.',
            'content.required' => 'Konten halaman wajib diisi.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}
