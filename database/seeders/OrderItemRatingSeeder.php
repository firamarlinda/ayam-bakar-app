<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\MenuItem;
use App\Models\OrderItem;
use App\Models\OrderItemRating;
use Illuminate\Database\Seeder;

/**
 * OrderItemRatingSeeder — Ulasan pelanggan untuk order yang sudah disajikan/selesai.
 *
 * Dependency: OrderSeeder (order_items harus sudah ada).
 */
class OrderItemRatingSeeder extends Seeder
{
    private const COMMENTS = [
        'Enak banget, pasti order lagi!',
        'Ayamnya juicy, bumbunya pas.',
        'Porsinya worth it.',
        'Agak lama disajikan tapi rasanya oke.',
        'Sambalnya pedes nendang.',
        'Anak-anak suka.',
        'Kurang asin sedikit, overall bagus.',
        null,
        null,
        null,
    ];

    public function run(): void
    {
        if (OrderItemRating::exists()) {
            $this->command->warn('order_item_ratings sudah berisi data — dilewati.');

            return;
        }

        $items = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('status', OrderStatus::Completed))
            ->with('order:id')
            ->get();

        if ($items->isEmpty()) {
            $this->command->warn('Tidak ada order item dari pesanan served/completed.');

            return;
        }

        $created = 0;
        $menuIds = [];

        foreach ($items as $item) {
            // ~65% item dari pesanan eligible mendapat ulasan
            if (! fake()->boolean(65)) {
                continue;
            }

            OrderItemRating::create([
                'order_item_id' => $item->id,
                'menu_id'       => $item->menu_id,
                'order_id'      => $item->order_id,
                'rating'        => fake()->numberBetween(3, 5),
                'comment'       => fake()->randomElement(self::COMMENTS),
                'created_at'    => fake()->dateTimeBetween('-30 days', 'now'),
            ]);

            $menuIds[$item->menu_id] = true;
            $created++;
        }

        foreach (array_keys($menuIds) as $menuId) {
            MenuItem::find($menuId)?->updateAverageRating();
        }

        $this->command->info("Order item ratings: {$created} ulasan dibuat.");
    }
}
