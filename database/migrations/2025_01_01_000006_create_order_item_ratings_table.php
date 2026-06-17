<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create order_item_ratings table.
 
 * Constraints:
 *   - UNIQUE(order_item_id) — hanya 1 rating per order item
 *   - rating: 1–5 (unsignedTinyInteger + CHECK via model validation)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_ratings', function (Blueprint $table) {
            $table->id();

            // 1:1 dengan order_items (UNIQUE constraint)
            $table->foreignId('order_item_id')
                ->unique()
                ->constrained('order_items')
                ->cascadeOnDelete();

            // Denormalized FKs untuk efisiensi query
            $table->foreignId('menu_id')
                ->constrained('menu_items')
                ->restrictOnDelete();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Rating 1–5 bintang
            $table->unsignedTinyInteger('rating');

            $table->text('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_ratings');
    }
};
