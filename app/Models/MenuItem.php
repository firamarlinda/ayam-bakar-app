<?php

namespace App\Models;

use App\Enums\MenuCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * MenuItem model (Menu makanan/minuman).
 *
 * Rating:
 *   - Source of truth: order_item_ratings (relasi ratings)
 *   - menu_items.rating: cache rata-rata, diupdate via updateAverageRating()
 *   - UI: gunakan displayRating*() — siap dipakai frontend saat development selesai
 */
class MenuItem extends Model
{
    use SoftDeletes;

    protected $table = 'menu_items';

    protected $fillable = [
        'name',
        'slug',
        'short_desc',
        'full_desc',
        'tagline',
        'price',
        'price_label',
        'savings',
        'category',
        'image',
        'ingredients',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'price'       => 'decimal:2',
            'rating'      => 'decimal:1',
            'category'    => MenuCategory::class,
            'ingredients' => 'array',
            'stock'       => 'integer',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'menu_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(OrderItemRating::class, 'menu_id');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /** Eager-load jumlah ulasan untuk displayRating*(). */
    public function scopeWithRatingStats(Builder $query): Builder
    {
        return $query->withCount('ratings');
    }

    /** Menu yang sudah punya ulasan pelanggan (untuk sort featured). */
    public function scopeWithCustomerRatings(Builder $query): Builder
    {
        return $query->where('rating', '>', 0)
            ->whereHas('ratings');
    }

    // ─── Rating (single entry point UI) ───────────────────────────────────────

    public function hasCustomerRatings(): bool
    {
        if ($this->ratings_count !== null) {
            return (int) $this->ratings_count > 0;
        }

        if ($this->relationLoaded('ratings')) {
            return $this->ratings->isNotEmpty();
        }

        return $this->ratings()->exists();
    }

    public function customerRatingsCount(): int
    {
        if ($this->ratings_count !== null) {
            return (int) $this->ratings_count;
        }

        if ($this->relationLoaded('ratings')) {
            return $this->ratings->count();
        }

        return (int) $this->ratings()->count();
    }

    /** Rata-rata bintang (null jika belum ada ulasan). */
    public function displayRating(): ?float
    {
        if (! $this->hasCustomerRatings()) {
            return null;
        }

        return round((float) $this->rating, 1);
    }

    public function displayRatingFormatted(int $decimals = 1): string
    {
        $rating = $this->displayRating();

        return $rating !== null ? number_format($rating, $decimals) : '–';
    }

    public function displayRatingLabel(): string
    {
        if (! $this->hasCustomerRatings()) {
            return 'Belum ada ulasan';
        }

        $count = $this->customerRatingsCount();

        return $this->displayRatingFormatted() . " ({$count} ulasan)";
    }

    // ─── Cache sync ───────────────────────────────────────────────────────────

    /**
     * Recalculate dan update cached average rating di menu_items.rating.
     * Dipanggil setiap mutasi order_item_ratings.
     */
    public function updateAverageRating(): void
    {
        $count = $this->ratings()->count();
        $avg   = $count > 0 ? ($this->ratings()->avg('rating') ?? 0) : 0;

        $this->forceFill(['rating' => round((float) $avg, 1)])->save();
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Kurangi stok menu secara atomik.
     */
    public function reduceStock(int $quantity): void
    {
        // Jangan kurangi jika unlimited (999)
        if ((int) $this->stock >= 999) {
            return;
        }

        // Gunakan decrement() agar atomik di database (mencegah race condition)
        $this->decrement('stock', $quantity);
    }

    /**
     * Tambah/Kembalikan stok menu secara atomik.
     */
    public function restoreStock(int $quantity): void
    {
        // Jangan tambah jika unlimited (999)
        if ((int) $this->stock >= 999) {
            return;
        }

        // Gunakan increment() agar atomik di database
        $this->increment('stock', $quantity);
    }

    public function displayPrice(): string
    {
        if ($this->price_label) {
            return $this->price_label;
        }

        if ((float) $this->price === 0.0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }
}
