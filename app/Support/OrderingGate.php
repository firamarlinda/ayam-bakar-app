<?php

namespace App\Support;

use App\Models\RestaurantTable;

final class OrderingGate
{
    public static function isEnabled(): bool
    {
        return (bool) config('ordering.qr_gate_enabled', true);
    }

    public static function defaultTable(): ?RestaurantTable
    {
        $number = (int) config('ordering.dev_default_table_number', 1);

        return RestaurantTable::where('table_number', $number)->first()
            ?? RestaurantTable::orderBy('table_number')->first();
    }

    /**
     * Simpan meja aktif — hanya ID, bukan model (hindari array setelah unserialize session).
     */
    public static function rememberTable(RestaurantTable $table, bool $verified = true): void
    {
        session([
            'table_id'         => $table->id,
            'table_verified'   => $verified,
        ]);

        session()->forget('table');
    }

    public static function hasTableInSession(): bool
    {
        return session('table_id') !== null || session('table') !== null;
    }

    public static function isTableVerified(): bool
    {
        return (bool) session('table_verified') && self::sessionTable() !== null;
    }

    /**
     * Ambil meja dari session (fresh dari DB).
     */
    public static function sessionTable(): ?RestaurantTable
    {
        if ($id = session('table_id')) {
            return RestaurantTable::find($id);
        }

        // Legacy: session lama yang masih simpan model/array
        $legacy = session('table');

        if ($legacy instanceof RestaurantTable) {
            self::rememberTable($legacy, (bool) session('table_verified'));

            return $legacy;
        }

        if (is_array($legacy) && isset($legacy['id'])) {
            $table = RestaurantTable::find($legacy['id']);

            if ($table) {
                self::rememberTable($table, (bool) session('table_verified'));
            }

            return $table;
        }

        return null;
    }
}
