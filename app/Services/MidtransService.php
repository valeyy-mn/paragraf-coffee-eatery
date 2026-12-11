<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    /**
     * Mengatur konfigurasi Midtrans.
     */
    public function configure(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');

        Config::$isProduction = config(
            'services.midtrans.is_production',
            false
        );

        Config::$isSanitized = config(
            'services.midtrans.is_sanitized',
            true
        );

        Config::$is3ds = config(
            'services.midtrans.is_3ds',
            true
        );
    }

    /**
     * Membuat transaksi pembayaran Midtrans dengan masa berlaku 5 menit.
     */
    public function createSnapToken(Order $order): string
    {
        $this->configure();

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) $order->total,
            ],

            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone' => $order->customer_whatsapp,
            ],

            'enabled_payments' => [
                'other_qris',
            ],

            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 5,
            ],
        ];

        return Snap::getSnapToken($params);
    }
}
