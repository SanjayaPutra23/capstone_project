<?php

declare(strict_types=1);

namespace App\Http\Requests\Customer;

use App\Models\CustomOrder;
use Illuminate\Foundation\Http\FormRequest;

class RespondQuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $customOrder = $this->route('customOrder');

        return $customOrder instanceof CustomOrder
            && ($this->user()?->can('respondQuotation', $customOrder) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'string', 'in:approve,reject'],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'decision.required' => 'Keputusan atas penawaran harga wajib dipilih.',
            'decision.in' => 'Keputusan atas penawaran harga tidak valid.',
        ];
    }
}
