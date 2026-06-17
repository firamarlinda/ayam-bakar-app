<?php

namespace App\Http\Requests\Concerns;

use App\Models\Order;
use Illuminate\Validation\Validator;

trait ValidatesPaymentTransactionAmount
{
    protected function mergeGrossAmountFromOrder(): void
    {
        if (! $this->filled('order_id') || $this->filled('gross_amount')) {
            return;
        }

        $order = Order::find($this->integer('order_id'));

        if ($order) {
            $this->merge(['gross_amount' => $order->total_amount]);
        }
    }

    protected function validateGrossAmountMatchesOrder(Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty() || ! $this->filled(['order_id', 'gross_amount'])) {
            return;
        }

        $order = Order::find($this->integer('order_id'));

        if (! $order) {
            return;
        }

        $orderTotal = (float) $order->total_amount;
        $gross      = (float) $this->input('gross_amount');

        if (abs($orderTotal - $gross) > 0.009) {
            $formatted = number_format($orderTotal, 0, ',', '.');
            $validator->errors()->add(
                'gross_amount',
                "Jumlah harus sama dengan total order (Rp {$formatted})."
            );
        }
    }
}
