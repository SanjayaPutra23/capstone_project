<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderType: string
{
    case READY_STOCK = 'ready_stock';
    case CUSTOM = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::READY_STOCK => 'Ready Stock',
            self::CUSTOM => 'Custom Order',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::READY_STOCK => 'blue',
            self::CUSTOM => 'purple',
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
