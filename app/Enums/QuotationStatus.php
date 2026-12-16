<?php

declare(strict_types=1);

namespace App\Enums;

enum QuotationStatus: string
{
    case SENT = 'sent';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::SENT => 'Terkirim',
            self::APPROVED => 'Disetujui',
            self::REJECTED => 'Ditolak',
            self::EXPIRED => 'Kedaluwarsa',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::SENT => 'indigo',
            self::APPROVED => 'emerald',
            self::REJECTED => 'rose',
            self::EXPIRED => 'slate',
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
