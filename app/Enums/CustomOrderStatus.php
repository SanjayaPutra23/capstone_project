<?php

declare(strict_types=1);

namespace App\Enums;

enum CustomOrderStatus: string
{
    case PENDING_REVIEW = 'pending_review';
    case NEEDS_REVISION = 'needs_revision';
    case QUOTED = 'quoted';
    case APPROVED = 'approved';
    case IN_PRODUCTION = 'in_production';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_REVIEW => 'Menunggu Review Admin',
            self::NEEDS_REVISION => 'Perlu Revisi Spesifikasi/Desain',
            self::QUOTED => 'Penawaran Harga Dikirim',
            self::APPROVED => 'Disetujui Pelanggan',
            self::IN_PRODUCTION => 'Dalam Produksi',
            self::COMPLETED => 'Selesai',
            self::REJECTED => 'Ditolak',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING_REVIEW => 'amber',
            self::NEEDS_REVISION => 'orange',
            self::QUOTED => 'indigo',
            self::APPROVED => 'teal',
            self::IN_PRODUCTION => 'blue',
            self::COMPLETED => 'emerald',
            self::REJECTED => 'rose',
            self::CANCELLED => 'slate',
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
