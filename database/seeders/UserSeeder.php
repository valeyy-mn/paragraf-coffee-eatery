<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di-generate dari dump database lokal `paragraf` (tabel `users`, 4 baris).
 * ID asli dipertahankan supaya relasi foreign key tetap konsisten.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'name' => 'Admin Kasir',
                'email' => 'kasir@paragraf.local',
                'email_verified_at' => null,
                'password' => '$2y$12$xsvKapbKrK2SX2UeJ3fJwOVLbqoaxWWTP5huRqrTcjqmdsjwKvXqG',
                'remember_token' => null,
                'created_at' => '2026-11-18 18:48:59',
                'updated_at' => '2026-11-18 18:48:59',
                'username' => 'kasir',
                'role' => 'cashier',
                'is_active' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Admin Dapur',
                'email' => 'dapur@paragraf.local',
                'email_verified_at' => null,
                'password' => '$2y$12$eYviyOx9.6/ZOScpTGLUROkT8Ew0N9O0e8JCs7BMyvmnyByiOdDqS',
                'remember_token' => 'MiM9JUwQWKumebQ5HRtJuSLomKImr7eaMjxBKUnvNXCnBccHJcejf8buZRQh',
                'created_at' => '2026-11-18 18:48:59',
                'updated_at' => '2026-11-18 19:10:18',
                'username' => 'dapur',
                'role' => 'kitchen',
                'is_active' => 1,
            ],
            [
                'id' => 3,
                'name' => 'Admin Paragraf',
                'email' => 'admin@paragraf.local',
                'email_verified_at' => null,
                'password' => '$2y$12$MJcPT.s33VliIv0rsdckI.GyxMWiCxbOJlBwpsJGS8hDbqmmbK.j6',
                'remember_token' => 'OvCn1bxe1OiSxNljwGnesndasxrjHVjaX2ALUhTR5DKGNLy3X7OrjyMDeAWF',
                'created_at' => '2026-11-26 10:43:26',
                'updated_at' => '2026-11-26 10:43:26',
                'username' => 'admin',
                'role' => 'admin',
                'is_active' => 1,
            ],
            [
                'id' => 4,
                'name' => 'valen',
                'email' => 'valenmilana@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$VdJqgkmiZI88QQrR.lVp8uJbng2S8bfkU3qxRISaRRrfF8Xpwmq0y',
                'remember_token' => null,
                'created_at' => '2026-12-01 11:51:09',
                'updated_at' => '2026-12-01 11:51:09',
                'username' => 'milan',
                'role' => 'cashier',
                'is_active' => 1,
            ],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        Schema::enableForeignKeyConstraints();

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('users')->insert($chunk);
        }
    }
}
