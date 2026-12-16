<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING_PAYMENT = 'pending_payment';
    case WAITING_VERIFICATION = 'waiting_verification';
    case PROCESSING = 'processing';
    case READY_FOR_PICKUP = 'ready_for_pickup';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::WAITING_VERIFICATION => 'Menunggu Verifikasi Pembayaran',
            self::PROCESSING => 'Sedang Diproses',
            self::READY_FOR_PICKUP => 'Siap Diambil / Dikirim',
            self::COMPLETED => 'Selesai',
            self::REJECTED => 'Ditolak',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => 'amber',
            self::WAITING_VERIFICATION => 'yellow',
            self::PROCESSING => 'blue',
            self::READY_FOR_PICKUP => 'indigo',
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
