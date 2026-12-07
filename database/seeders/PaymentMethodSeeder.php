<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'QRIS',
                'code' => 'QRIS',
                'type' => 'online',
                'is_active' => true,
            ],
            [
                'name' => 'Tunai',
                'code' => 'CASH',
                'type' => 'offline',
                'is_active' => true,
            ],
            [
                'name' => 'Kartu / EDC',
                'code' => 'EDC',
                'type' => 'offline',
                'is_active' => true,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
