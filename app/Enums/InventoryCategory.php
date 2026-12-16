<?php

declare(strict_types=1);

namespace App\Enums;

enum InventoryCategory: string
{
    case PRODUK_JADI = 'produk_jadi';
    case KAOS_POLOS = 'kaos_polos';
    case BAHAN_SABLON = 'bahan_sablon';

    public function label(): string
    {
        return match ($this) {
            self::PRODUK_JADI => 'Produk Jadi (Ready Stock)',
            self::KAOS_POLOS => 'Kaos Polos (Bahan Dasar)',
            self::BAHAN_SABLON => 'Bahan Sablon & Pendukung',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PRODUK_JADI => 'emerald',
            self::KAOS_POLOS => 'blue',
            self::BAHAN_SABLON => 'amber',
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
