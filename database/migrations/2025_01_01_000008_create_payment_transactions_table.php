<?php

use App\Enums\FraudStatus;
use App\Enums\TransactionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create payment_transactions table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Identifiers dari Midtrans
            $table->string('midtrans_transaction_id', 255)->nullable();
            $table->string('midtrans_order_id', 255)->nullable();

            $table->foreignId('payment_method_id')
                ->nullable()
                ->constrained('payment_methods')
                ->nullOnDelete();

            $table->decimal('gross_amount', 12, 2);

            // Enum transaction_status dari Midtrans
            $table->enum('transaction_status', array_column(TransactionStatus::cases(), 'value'))
                ->nullable();

            // Enum fraud_status dari Midtrans fraud detection
            $table->enum('fraud_status', array_column(FraudStatus::cases(), 'value'))
                ->nullable();

            // Tipe pembayaran: credit_card, bank_transfer, gopay, ovo, dll.
            $table->string('payment_type', 50)->nullable();

            $table->string('merchant_id', 100)->nullable();

            // Full response JSON dari Midtrans untuk audit trail
            $table->json('gateway_response')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
