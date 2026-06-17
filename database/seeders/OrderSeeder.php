<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

/**
 * OrderSeeder — Seed dummy orders + order items + payment transactions.
 *
 * Dependency: RestaurantTableSeeder, MenuItemSeeder
 * harus sudah dijalankan terlebih dahulu.
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada data prerequisite
        $tableCount = RestaurantTable::count();
        $menuCount  = MenuItem::count();

        if ($tableCount === 0 || $menuCount === 0) {
            $this->command->warn('Jalankan RestaurantTableSeeder dan MenuItemSeeder terlebih dahulu.');
            return;
        }

        $tables    = RestaurantTable::all();
        $menuItems = MenuItem::all();

        $this->command->info('Membuat dummy orders...');

        // ── 50 orders dengan distribusi status realistis ──────────────────────
        $scenarios = [
            // [status, payment_status, jumlah]
            [OrderStatus::Completed, PaymentStatus::Paid,     20],
            [OrderStatus::Preparing, PaymentStatus::Unpaid,    12],
            [OrderStatus::Confirmed, PaymentStatus::Unpaid,    12],
            [OrderStatus::Cancelled, PaymentStatus::Unpaid,    4],
            [OrderStatus::Completed, PaymentStatus::Refunded,  2],
        ];

        $customerNames = [
            'Budi Santoso', 'Siti Rahayu', 'Ahmad Fauzi', 'Dewi Lestari',
            'Rizky Pratama', 'Nurul Hidayah', 'Eko Wahyudi', 'Fitri Handayani',
            'Doni Kusuma', 'Rina Marlina', 'Hendra Gunawan', 'Yuni Astuti',
            'Fajar Setiawan', 'Maya Sari', 'Bagas Wicaksono', 'Laila Putri',
            'Arif Rahman', 'Sari Dewi', 'Wahyu Hidayat', 'Nita Permata',
            null, null, null, // beberapa anonim
        ];

        foreach ($scenarios as [$status, $paymentStatus, $count]) {
            for ($i = 0; $i < $count; $i++) {
                $table = $tables->random();

                $order = Order::create([
                    'table_id'       => $table->id,
                    'customer_name'  => fake()->randomElement($customerNames),
                    'customer_phone' => fake()->optional(0.5)->numerify('08##########'),
                    'status'         => $status,
                    'total_amount'   => 0, // dihitung ulang setelah items
                    'payment_status' => $paymentStatus,
                    'payment_method' => $paymentStatus === PaymentStatus::Paid
                        ? fake()->randomElement(PaymentMethod::cases())->value
                        : null,
                    'notes'          => fake()->optional(0.25)->randomElement([
                        'Tidak pakai sambal',
                        'Nasi setengah porsi',
                        'Minta extra sambal',
                        'Ayam tidak terlalu gosong',
                        'Alergi kacang',
                    ]),
                    'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
                ]);

                // ── Buat 1–4 order items per order ────────────────────────────
                $itemCount     = fake()->numberBetween(1, min(4, $menuItems->count()));
                $selectedMenus = $menuItems->random($itemCount)->values();
                $total         = 0;

                foreach ($selectedMenus as $menu) {
                    $qty = fake()->numberBetween(1, 3);

                    OrderItem::insert([
                        'order_id'       => $order->id,
                        'menu_id'        => $menu->id,
                        'quantity'       => $qty,
                        'price_at_order' => $menu->price,
                        'special_notes'  => fake()->optional(0.15)->randomElement([
                            'Tidak pakai sambal',
                            'Extra pedas',
                            'Tanpa bawang',
                        ]),
                        'created_at' => $order->created_at,
                    ]);

                    $total += $menu->price * $qty;
                }

                // Update total order
                $order->update(['total_amount' => $total]);
            }
        }

        $totalOrders = Order::count();
        $this->command->info("{$totalOrders} orders berhasil di-seed.");
    }
}
