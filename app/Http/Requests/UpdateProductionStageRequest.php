<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProductionStatus;
use App\Models\Production;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductionStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $production = $this->route('production');

        return $production instanceof Production
            && ($this->user()?->can('updateStage', $production) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    ProductionStatus::QUEUED->value,
                    ProductionStatus::CUTTING->value,
                    ProductionStatus::PRINTING_EMBROIDERY->value,
                    ProductionStatus::SEWING_FINISHING->value,
                    ProductionStatus::QC->value,
                    ProductionStatus::REVISION->value,
                ]),
            ],
            'priority' => ['nullable', 'string', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'due_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:1500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Tahapan produksi wajib dipilih.',
            'status.in' => 'Tahapan produksi tidak valid. Penyelesaian akhir produksi wajib melalui formulir Quality Control (QC).',
            'priority.in' => 'Tingkat prioritas produksi tidak valid.',
            'due_date.date' => 'Format tenggat tanggal penyelesaian tidak valid.',
            'note.max' => 'Catatan progres produksi maksimal 1.500 karakter.',
        ];
    }
}
