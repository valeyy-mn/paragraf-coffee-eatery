<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'name' => 'QRIS',
                'code' => 'QRIS',
                'type' => 'online',
                'is_active' => 1,
                'created_at' => '2026-11-18 18:48:59',
                'updated_at' => '2026-11-18 18:48:59'
            ],
            [
                'id' => 2,
                'name' => 'Tunai',
                'code' => 'CASH',
                'type' => 'offline',
                'is_active' => 1,
                'created_at' => '2026-11-18 18:48:59',
                'updated_at' => '2026-11-18 18:48:59'
            ],
            [
                'id' => 3,
                'name' => 'Kartu / EDC',
                'code' => 'EDC',
                'type' => 'offline',
                'is_active' => 1,
                'created_at' => '2026-11-18 18:48:59',
                'updated_at' => '2026-11-18 18:48:59'
            ]
        ];

        // Aman dijalankan ulang: baris dengan primary/unique key yang sudah ada akan dilewati.
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('payment_methods')->insertOrIgnore($chunk);
        }

        $this->command?->info('payment_methods: ' . count($rows) . ' data diproses.');
    }
}
