<?php

namespace Database\Factories;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $menuItem = MenuItem::inRandomOrder()->first();

        return [
            'order_id'       => Order::factory(),
            'menu_id'        => $menuItem?->id ?? 1,
            'quantity'       => fake()->numberBetween(1, 3),
            'price_at_order' => $menuItem?->price ?? fake()->randomElement([5000, 7000, 16000, 18000, 25000]),
            'special_notes'  => fake()->optional(0.2)->randomElement([
                'Tidak pakai sambal',
                'Extra pedas',
                'Tanpa bawang',
                'Nasi setengah',
            ]),
        ];
    }
}
