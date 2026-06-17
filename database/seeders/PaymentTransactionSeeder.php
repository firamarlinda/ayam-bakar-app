<?php

namespace Database\Seeders;

use App\Enums\FraudStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * PaymentTransactionSeeder — Seed dummy Midtrans transactions.
 *
 * Dependency: OrderSeeder harus sudah dijalankan.
 */
class PaymentTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $paidOrders = Order::where('payment_status', PaymentStatus::Paid)->get();
        $allOrders  = Order::whereNotIn('status', [OrderStatus::Cancelled->value])->get();

        if ($paidOrders->isEmpty()) {
            $this->command->warn('Tidak ada paid orders. Jalankan OrderSeeder terlebih dahulu.');
            return;
        }

        $this->command->info('Membuat dummy payment transactions...');

        foreach ($paidOrders as $order) {
            $this->createTransaction($order, TransactionStatus::Settlement);
        }

        $pendingOrders = $allOrders->where('payment_status', PaymentStatus::Unpaid->value)->take(8);
        foreach ($pendingOrders as $order) {
            $this->createTransaction($order, TransactionStatus::Pending);
        }

        $failedStatuses = [TransactionStatus::Cancel, TransactionStatus::Deny, TransactionStatus::Expire];
        $someOrders     = $allOrders->random(min(6, $allOrders->count()));
        foreach ($someOrders as $order) {
            $this->createTransaction($order, fake()->randomElement($failedStatuses));
        }

        $total = PaymentTransaction::count();
        $this->command->info("{$total} payment transactions berhasil di-seed.");
    }

    private function createTransaction(Order $order, TransactionStatus $status): void
    {
        $method = $order->payment_method ?? fake()->randomElement(PaymentMethod::cases());
        $amount = $order->total_amount > 0 ? $order->total_amount : fake()->randomElement([25000, 32000, 18000, 55000]);
        $orderId = 'AYAM-' . $order->created_at->format('Ymd') . '-' . str_pad($order->id, 4, '0', STR_PAD_LEFT);

        PaymentTransaction::create([
            'order_id'                  => $order->id,
            'midtrans_transaction_id'   => Str::upper(Str::random(20)),
            'midtrans_order_id'         => $orderId,
            'payment_method'            => $method,
            'gross_amount'              => $amount,
            'transaction_status'        => $status,
            'fraud_status'              => $status === TransactionStatus::Settlement
                ? FraudStatus::Accept
                : fake()->randomElement(FraudStatus::cases()),
            'merchant_id'               => 'G' . fake()->numerify('##########'),
            'gateway_response'          => [
                'transaction_id'     => Str::upper(Str::random(20)),
                'order_id'           => $orderId,
                'gross_amount'       => number_format($amount, 2, '.', ''),
                'payment_method'     => $method->value,
                'transaction_status' => $status->value,
                'fraud_status'       => 'accept',
                'transaction_time'   => $order->created_at->toDateTimeString(),
                'currency'           => 'IDR',
                'merchant_id'        => 'G' . fake()->numerify('##########'),
            ],
            'created_at' => $order->created_at,
        ]);
    }
}
