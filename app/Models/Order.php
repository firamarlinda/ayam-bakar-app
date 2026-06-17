<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Order model (Pesanan customer).
 *
 * Status workflow:
 *   confirmed → preparing → completed
 *   Bisa dibatalkan (cancelled) kapan saja.
 */
class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'table_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'status',
        'total_amount',
        'payment_status',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'table_id'       => 'integer',
            'total_amount'   => 'decimal:2',
            'status'         => OrderStatus::class,       // cast ke PHP Enum
            'payment_status' => PaymentStatus::class,     // cast ke PHP Enum
            // payment_method di-cast manual via accessor agar tidak crash
            // jika ada nilai lama yang tidak dikenal di DB
        ];
    }

    /**
     * Accessor: kembalikan PaymentMethod enum atau null.
     * Aman untuk nilai lama (transfer, gopay, dll) yang tidak ada di enum.
     */
    public function getPaymentMethodAttribute(mixed $value): ?PaymentMethod
    {
        if ($value === null || $value === '') {
            return null;
        }

        return PaymentMethod::tryFrom($value);
    }

    /**
     * Mutator: simpan value string dari enum ke DB.
     */
    public function setPaymentMethodAttribute(mixed $value): void
    {
        if ($value instanceof PaymentMethod) {
            $this->attributes['payment_method'] = $value->value;
        } else {
            $this->attributes['payment_method'] = $value ?: null;
        }
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function restaurantTable(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(OrderItemRating::class, 'order_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'order_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Apakah order bisa di-rating oleh customer.
     */
    public function canBeRated(): bool
    {
        return $this->status?->canBeRated() ?? false;
    }

    /**
     * Hitung ulang total dari order items.
     */
    public function calculateTotal(): float
    {
        return (float) $this->orderItems->sum(
            fn (OrderItem $item) => $item->price_at_order * $item->quantity
        );
    }

    public function refreshTotal(): void
    {
        $this->update(['total_amount' => $this->calculateTotal()]);
    }
}
