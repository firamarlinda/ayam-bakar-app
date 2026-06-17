<?php

namespace App\Enums;

/** Status transaksi dari Midtrans payment gateway */
enum TransactionStatus: string
{
    case Pending    = 'pending';
    case Settlement = 'settlement';
    case Expire     = 'expire';
    case Cancel     = 'cancel';
    case Deny       = 'deny';
    case Refund     = 'refund';

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'Menunggu',
            self::Settlement => 'Berhasil',
            self::Expire     => 'Kadaluarsa',
            self::Cancel     => 'Dibatalkan',
            self::Deny       => 'Ditolak',
            self::Refund     => 'Dikembalikan',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::Settlement;
    }
}
