<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CafeTableSeeder::class,
            CategorySeeder::class,
            PaymentMethodSeeder::class,
            MenuSeeder::class,
            CashierSessionSeeder::class,
            OrderSeeder::class,
            CashTransactionSeeder::class,
            OrderDetailSeeder::class,
            OrderStatusHistorySeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
