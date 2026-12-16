<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductionReferenceType: string
{
    case ORDER = 'order';
    case CUSTOM_ORDER = 'custom_order';

    public function label(): string
    {
        return match ($this) {
            self::ORDER => 'Pesanan Ready Stock / Reguler',
            self::CUSTOM_ORDER => 'Pesanan Custom Konveksi & Sablon',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::ORDER => 'blue',
            self::CUSTOM_ORDER => 'purple',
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
