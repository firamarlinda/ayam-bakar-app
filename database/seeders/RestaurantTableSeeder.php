<?php

namespace Database\Seeders;

use App\Enums\TableStatus;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

/**
 * RestaurantTableSeeder - Seed 15 restaurant tables.
 */
class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['table_number' => 1,  'status' => TableStatus::Available],
            ['table_number' => 2,  'status' => TableStatus::Available],
            ['table_number' => 3,  'status' => TableStatus::Available],
            ['table_number' => 4,  'status' => TableStatus::Available],
            ['table_number' => 5,  'status' => TableStatus::Available],
            ['table_number' => 6,  'status' => TableStatus::Available],
            ['table_number' => 7,  'status' => TableStatus::Available],
            ['table_number' => 8,  'status' => TableStatus::Available],
            ['table_number' => 9,  'status' => TableStatus::Available],
            ['table_number' => 10, 'status' => TableStatus::Available],
            ['table_number' => 11, 'status' => TableStatus::Available],
            ['table_number' => 12, 'status' => TableStatus::Available],
            ['table_number' => 13, 'status' => TableStatus::Available],
            ['table_number' => 14, 'status' => TableStatus::Available],
            ['table_number' => 15, 'status' => TableStatus::Available],
        ];

        foreach ($tables as $table) {
            RestaurantTable::firstOrCreate(
                ['table_number' => $table['table_number']],
                $table
            );
        }

        $this->command->info('15 meja restoran berhasil di-seed.');
    }
}
