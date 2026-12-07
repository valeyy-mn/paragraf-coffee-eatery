<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $notification = $request->all();

        Log::info('Midtrans notification received', [
            'order_id' => $notification['order_id'] ?? null,
            'transaction_status' => $notification['transaction_status'] ?? null,
        ]);

        // Pastikan data wajib tersedia.
        $required = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
        ];

        foreach ($required as $field) {
            if (empty($notification[$field])) {
                return response()->json([
                    'message' => 'Invalid notification payload.',
                ], 400);
            }
        }

        // Verifikasi signature menggunakan Signature Secret Key.
        $signatureSecret = config('services.midtrans.signature_key');

        if (!$signatureSecret) {
            Log::error('Midtrans Signature Secret Key is not configured.');

            return response()->json([
                'message' => 'Webhook configuration error.',
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $notification['order_id']
            . $notification['status_code']
            . $notification['gross_amount']
            . $signatureSecret
        );

        if (!hash_equals(
            $expectedSignature,
            (string) $notification['signature_key']
        )) {
            Log::warning('Invalid Midtrans notification signature.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Invalid signature.',
            ], 403);
        }

        // Cari pesanan berdasarkan order_code Midtrans.
        $order = Order::where(
            'order_code',
            $notification['order_id']
        )->first();

        if (!$order) {
            Log::warning('Midtrans notification order not found.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        $payment = Payment::with('paymentMethod')
            ->where('order_id', $order->id)
            ->whereHas('paymentMethod', function ($query) {
                $query->where('code', 'QRIS');
            })
            ->latest('id')
            ->first();

        if (!$payment) {
            return response()->json([
                'message' => 'QRIS payment not found.',
            ], 404);
        }

        // Pastikan nominal notifikasi sama dengan tagihan.
        if (
            (int) round((float) $notification['gross_amount'])
            !== (int) round((float) $payment->amount)
        ) {
            Log::warning('Midtrans gross amount mismatch.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Payment amount mismatch.',
            ], 422);
        }

        // Status transaksi dari Midtrans.
        $transactionStatus = strtolower(
            (string) $notification['transaction_status']
        );

        $fraudStatus = strtolower(
            (string) ($notification['fraud_status'] ?? '')
        );

        $newPaymentStatus = match ($transactionStatus) {
            'settlement' => 'PAID',
            'capture' => $fraudStatus === 'accept' ? 'PAID' : 'PENDING',
            'pending' => 'PENDING',
            'expire' => 'EXPIRED',
            'cancel', 'deny' => 'FAILED',
            default => null,
        };

        // Status yang tidak dikenal tidak mengubah database.
        if (!$newPaymentStatus) {
            return response()->json([
                'message' => 'Notification status ignored.',
            ]);
        }

        // Jangan menurunkan status pembayaran yang sudah berhasil.
        if ($payment->payment_status === 'PAID') {
            return response()->json([
                'message' => 'Payment already processed.',
            ]);
        }

        // Status pembayaran berhasil harus memiliki status code 200.
        if (
            $newPaymentStatus === 'PAID'
            && (
                (string) $notification['status_code'] !== '200'
                || ($fraudStatus !== '' && $fraudStatus !== 'accept')
            )
        ) {
            return response()->json([
                'message' => 'Payment is not accepted.',
            ], 422);
        }

        DB::transaction(function () use (
            $order,
            $payment,
            $notification,
            $newPaymentStatus,
            $transactionStatus
        ) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cegah pemrosesan notifikasi ganda.
            if ($lockedPayment->payment_status === 'PAID') {
                return;
            }

            $lockedPayment->payment_status = $newPaymentStatus;
            $lockedPayment->transaction_reference =
                $notification['transaction_id']
                ?? $lockedPayment->transaction_reference;

            $lockedPayment->midtrans_transaction_id =
                $notification['transaction_id']
                ?? $lockedPayment->midtrans_transaction_id;

            $lockedPayment->midtrans_transaction_status =
                $transactionStatus;

            if ($newPaymentStatus === 'PAID') {
                $lockedPayment->paid_at = now();
            }

            $lockedPayment->save();

            // Pesanan hanya masuk antrean setelah pembayaran berhasil.
            if (
                $newPaymentStatus === 'PAID'
                && $lockedOrder->order_status === 'WAITING_PAYMENT'
            ) {
                $lockedOrder->order_status = 'QUEUED';
                $lockedOrder->save();

                OrderStatusHistory::create([
                    'order_id' => $lockedOrder->id,
                    'user_id' => null,
                    'status' => 'QUEUED',
                    'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                ]);
            }
        });

        Log::info('Midtrans notification processed.', [
            'order_id' => $notification['order_id'],
            'payment_status' => $newPaymentStatus,
        ]);

        return response()->json([
            'message' => 'Notification processed successfully.',
        ], 200);
    }
}
