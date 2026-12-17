<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di-generate dari dump database lokal `paragraf` (tabel `cash_transactions`, 3 baris).
 * ID asli dipertahankan supaya relasi foreign key tetap konsisten.
 */
class CashTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'cashier_session_id' => 1,
                'user_id' => 1,
                'type' => 'OUT',
                'category' => 'Operasional',
                'description' => 'beli token listrik',
                'amount' => '100000.00',
                'payment_type' => 'CASH',
                'proof_path' => null,
                'created_at' => '2026-12-01 10:43:35',
                'updated_at' => '2026-12-01 10:43:35',
            ],
            [
                'id' => 2,
                'cashier_session_id' => 2,
                'user_id' => 1,
                'type' => 'OUT',
                'category' => 'Penambahan Kas',
                'description' => 'beli es batu',
                'amount' => '10000.00',
                'payment_type' => 'CASH',
                'proof_path' => 'cash-transactions/MicsZC1Hg5kGRRl7PtSQ4PMs2tomNYcyt3pVBwLh.jpg',
                'created_at' => '2026-12-01 10:47:26',
                'updated_at' => '2026-12-01 10:47:26',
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
                'updated_at' => '2026-12-02 00:18:21',
            ],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('cash_transactions')->truncate();
        Schema::enableForeignKeyConstraints();

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('cash_transactions')->insert($chunk);
        }
    }
}
