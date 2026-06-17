<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * price_label : Override label harga (contoh: "Gratis (Include Ayam)")
 *
 * savings     : Info penghematan untuk bundle (contoh: "Hemat Rp 3.000")
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('price_label', 100)->nullable()->after('price');
            $table->string('savings', 100)->nullable()->after('price_label');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['price_label', 'savings']);
        });
    }
};
