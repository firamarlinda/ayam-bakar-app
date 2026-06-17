<?php

use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;

/**
 * Reset rating dummy seed → 0 untuk menu tanpa ulasan.
 * Kolom menu_items.rating hanya cache dari order_item_ratings.
 */
return new class extends Migration
{
    public function up(): void
    {
        MenuItem::query()
            ->whereDoesntHave('ratings')
            ->update(['rating' => 0]);

        MenuItem::query()
            ->whereHas('ratings')
            ->each(fn (MenuItem $item) => $item->updateAverageRating());
    }

    public function down(): void
    {
        // Tidak restore angka dummy seed.
    }
};
