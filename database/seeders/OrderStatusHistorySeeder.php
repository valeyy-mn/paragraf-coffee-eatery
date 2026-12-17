<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusHistorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'order_id' => 1,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-24 20:50:28'
            ],
            [
                'id' => 2,
                'order_id' => 2,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-24 21:07:41'
            ],
            [
                'id' => 3,
                'order_id' => 3,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-24 21:36:06'
            ],
            [
                'id' => 4,
                'order_id' => 4,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-25 01:02:56'
            ],
            [
                'id' => 5,
                'order_id' => 5,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-25 22:56:26'
            ],
            [
                'id' => 6,
                'order_id' => 6,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-26 00:43:33'
            ],
            [
                'id' => 7,
                'order_id' => 7,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-26 00:55:47'
            ],
            [
                'id' => 8,
                'order_id' => 8,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-11-26 06:23:36'
            ],
            [
                'id' => 9,
                'order_id' => 1,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-11-26 10:46:22'
            ],
            [
                'id' => 10,
                'order_id' => 6,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-11-26 10:46:56'
            ],
            [
                'id' => 11,
                'order_id' => 5,
                'user_id' => 1,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Kasir menolak bukti QRIS: salah',
                'created_at' => '2026-11-26 10:47:18'
            ],
            [
                'id' => 12,
                'order_id' => 1,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-11-26 10:48:26'
            ],
            [
                'id' => 13,
                'order_id' => 1,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-11-26 10:49:24'
            ],
            [
                'id' => 14,
                'order_id' => 6,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-11-26 10:49:35'
            ],
            [
                'id' => 15,
                'order_id' => 6,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-11-26 10:49:37'
            ],
            [
                'id' => 16,
                'order_id' => 7,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-11-26 11:06:57'
            ],
            [
                'id' => 17,
                'order_id' => 7,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-11-26 11:09:17'
            ],
            [
                'id' => 18,
                'order_id' => 9,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-12-01 10:48:56'
            ],
            [
                'id' => 19,
                'order_id' => 9,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 10:49:21'
            ],
            [
                'id' => 20,
                'order_id' => 9,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 10:50:07'
            ],
            [
                'id' => 21,
                'order_id' => 7,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 10:50:33'
            ],
            [
                'id' => 22,
                'order_id' => 9,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 10:50:40'
            ],
            [
                'id' => 23,
                'order_id' => 10,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-12-01 10:53:44'
            ],
            [
                'id' => 24,
                'order_id' => 10,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 10:54:06'
            ],
            [
                'id' => 25,
                'order_id' => 10,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 10:54:28'
            ],
            [
                'id' => 26,
                'order_id' => 10,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 10:54:42'
            ],
            [
                'id' => 27,
                'order_id' => 8,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 11:13:47'
            ],
            [
                'id' => 28,
                'order_id' => 8,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 11:44:20'
            ],
            [
                'id' => 29,
                'order_id' => 8,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 11:44:25'
            ],
            [
                'id' => 30,
                'order_id' => 11,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-12-01 11:46:04'
            ],
            [
                'id' => 31,
                'order_id' => 11,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 11:46:22'
            ],
            [
                'id' => 32,
                'order_id' => 4,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 11:46:37'
            ],
            [
                'id' => 33,
                'order_id' => 5,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 11:47:17'
            ],
            [
                'id' => 34,
                'order_id' => 11,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 11:47:33'
            ],
            [
                'id' => 35,
                'order_id' => 11,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 11:47:54'
            ],
            [
                'id' => 36,
                'order_id' => 12,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-12-01 22:55:03'
            ],
            [
                'id' => 37,
                'order_id' => 12,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-01 22:55:19'
            ],
            [
                'id' => 38,
                'order_id' => 12,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 23:24:03'
            ],
            [
                'id' => 39,
                'order_id' => 12,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 23:24:10'
            ],
            [
                'id' => 40,
                'order_id' => 5,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 23:31:54'
            ],
            [
                'id' => 41,
                'order_id' => 5,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-01 23:32:00'
            ],
            [
                'id' => 42,
                'order_id' => 13,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran.',
                'created_at' => '2026-12-02 00:32:25'
            ],
            [
                'id' => 43,
                'order_id' => 13,
                'user_id' => 4,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-02 00:32:38'
            ],
            [
                'id' => 44,
                'order_id' => 13,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-02 00:32:57'
            ],
            [
                'id' => 45,
                'order_id' => 13,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-02 00:33:26'
            ],
            [
                'id' => 46,
                'order_id' => 14,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-06 08:35:00'
            ],
            [
                'id' => 47,
                'order_id' => 15,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-06 10:05:06'
            ],
            [
                'id' => 48,
                'order_id' => 15,
                'user_id' => null,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                'created_at' => '2026-12-06 10:05:54'
            ],
            [
                'id' => 49,
                'order_id' => 15,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-06 10:07:07'
            ],
            [
                'id' => 50,
                'order_id' => 15,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-06 10:07:11'
            ],
            [
                'id' => 51,
                'order_id' => 16,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-06 18:45:55'
            ],
            [
                'id' => 52,
                'order_id' => 16,
                'user_id' => null,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                'created_at' => '2026-12-06 18:49:09'
            ],
            [
                'id' => 53,
                'order_id' => 17,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-10 11:25:35'
            ],
            [
                'id' => 54,
                'order_id' => 2,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 12:13:00'
            ],
            [
                'id' => 55,
                'order_id' => 3,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 12:13:00'
            ],
            [
                'id' => 56,
                'order_id' => 14,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 12:13:00'
            ],
            [
                'id' => 57,
                'order_id' => 17,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 12:13:00'
            ],
            [
                'id' => 58,
                'order_id' => 16,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 17:20:27'
            ],
            [
                'id' => 59,
                'order_id' => 16,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 17:20:31'
            ],
            [
                'id' => 60,
                'order_id' => 4,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 17:20:35'
            ],
            [
                'id' => 61,
                'order_id' => 4,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 17:20:39'
            ],
            [
                'id' => 62,
                'order_id' => 18,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-10 17:43:16'
            ],
            [
                'id' => 63,
                'order_id' => 18,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 17:59:02'
            ],
            [
                'id' => 64,
                'order_id' => 19,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
                'created_at' => '2026-12-10 21:14:20'
            ],
            [
                'id' => 65,
                'order_id' => 19,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 21:20:00'
            ],
            [
                'id' => 66,
                'order_id' => 20,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS melalui Midtrans.',
                'created_at' => '2026-12-10 21:29:16'
            ],
            [
                'id' => 67,
                'order_id' => 20,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-10 21:35:00'
            ],
            [
                'id' => 68,
                'order_id' => 21,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS melalui Midtrans.',
                'created_at' => '2026-12-10 21:50:34'
            ],
            [
                'id' => 69,
                'order_id' => 21,
                'user_id' => null,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                'created_at' => '2026-12-10 21:50:47'
            ],
            [
                'id' => 70,
                'order_id' => 21,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 21:52:10'
            ],
            [
                'id' => 71,
                'order_id' => 21,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-10 21:52:14'
            ],
            [
                'id' => 72,
                'order_id' => 22,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS melalui Midtrans.',
                'created_at' => '2026-12-11 00:46:20'
            ],
            [
                'id' => 73,
                'order_id' => 22,
                'user_id' => null,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                'created_at' => '2026-12-11 00:47:58'
            ],
            [
                'id' => 74,
                'order_id' => 22,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-11 00:48:44'
            ],
            [
                'id' => 75,
                'order_id' => 22,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-11 00:48:50'
            ],
            [
                'id' => 76,
                'order_id' => 23,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran tunai yang akan dikonfirmasi kasir.',
                'created_at' => '2026-12-11 00:55:16'
            ],
            [
                'id' => 77,
                'order_id' => 24,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS melalui Midtrans.',
                'created_at' => '2026-12-11 00:57:50'
            ],
            [
                'id' => 78,
                'order_id' => 24,
                'user_id' => null,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS berhasil dikonfirmasi otomatis oleh Midtrans.',
                'created_at' => '2026-12-11 00:58:17'
            ],
            [
                'id' => 79,
                'order_id' => 24,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-11 00:58:36'
            ],
            [
                'id' => 80,
                'order_id' => 24,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-11 01:00:15'
            ],
            [
                'id' => 81,
                'order_id' => 23,
                'user_id' => null,
                'status' => 'CANCELLED',
                'notes' => 'Pesanan dibatalkan otomatis karena pembayaran tidak diselesaikan dalam 5 menit.',
                'created_at' => '2026-12-11 01:01:00'
            ],
            [
                'id' => 82,
                'order_id' => 25,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran tunai yang akan dikonfirmasi kasir.',
                'created_at' => '2026-12-16 17:20:11'
            ],
            [
                'id' => 83,
                'order_id' => 25,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-16 17:21:00'
            ],
            [
                'id' => 84,
                'order_id' => 25,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-16 17:22:34'
            ],
            [
                'id' => 85,
                'order_id' => 25,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-16 17:24:19'
            ],
            [
                'id' => 86,
                'order_id' => 26,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran tunai yang akan dikonfirmasi kasir.',
                'created_at' => '2026-12-16 17:44:15'
            ],
            [
                'id' => 87,
                'order_id' => 26,
                'user_id' => 1,
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
                'created_at' => '2026-12-16 17:44:38'
            ],
            [
                'id' => 88,
                'order_id' => 26,
                'user_id' => 2,
                'status' => 'PROCESSING',
                'notes' => 'Pesanan mulai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-16 17:45:13'
            ],
            [
                'id' => 89,
                'order_id' => 26,
                'user_id' => 2,
                'status' => 'COMPLETED',
                'notes' => 'Pesanan selesai dibuat oleh dapur/barista.',
                'created_at' => '2026-12-16 17:45:27'
            ]
        ];

        // Aman dijalankan ulang: baris dengan primary/unique key yang sudah ada akan dilewati.
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('order_status_histories')->insertOrIgnore($chunk);
        }

        $this->command?->info('order_status_histories: ' . count($rows) . ' data diproses.');
    }
}
