<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductionStatus: string
{
    case QUEUED = 'queued';
    case CUTTING = 'cutting';
    case PRINTING_EMBROIDERY = 'printing_embroidery';
    case SEWING_FINISHING = 'sewing_finishing';
    case QC = 'qc';
    case REVISION = 'revision';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::QUEUED => 'Dalam Antrean',
            self::CUTTING => 'Pemotongan Bahan (Cutting)',
            self::PRINTING_EMBROIDERY => 'Sablon / Bordir',
            self::SEWING_FINISHING => 'Penjahitan & Finishing',
            self::QC => 'Pemeriksaan Kualitas (QC)',
            self::REVISION => 'Revisi Produksi',
            self::COMPLETED => 'Produksi Selesai',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::QUEUED => 'slate',
            self::CUTTING => 'amber',
            self::PRINTING_EMBROIDERY => 'purple',
            self::SEWING_FINISHING => 'blue',
            self::QC => 'indigo',
            self::REVISION => 'rose',
            self::COMPLETED => 'emerald',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
