<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hosting sudah memiliki Admin, Kasir, dan Dapur.
        // Jangan ubah atau hapus akun yang sudah ada.
        // Hanya tambahkan akun Valen jika belum terdaftar.
        $row = [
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
        ];

        DB::table('users')->insertOrIgnore([$row]);

        $this->command?->info('users: akun Valen diproses tanpa mengubah akun hosting.');
    }
}
