<?php

use App\Enums\PaymentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ubah kolom payment_method di tabel orders dari string menjadi enum.
 * Nilai lama yang tidak dikenali akan di-set NULL.
 */
return new class extends Migration
{
    public function up(): void
    {
        $validValues = array_column(PaymentMethod::cases(), 'value');

        // Bersihkan nilai lama yang tidak valid sebelum mengubah tipe kolom
        DB::table('orders')
            ->whereNotNull('payment_method')
            ->whereNotIn('payment_method', $validValues)
            ->update(['payment_method' => null]);

        Schema::table('orders', function (Blueprint $table) use ($validValues) {
            $table->enum('payment_method', $validValues)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method', 50)
                ->nullable()
                ->change();
        });
    }
};
