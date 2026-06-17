<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create orders table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('table_id')
                ->constrained('restaurant_tables')
                ->cascadeOnDelete();

            $table->string('customer_name', 255)->nullable();
            $table->string('customer_phone', 20)->nullable();
            $table->string('customer_email', 255)->nullable();

            // Enum status workflow: confirmed → preparing → completed
            $table->enum('status', array_column(OrderStatus::cases(), 'value'))
                ->default(OrderStatus::Confirmed->value);

            $table->decimal('total_amount', 12, 2)->default(0);

            // Enum payment_status: unpaid, paid, refunded
            $table->enum('payment_status', array_column(PaymentStatus::cases(), 'value'))
                ->default(PaymentStatus::Unpaid->value);

            // Metode pembayaran: qris, cash, va
            $table->enum('payment_method', array_column(PaymentMethod::cases(), 'value'))
                ->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
