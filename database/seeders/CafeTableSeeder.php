<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di-generate dari dump database lokal `paragraf` (tabel `cafe_tables`, 5 baris).
 * ID asli dipertahankan supaya relasi foreign key tetap konsisten.
 */
class CafeTableSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'table_number' => 'A03',
                'qr_token' => 'C2HLX20Ny66AXRmBx5Qr0LfsAES3rKEPLil6Mr8mwtKY4gADdf57eFinPB5M7N8v',
                'status' => 'active',
                'occupancy_status' => 'NEEDS_CLEANING',
                'created_at' => '2026-11-18 20:31:50',
                'updated_at' => '2026-12-10 17:20:56',
            ],
            [
                'id' => 2,
                'table_number' => 'A02',
                'qr_token' => 'PjPSapSesWEzEcAeFVc7fy3u3qyru1UwUMCXCuHRVcRymzKZptsJEa9PTZbbsuKE',
                'status' => 'active',
                'occupancy_status' => 'AVAILABLE',
                'created_at' => '2026-11-18 20:32:27',
                'updated_at' => '2026-12-10 17:20:00',
            ],
            [
                'id' => 4,
                'table_number' => 'A01',
                'qr_token' => 'naFymIrOsiNVKYZDQkJ0CNWYsnnxtP7zwPcBuMrktacCkbyND2TK1Zli9ZieE4qW',
                'status' => 'active',
                'occupancy_status' => 'OCCUPIED',
                'created_at' => '2026-11-19 00:00:44',
                'updated_at' => '2026-12-16 17:44:15',
            ],
            [
                'id' => 5,
                'table_number' => 'A04',
                'qr_token' => 'qRb0q0S6AINLYnC3frR8QTqVsQrIGqjZgG5jis2uOewJkHoVHTdMEfEKZHd1syR0',
                'status' => 'active',
                'occupancy_status' => 'AVAILABLE',
                'created_at' => '2026-11-26 00:53:42',
                'updated_at' => '2026-11-26 00:53:42',
            ],
            [
                'id' => 6,
                'table_number' => 'A05',
                'qr_token' => 'D5BvfadQLp1Zw3M2DwkudLzOkCedkoU5fz7pLIU8ablQYJvdcJOZQKLB6oag332Q',
                'status' => 'active',
                'occupancy_status' => 'AVAILABLE',
                'created_at' => '2026-11-26 00:53:55',
                'updated_at' => '2026-11-26 00:53:55',
            ],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('cafe_tables')->truncate();
        Schema::enableForeignKeyConstraints();

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('cafe_tables')->insert($chunk);
        }
    }
}
