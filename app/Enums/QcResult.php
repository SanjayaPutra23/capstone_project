<?php

declare(strict_types=1);

namespace App\Enums;

enum QcResult: string
{
    case PASSED = 'passed';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::PASSED => 'Lolos QC',
            self::FAILED => 'Tidak Lolos QC (Perlu Revisi)',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PASSED => 'emerald',
            self::FAILED => 'rose',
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
