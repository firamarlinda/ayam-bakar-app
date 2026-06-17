<?php

use App\Enums\MenuCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create menu_items table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->text('short_desc')->nullable();
            $table->text('full_desc')->nullable();
            $table->text('tagline')->nullable();
            $table->decimal('price', 10, 2);

            // Enum category: main, sides, drinks, bundles
            $table->enum('category', array_column(MenuCategory::cases(), 'value'));

            // Cache rata-rata dari order_item_ratings (0 = belum ada ulasan)
            $table->decimal('rating', 3, 1)->default(0);

            $table->string('image', 500)->nullable();

            // Ingredients sebagai JSON array
            $table->json('ingredients')->nullable();

            // 999 = unlimited stock
            $table->integer('stock')->default(999);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
