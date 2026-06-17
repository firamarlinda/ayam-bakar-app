<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItemRating;
use Illuminate\Validation\ValidationException;

/**
 * RatingService - Business logic untuk rating system.
 */
class RatingService
{
    /**
     * Submit rating untuk order item.
     *
     * Constraints:
     *   - Order harus berstatus served atau completed (via Enum method)
     *   - Hanya 1 rating per order_item (UNIQUE constraint di DB)
     */
    public function submitRating(array $data): OrderItemRating
    {
        $order = Order::findOrFail($data['order_id']);

        if (! $order->canBeRated()) {
            throw ValidationException::withMessages([
                'order_id' => ['Rating hanya bisa dikirim setelah pesanan disajikan.'],
            ]);
        }

        $existing = OrderItemRating::where('order_item_id', $data['order_item_id'])->first();
        if ($existing) {
            throw ValidationException::withMessages([
                'order_item_id' => ['Item ini sudah pernah di-rating.'],
            ]);
        }

        $rating = OrderItemRating::create($data);

        // Update cached average rating di tabel menu_items
        MenuItem::find($data['menu_id'])->updateAverageRating();

        return $rating;
    }
}
