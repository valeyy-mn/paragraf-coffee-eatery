<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di-generate dari dump database lokal `paragraf` (tabel `cashier_sessions`, 7 baris).
 * ID asli dipertahankan supaya relasi foreign key tetap konsisten.
 */
class CashierSessionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'user_id' => 1,
                'opening_cash' => '50000.00',
                'opened_at' => '2026-12-01 10:42:15',
                'closing_cash' => '100000.00',
                'closing_qris_actual' => null,
                'closing_edc_actual' => null,
                'expected_cash' => '-50000.00',
                'cash_difference' => '150000.00',
                'qris_difference' => null,
                'edc_difference' => null,
                'closed_at' => '2026-12-01 10:45:26',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-01 10:42:15',
                'updated_at' => '2026-12-01 10:45:26',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'opening_cash' => '100000.00',
                'opened_at' => '2026-12-01 10:46:09',
                'closing_cash' => '120000.00',
                'closing_qris_actual' => '125000.00',
                'closing_edc_actual' => '10000.00',
                'expected_cash' => '120000.00',
                'cash_difference' => '0.00',
                'qris_difference' => '0.00',
                'edc_difference' => '10000.00',
                'closed_at' => '2026-12-01 11:11:47',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-01 10:46:09',
                'updated_at' => '2026-12-01 11:11:47',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'opening_cash' => '10000.00',
                'opened_at' => '2026-12-01 11:13:35',
                'closing_cash' => '68000.00',
                'closing_qris_actual' => '80000.00',
                'closing_edc_actual' => '0.00',
                'expected_cash' => '78000.00',
                'cash_difference' => '-10000.00',
                'qris_difference' => '0.00',
                'edc_difference' => '0.00',
                'closed_at' => '2026-12-01 11:48:47',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-01 11:13:35',
                'updated_at' => '2026-12-01 11:48:47',
            ],
            [
                'id' => 4,
                'user_id' => 1,
                'opening_cash' => '100000.00',
                'opened_at' => '2026-12-01 22:53:06',
                'closing_cash' => '125000.00',
                'closing_qris_actual' => '0.00',
                'closing_edc_actual' => '0.00',
                'expected_cash' => '125000.00',
                'cash_difference' => '0.00',
                'qris_difference' => '0.00',
                'edc_difference' => '0.00',
                'closed_at' => '2026-12-01 23:19:01',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-01 22:53:06',
                'updated_at' => '2026-12-01 23:19:01',
            ],
            [
                'id' => 5,
                'user_id' => 4,
                'opening_cash' => '100000.00',
                'opened_at' => '2026-12-02 00:17:19',
                'closing_cash' => '100000.00',
                'closing_qris_actual' => '25000.00',
                'closing_edc_actual' => '0.00',
                'expected_cash' => '-100000.00',
                'cash_difference' => '200000.00',
                'qris_difference' => '0.00',
                'edc_difference' => '0.00',
                'closed_at' => '2026-12-10 21:11:21',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-02 00:17:19',
                'updated_at' => '2026-12-10 21:11:21',
            ],
            [
                'id' => 6,
                'user_id' => 4,
                'opening_cash' => '100000.00',
                'opened_at' => '2026-12-13 20:44:29',
                'closing_cash' => '100000.00',
                'closing_qris_actual' => '0.00',
                'closing_edc_actual' => '0.00',
                'expected_cash' => '100000.00',
                'cash_difference' => '0.00',
                'qris_difference' => '0.00',
                'edc_difference' => '0.00',
                'closed_at' => '2026-12-13 20:45:09',
                'status' => 'CLOSED',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-13 20:44:29',
                'updated_at' => '2026-12-13 20:45:09',
            ],
            [
                'id' => 7,
                'user_id' => 1,
                'opening_cash' => '100000.00',
                'opened_at' => '2026-12-16 17:20:46',
                'closing_cash' => null,
                'closing_qris_actual' => null,
                'closing_edc_actual' => null,
                'expected_cash' => null,
                'cash_difference' => null,
                'qris_difference' => null,
                'edc_difference' => null,
                'closed_at' => null,
                'status' => 'OPEN',
                'opening_notes' => null,
                'closing_notes' => null,
                'created_at' => '2026-12-16 17:20:46',
                'updated_at' => '2026-12-16 17:20:46',
            ],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('cashier_sessions')->truncate();
        Schema::enableForeignKeyConstraints();

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('cashier_sessions')->insert($chunk);
        }
    }
}
