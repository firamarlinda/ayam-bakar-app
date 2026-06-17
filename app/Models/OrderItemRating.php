<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * OrderItemRating model (Rating per order item).
 *
 * Constraints:
 *   - UNIQUE(order_item_id) — hanya 1 rating per order item
 *   - rating: 1–5 (validated di StoreRatingRequest)
 *   - Hanya bisa disubmit saat order status = served / completed
 */
class OrderItemRating extends Model
{
    use SoftDeletes;

    protected $table = 'order_item_ratings';

    protected $fillable = [
        'order_item_id',
        'menu_id',
        'order_id',
        'rating',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'order_item_id' => 'integer',
            'menu_id'       => 'integer',
            'order_id'      => 'integer',
            'rating'        => 'integer',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
