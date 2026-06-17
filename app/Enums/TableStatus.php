<?php

namespace App\Enums;

enum TableStatus: string
{
    case Available = 'available';
    case Occupied  = 'occupied';

    public function label(): string
    {
        return match($this) {
            self::Available => 'Tersedia',
            self::Occupied  => 'Terisi',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Available => 'bg-green-100 text-green-700',
            self::Occupied  => 'bg-red-100 text-red-700',
        };
    }
}
