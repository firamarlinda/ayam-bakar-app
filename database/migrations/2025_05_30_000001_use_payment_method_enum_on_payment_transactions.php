<?php

use App\Enums\PaymentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ganti payment_method_id (FK ke payment_methods) dengan kolom enum payment_method.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->enum('payment_method', array_column(PaymentMethod::cases(), 'value'))
                ->nullable()
                ->after('midtrans_order_id');
        });

        $valid = array_column(PaymentMethod::cases(), 'value');

        if (Schema::hasTable('payment_methods')) {
            $methodCodes = DB::table('payment_methods')->pluck('code', 'id');

            DB::table('payment_transactions')
                ->whereNotNull('payment_method_id')
                ->orderBy('id')
                ->chunkById(100, function ($rows) use ($methodCodes, $valid) {
                    foreach ($rows as $trx) {
                        $code = $methodCodes[$trx->payment_method_id] ?? null;
                        $enum = in_array($code, $valid, true)
                            ? $code
                            : ($code === 'cash' ? PaymentMethod::Cash->value : null);

                        if ($enum) {
                            DB::table('payment_transactions')
                                ->where('id', $trx->id)
                                ->update(['payment_method' => $enum]);
                        }
                    }
                });
        }

        DB::table('payment_transactions')
            ->whereNull('payment_method')
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($valid) {
                foreach ($rows as $trx) {
                    $orderMethod = DB::table('orders')
                        ->where('id', $trx->order_id)
                        ->value('payment_method');

                    if ($orderMethod && in_array($orderMethod, $valid, true)) {
                        DB::table('payment_transactions')
                            ->where('id', $trx->id)
                            ->update(['payment_method' => $orderMethod]);
                    }
                }
            });

        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn('payment_method_id');
        });

        Schema::dropIfExists('payment_methods');
    }

    public function down(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreignId('payment_method_id')
                ->nullable()
                ->after('midtrans_order_id')
                ->constrained('payment_methods')
                ->nullOnDelete();
            $table->dropColumn('payment_method');
        });
    }
};
