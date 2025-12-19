<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin account
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'kode_user' => 'USR001',
                'name' => 'Admin Utama',
                'phone' => '081234567890',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('12345678'),
            ]
        );

        // Create Kasir account
        User::updateOrCreate(
            ['email' => 'kasir@gmail.com'],
            [
                'kode_user' => 'USR002',
                'name' => 'Kasir',
                'phone' => '081234567891',
                'role' => 'kasir',
                'is_active' => true,
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
