<?php

namespace App\Models;

use App\Enums\FraudStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * PaymentTransaction model (Tracking transaksi Midtrans).
 */
class PaymentTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_transactions';

    protected $fillable = [
        'order_id',
        'midtrans_transaction_id',
        'midtrans_order_id',
        'payment_method',
        'gross_amount',
        'transaction_status',
        'fraud_status',
        'payment_type',
        'merchant_id',
        'gateway_response',
    ];

    protected function casts(): array
    {
        return [
            'order_id'           => 'integer',
            'gross_amount'       => 'decimal:2',
            'payment_method'     => PaymentMethod::class,
            'transaction_status' => TransactionStatus::class,
            'fraud_status'       => FraudStatus::class,
            'gateway_response'   => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function isSettled(): bool
    {
        return $this->transaction_status === TransactionStatus::Settlement;
    }

    public function isPending(): bool
    {
        return $this->transaction_status === TransactionStatus::Pending;
    }
}
