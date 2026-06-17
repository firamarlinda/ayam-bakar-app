<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin   = 'admin';
    case Manager = 'manager';
    case Staff   = 'staff';
    case Cashier = 'cashier';

    public function label(): string
    {
        return match($this) {
            self::Admin   => 'Admin',
            self::Manager => 'Manager',
            self::Staff   => 'Staff',
            self::Cashier => 'Kasir',
        };
    }

    public function isAdminOrManager(): bool
    {
        return in_array($this, [self::Admin, self::Manager]);
    }
}
