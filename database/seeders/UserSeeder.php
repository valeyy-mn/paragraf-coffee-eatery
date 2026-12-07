<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin / Owner (ganti password setelah login pertama)
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Paragraf',
                'email' => 'admin@paragraf.local',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Akun Kasir
        User::firstOrCreate(
            ['username' => 'kasir'],
            [
                'name' => 'Admin Kasir',
                'email' => 'kasir@paragraf.local',
                'password' => Hash::make('Kasir123!'),
                'role' => 'cashier',
                'is_active' => true,
            ]
        );

        // Akun Dapur
        User::firstOrCreate(
            ['username' => 'dapur'],
            [
                'name' => 'Admin Dapur',
                'email' => 'dapur@paragraf.local',
                'password' => Hash::make('Dapur123!'),
                'role' => 'kitchen',
                'is_active' => true,
            ]
        );
    }
}
