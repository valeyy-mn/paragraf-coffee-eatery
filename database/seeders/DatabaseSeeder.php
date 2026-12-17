<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: tabel induk harus di-seed sebelum tabel yang
     * memiliki foreign key ke tabel tersebut.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CafeTableSeeder::class,
            CategorySeeder::class,
            PaymentMethodSeeder::class,
            MenuSeeder::class,
            CashierSessionSeeder::class,
            CashTransactionSeeder::class,
            OrderSeeder::class,
            OrderDetailSeeder::class,
            OrderStatusHistorySeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
