<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create order_items table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('menu_id')
                ->constrained('menu_items')
                ->restrictOnDelete();

            $table->integer('quantity')->default(1);

            // Harga dikunci saat order dibuat — tidak terpengaruh perubahan harga menu
            $table->decimal('price_at_order', 10, 2);

            $table->text('special_notes')->nullable();

            // Hanya created_at, tidak ada updated_at (order items immutable)
            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
