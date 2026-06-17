<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case QRIS = 'qris';
    case Cash = 'cash';
    case VA   = 'va';

    public function label(): string
    {
        return match($this) {
            self::QRIS => 'QRIS',
            self::Cash => 'Cash',
            self::VA   => 'Virtual Account (VA)',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::QRIS => 'qr_code_2',
            self::Cash => 'payments',
            self::VA   => 'account_balance',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::QRIS => 'bg-purple-100 text-purple-700',
            self::Cash => 'bg-green-100 text-green-700',
            self::VA   => 'bg-blue-100 text-blue-700',
        };
    }
}
