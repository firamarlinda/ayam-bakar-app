<?php

namespace App\Models;

use App\Enums\TableStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * RestaurantTable model (Meja restoran).
 *
 * Nama model RestaurantTable untuk menghindari konflik dengan
 * Blueprint::table() dan keyword SQL "tables".
 * DB table name: restaurant_tables
 */
class RestaurantTable extends Model
{
    use SoftDeletes;

    protected $table = 'restaurant_tables';

    protected $fillable = [
        'table_number',
        'status',
        'qr_code_url',
    ];

    protected function casts(): array
    {
        return [
            'table_number' => 'integer',
            'status'       => TableStatus::class,   // cast ke PHP Enum
        ];
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Selalu return URL yang benar untuk qr_code_url.
     *
     * Backward-compatible: data lama menyimpan absolute URL (http://...),
     * data baru menyimpan path relatif (qr/table-1.svg).
     * Accessor ini normalise keduanya ke URL yang benar saat runtime.
     */
    protected function qrCodeUrl(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if (! $value) {
                    return null;
                }

                // Jika sudah absolute URL (data lama), ekstrak path relatifnya
                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    // Ambil path setelah "/storage/"
                    $pos = strpos($value, '/storage/');
                    if ($pos !== false) {
                        $relativePath = substr($value, $pos + strlen('/storage/'));
                        return Storage::disk('public')->url($relativePath);
                    }
                    return $value;
                }

                // Path relatif (data baru) — Pastikan selalu diawali dengan /storage/
                $relativePath = ltrim($value, '/');
                if (! str_starts_with($relativePath, 'storage/')) {
                    $relativePath = 'storage/' . $relativePath;
                }

                return '/' . $relativePath;
            },
        );
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isAvailable(): bool
    {
        return $this->status === TableStatus::Available;
    }

    public function markOccupied(): bool
    {
        return $this->update(['status' => TableStatus::Occupied]);
    }

    public function markAvailable(): bool
    {
        return $this->update(['status' => TableStatus::Available]);
    }
}
