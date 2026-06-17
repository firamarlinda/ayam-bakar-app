<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DummyDataSeeder — Seed data dummy untuk testing (orders + payment transactions).
 *
 * Jalankan setelah DatabaseSeeder.
 *
 * Usage:
 *   php artisan db:seed --class=DummyDataSeeder
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding dummy data...');

        $this->call(OrderSeeder::class);
        $this->call(PaymentTransactionSeeder::class);
        $this->call(OrderItemRatingSeeder::class);

        $this->command->info('Orders      : ' . \App\Models\Order::count());
        $this->command->info('Transactions: ' . \App\Models\PaymentTransaction::count());
        $this->command->info('Ratings     : ' . \App\Models\OrderItemRating::count());
    }
}
