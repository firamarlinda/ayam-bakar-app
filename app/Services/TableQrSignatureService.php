<?php

namespace App\Services;

use App\Models\RestaurantTable;

/**
 * Tanda tangan HMAC untuk URL pemesanan per meja (cegah tebak ?table=N).
 */
class TableQrSignatureService
{
    public function sign(int $tableNumber): string
    {
        return hash_hmac('sha256', (string) $tableNumber, $this->signingKey());
    }

    public function verify(int $tableNumber, string $signature): bool
    {
        if ($signature === '' || $tableNumber < 1) {
            return false;
        }

        return hash_equals($this->sign($tableNumber), $signature);
    }

    /**
     * URL entry point customer setelah scan QR (route home + query signed).
     */
    public function orderUrl(RestaurantTable|int $table): string
    {
        $tableNumber = $table instanceof RestaurantTable
            ? $table->table_number
            : $table;

        return route('home', [
            'table' => $tableNumber,
            'sig'   => $this->sign($tableNumber),
        ]);
    }

    private function signingKey(): string
    {
        $key = (string) config('app.key');

        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);

            return $decoded !== false ? $decoded : $key;
        }

        return $key;
    }
}
