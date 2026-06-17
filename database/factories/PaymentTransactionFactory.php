<?php

namespace Database\Factories;

use App\Enums\FraudStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    protected $model = PaymentTransaction::class;

    public function definition(): array
    {
        $status = fake()->randomElement(TransactionStatus::cases());
        $method = fake()->randomElement(PaymentMethod::cases());

        $orderId = Order::inRandomOrder()->value('id') ?? 1;
        $amount  = fake()->randomElement([25000, 32000, 18000, 55000, 20000, 36000, 48000]);

        return [
            'order_id'                => $orderId,
            'midtrans_transaction_id' => Str::upper(Str::random(20)),
            'midtrans_order_id'       => 'AYAM-' . now()->format('Ymd') . '-' . fake()->unique()->numberBetween(1000, 9999),
            'payment_method'          => $method->value,
            'gross_amount'            => $amount,
            'transaction_status'      => $status,
            'fraud_status'            => $status === TransactionStatus::Settlement
                ? FraudStatus::Accept
                : fake()->randomElement(FraudStatus::cases()),
            'merchant_id'             => 'G' . fake()->numerify('##########'),
            'gateway_response'        => [
                'transaction_id'     => Str::upper(Str::random(20)),
                'order_id'           => 'AYAM-' . fake()->numberBetween(1000, 9999),
                'gross_amount'       => (string) $amount,
                'payment_method'     => $method->value,
                'transaction_status' => $status->value,
                'fraud_status'       => 'accept',
                'transaction_time'   => now()->toDateTimeString(),
                'currency'           => 'IDR',
            ],
            'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function settlement(): static
    {
        return $this->state([
            'transaction_status' => TransactionStatus::Settlement,
            'fraud_status'       => FraudStatus::Accept,
        ]);
    }

    public function pending(): static
    {
        return $this->state(['transaction_status' => TransactionStatus::Pending]);
    }

    public function failed(): static
    {
        return $this->state([
            'transaction_status' => fake()->randomElement([
                TransactionStatus::Cancel,
                TransactionStatus::Deny,
                TransactionStatus::Expire,
            ]),
        ]);
    }
}
