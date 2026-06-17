<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $status        = fake()->randomElement(OrderStatus::cases());
        $paymentStatus = fake()->randomElement(PaymentStatus::cases());

        // Kalau order completed → kemungkinan besar sudah bayar
        if ($status === OrderStatus::Completed) {
            $paymentStatus = fake()->randomElement([PaymentStatus::Paid, PaymentStatus::Paid, PaymentStatus::Unpaid]);
        }

        // Kalau cancelled → bisa refunded atau unpaid
        if ($status === OrderStatus::Cancelled) {
            $paymentStatus = fake()->randomElement([PaymentStatus::Unpaid, PaymentStatus::Refunded]);
        }

        return [
            'table_id'       => RestaurantTable::inRandomOrder()->value('id') ?? 1,
            'customer_name'  => fake()->randomElement([
                fake()->firstName() . ' ' . fake()->lastName(),
                null, // anonim
            ]),
            'customer_phone' => fake()->optional(0.6)->numerify('08##########'),
            'customer_email' => fake()->optional(0.3)->safeEmail(),
            'status'         => $status,
            'total_amount'   => 0, // akan dihitung ulang setelah OrderItems dibuat
            'payment_status' => $paymentStatus,
            'payment_method' => $paymentStatus === PaymentStatus::Paid
                ? fake()->randomElement(PaymentMethod::cases())->value
                : null,
            'notes'          => fake()->optional(0.3)->randomElement([
                'Tidak pakai sambal',
                'Nasi setengah porsi',
                'Minta extra sambal',
                'Ayam tidak terlalu gosong',
                'Minta dipisah nasinya',
                'Alergi kacang',
            ]),
            'created_at'     => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    // ── States ────────────────────────────────────────────────────────────────

    public function confirmed(): static
    {
        return $this->state(['status' => OrderStatus::Confirmed, 'payment_status' => PaymentStatus::Unpaid]);
    }

    public function completed(): static
    {
        return $this->state(['status' => OrderStatus::Completed, 'payment_status' => PaymentStatus::Paid]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => OrderStatus::Cancelled, 'payment_status' => PaymentStatus::Unpaid]);
    }
}
