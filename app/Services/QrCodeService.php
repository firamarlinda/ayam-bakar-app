<?php

namespace App\Services;

use App\Models\RestaurantTable;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * QrCodeService - Generate dan simpan QR code untuk meja restoran.
 */
class QrCodeService
{
    public function __construct(
        private readonly TableQrSignatureService $tableQrSignature,
    ) {}

    /**
     * Generate QR code untuk satu meja dan simpan ke storage.
     *
     * @return string Path relatif yang tersimpan (contoh: "qr/table-1.svg")
     */
    public function generateForTable(RestaurantTable $table): string
    {
        $orderUrl = $this->tableQrSignature->orderUrl($table);

        $svg = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->errorCorrection('M')
            ->generate($orderUrl);

        $path = 'qr/table-' . $table->table_number . '.svg';
        Storage::disk('public')->put($path, $svg);

        $table->update(['qr_code_url' => $path]);

        return $path;
    }

    /**
     * @return array<int, array{table_number: int, qr_path: string, order_url: string}>
     */
    public function generateForAllTables(): array
    {
        $tables  = RestaurantTable::orderBy('table_number')->get();
        $results = [];

        foreach ($tables as $table) {
            $path      = $this->generateForTable($table);
            $results[] = [
                'table_number' => $table->table_number,
                'qr_path'      => $path,
                'order_url'    => $this->tableQrSignature->orderUrl($table),
                'qr_url'       => Storage::disk('public')->url($path),
            ];
        }

        return $results;
    }

    public function deleteForTable(RestaurantTable $table): void
    {
        $path = 'qr/table-' . $table->table_number . '.svg';

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $table->update(['qr_code_url' => null]);
    }

    public function getOrGenerateUrl(RestaurantTable $table): string
    {
        $path = 'qr/table-' . $table->table_number . '.svg';

        if (! Storage::disk('public')->exists($path)) {
            $this->generateForTable($table);
        }

        return Storage::disk('public')->url($path);
    }
}
