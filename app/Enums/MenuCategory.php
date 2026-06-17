<?php

namespace App\Enums;

enum MenuCategory: string
{
    case Main    = 'main';
    case Sides   = 'sides';
    case Drinks  = 'drinks';
    case Bundles = 'bundles';

    public function label(): string
    {
        return match($this) {
            self::Main    => 'Hidangan Utama',
            self::Sides   => 'Pelengkap',
            self::Drinks  => 'Minuman',
            self::Bundles => 'Paket Hemat',
        };
    }
}
