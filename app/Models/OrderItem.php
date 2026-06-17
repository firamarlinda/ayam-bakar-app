<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * OrderItem model (Detail pesanan per menu).
 *
 * price_at_order mengunci harga saat order dibuat —
 * perubahan harga menu tidak mempengaruhi order lama.
 */
class OrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'order_items';

    // Tidak ada updated_at — order items immutable setelah dibuat
    const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'price_at_order',
        'special_notes',
    ];

    protected function casts(): array
    {
        return [
            'order_id'       => 'integer',
            'menu_id'        => 'integer',
            'quantity'       => 'integer',
            'price_at_order' => 'decimal:2',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'menu_id');
    }

    /** Rating untuk item ini (1:1, UNIQUE constraint di DB) */
    public function rating(): HasOne
    {
        return $this->hasOne(OrderItemRating::class, 'order_item_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function subtotal(): float
    {
        return (float) ($this->price_at_order * $this->quantity);
    }

    public function isRated(): bool
    {
        return $this->rating()->exists();
    }
}
