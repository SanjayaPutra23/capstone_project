<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case STAFF = 'staff';
    case CUSTOMER = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Owner / Admin',
            self::STAFF => 'Staf Produksi',
            self::CUSTOMER => 'Pelanggan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::ADMIN => 'amber',
            self::STAFF => 'blue',
            self::CUSTOMER => 'slate',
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
