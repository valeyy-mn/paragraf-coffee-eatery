<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'cashier_session_id' => 1,
                'user_id' => 2,
                'type' => 'OUT',
                'category' => 'Operasional',
                'description' => 'beli token listrik',
                'amount' => '100000.00',
                'payment_type' => 'CASH',
                'proof_path' => null,
                'created_at' => '2026-12-01 10:43:35',
                'updated_at' => '2026-12-01 10:43:35'
            ],
            [
                'id' => 2,
                'cashier_session_id' => 2,
                'user_id' => 2,
                'type' => 'OUT',
                'category' => 'Penambahan Kas',
                'description' => 'beli es batu',
                'amount' => '10000.00',
                'payment_type' => 'CASH',
                'proof_path' => 'cash-transactions/MicsZC1Hg5kGRRl7PtSQ4PMs2tomNYcyt3pVBwLh.jpg',
                'created_at' => '2026-12-01 10:47:26',
                'updated_at' => '2026-12-01 10:47:26'
            ],
            [
                'id' => 3,
                'cashier_session_id' => 5,
                'user_id' => 4,
                'type' => 'OUT',
                'category' => 'Operasional',
                'description' => 'beli token listrik',
                'amount' => '200000.00',
                'payment_type' => 'CASH',
                'proof_path' => null,
                'created_at' => '2026-12-02 00:18:21',
                'updated_at' => '2026-12-02 00:18:21'
            ]
        ];

        // Aman dijalankan ulang: baris dengan primary/unique key yang sudah ada akan dilewati.
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('cash_transactions')->insertOrIgnore($chunk);
        }

        $this->command?->info('cash_transactions: ' . count($rows) . ' data diproses.');
    }
}
