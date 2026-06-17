<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder - Seed admin/staff users.
 *
 * Password: AdminAyamBakarin123!
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'      => 'Admin Utama',
                'full_name' => 'Admin Utama',
                'email'     => 'admin@ayambakarin.local',
                'password'  => Hash::make('AdminAyamBakarin123!'),
                'role'      => UserRole::Admin,
                'is_active' => true,
            ],
            [
                'name'      => 'Manager Toko',
                'full_name' => 'Manager Toko',
                'email'     => 'manager@ayambakarin.local',
                'password'  => Hash::make('AdminAyamBakarin123!'),
                'role'      => UserRole::Manager,
                'is_active' => true,
            ],
            [
                'name'      => 'Staff Kasir',
                'full_name' => 'Staff Kasir',
                'email'     => 'staff@ayambakarin.local',
                'password'  => Hash::make('AdminAyamBakarin123!'),
                'role'      => UserRole::Staff,
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $this->command->info('3 admin users berhasil di-seed.');
    }
}
