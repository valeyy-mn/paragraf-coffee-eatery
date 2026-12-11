<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\Order;
use App\Models\OrderStatusHistory;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| Otomatis membatalkan pembayaran pelanggan yang kedaluwarsa
|--------------------------------------------------------------------------
| Batas waktu dihitung 5 menit sejak record pembayaran dibuat (yaitu setelah
| pelanggan memilih QRIS atau CASH). Pembayaran yang sudah PAID tidak disentuh.
*/
Schedule::call(function () {
    $expiredPayments = Payment::with('order')
        ->where('payment_status', 'PENDING')
        ->where('created_at', '<=', now()->subMinutes(5))
        ->whereHas('paymentMethod', function ($query) {
            $query->whereIn('code', ['QRIS', 'CASH']);
        })
        ->get();

    foreach ($expiredPayments as $candidate) {
        DB::transaction(function () use ($candidate) {
            $payment = Payment::whereKey($candidate->id)
                ->lockForUpdate()
                ->first();

            if (!$payment || $payment->payment_status !== 'PENDING'
                || $payment->created_at->gt(now()->subMinutes(5))) {
                return;
            }

            $order = Order::whereKey($payment->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order || $order->order_status !== 'WAITING_PAYMENT') {
                return;
            }

            $payment->update([
                'payment_status' => 'EXPIRED',
                'midtrans_transaction_status' => $payment->paymentMethod?->code === 'QRIS'
                    ? 'expire'
                    : $payment->midtrans_transaction_status,
            ]);

            $order->update(['order_status' => 'CANCELLED']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
            ]);
        });
    }
})->name('expire-unpaid-customer-orders')
  ->everyMinute()
  ->withoutOverlapping();
