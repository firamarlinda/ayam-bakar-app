<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Confirmed = 'confirmed';
    case Preparing = 'preparing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Confirmed => 'Dikonfirmasi',
            self::Preparing => 'Disiapkan',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Confirmed => 'bg-blue-100 text-blue-700',
            self::Preparing => 'bg-orange-100 text-orange-700',
            self::Completed => 'bg-green-100 text-green-700',
            self::Cancelled => 'bg-red-100 text-red-700',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Confirmed => '✅',
            self::Preparing => '👨‍🍳',
            self::Completed => '🎉',
            self::Cancelled => '❌',
        };
    }

    /** Status yang membebaskan meja saat order selesai/batal */
    public function freesTable(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled]);
    }

    /** Status yang memperbolehkan customer submit rating */
    public function canBeRated(): bool
    {
        return $this === self::Completed;
    }
}
