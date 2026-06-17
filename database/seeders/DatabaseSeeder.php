<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder - Main seeder yang menjalankan semua seeder statis.
 *
 * Usage:
 *   php artisan migrate:fresh --seed
 *   php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Data statis / master ──────────────────────────────────────────
        $this->call([
            UserSeeder::class,            // 3 admin users (admin, manager, staff)
            RestaurantTableSeeder::class, // 15 restaurant tables
            MenuItemSeeder::class,        // 18 menu items (main, sides, drinks, bundles)
            DummyDataSeeder::class
        ]);
    }
}
