<?php

namespace App\Enums;

/** Status fraud detection dari Midtrans */
enum FraudStatus: string
{
    case Accept    = 'accept';
    case Challenge = 'challenge';
    case Deny      = 'deny';

    public function label(): string
    {
        return match($this) {
            self::Accept    => 'Diterima',
            self::Challenge => 'Perlu Verifikasi',
            self::Deny      => 'Ditolak',
        };
    }
}
