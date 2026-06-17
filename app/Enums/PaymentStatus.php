<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid   = 'unpaid';
    case Paid     = 'paid';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::Unpaid   => 'Belum Bayar',
            self::Paid     => 'Sudah Bayar',
            self::Refunded => 'Dikembalikan',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Unpaid   => 'bg-gray-100 text-gray-600',
            self::Paid     => 'bg-green-100 text-green-700',
            self::Refunded => 'bg-red-100 text-red-600',
        };
    }
}
