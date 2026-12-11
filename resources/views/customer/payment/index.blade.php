@extends('customer.layouts.app')

@section('title', 'Status Pesanan - Paragraf Coffee & Eatery')

@section('content')
@php
    $payment = $order->payments->sortByDesc('id')->first();

    $orderLabels = [
        'WAITING_PAYMENT' => 'Menunggu Pembayaran',
        'QUEUED' => 'Pesanan Diterima',
        'PROCESSING' => 'Sedang Diproses',
        'COMPLETED' => 'Pesanan Selesai',
        'CANCELLED' => 'Pesanan Dibatalkan',
    ];

    $paymentLabels = [
        'PENDING' => 'Menunggu Pembayaran',
        'PAID' => 'Berhasil Dibayar',
        'FAILED' => 'Gagal',
        'EXPIRED' => 'Kedaluwarsa',
        'REFUNDED' => 'Dikembalikan',
    ];

    $isPaid = $payment && $payment->payment_status === 'PAID';
    $isQueued = in_array($order->order_status, ['QUEUED', 'PROCESSING', 'COMPLETED'], true);
    $isProcessing = in_array($order->order_status, ['PROCESSING', 'COMPLETED'], true);
    $isCompleted = $order->order_status === 'COMPLETED';
    $isCancelled = $order->order_status === 'CANCELLED';
@endphp

<div class="customer-container tracking-result-page">

    {{-- Header --}}
    <div class="tracking-result-header no-print">
        <a href="{{ route('customer.tracking.form') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Lacak pesanan lain
        </a>

        <span class="tracking-brand">
            PARAGRAF
            <small>COFFEE & EATERY</small>
        </span>
    </div>

    {{-- Nomor Pesanan --}}
    <section class="customer-card result-code-card mb-3 text-center">
        <span class="receipt-label">NOMOR PESANAN</span>

        <div class="order-code-line">
            <strong>{{ $order->order_code }}</strong>

            <button type="button"
                    class="copy-code no-print"
                    onclick="copyOrderCode('{{ $order->order_code }}')">
                <i class="bi bi-copy"></i> Salin
            </button>
        </div>

        <p class="small text-muted mb-3">
            Simpan nomor ini untuk mengecek status pesanan kembali.
        </p>

        <button type="button"
                class="btn btn-dark download-button no-print"
                onclick="window.print()">
            <i class="bi bi-printer me-2"></i>
            Unduh / Cetak Struk
        </button>
    </section>

    {{-- Status Pesanan --}}
    <section class="customer-card status-card mb-3">
        <div class="text-center">
            <span class="receipt-label">STATUS PESANAN</span>

            <div class="status-emblem {{ $isCancelled ? 'tone-danger' : ($isCompleted ? 'tone-success' : 'tone-dark') }}">
                @if($isCancelled)
                    <i class="bi bi-x-lg"></i>
                @elseif($isCompleted)
                    <i class="bi bi-check2-circle"></i>
                @elseif($isProcessing)
                    <i class="bi bi-cup-hot"></i>
                @elseif($isQueued)
                    <i class="bi bi-check-circle"></i>
                @elseif($isPaid)
                    <i class="bi bi-receipt"></i>
                @else
                    <i class="bi bi-hourglass-split"></i>
                @endif
            </div>

            <h2 class="status-title">
                {{ $orderLabels[$order->order_status] ?? $order->order_status }}
            </h2>

            <p class="status-description">
                @if($isCancelled)
                    Pesanan dibatalkan. Silakan hubungi kasir untuk informasi lebih lanjut.
                @elseif($isCompleted)
                    Pesanan telah selesai. Terima kasih telah memesan di Paragraf Coffee & Eatery.
                @elseif($isProcessing)
                    Pesanan sedang disiapkan oleh tim dapur.
                @elseif($isQueued)
                    Pembayaran telah dikonfirmasi dan pesanan diterima untuk diproses.
                @elseif($isPaid)
                    Pembayaran telah dikonfirmasi. Pesanan menunggu diteruskan ke dapur.
                @elseif($payment?->paymentMethod?->code === 'QRIS')
                    Pembayaran QRIS sedang diproses melalui Midtrans. Status akan diperbarui otomatis setelah pembayaran berhasil.
                @else
                    Pesanan tercatat. Selesaikan pembayaran agar pesanan dapat diproses.
                @endif
            </p>
        </div>

        {{-- Tahapan Pesanan --}}
        <div class="status-steps">
            <div class="status-step step-done">
                <span><i class="bi bi-check-lg"></i></span>
                <small>Pesanan<br>Dibuat</small>
            </div>

            <div class="status-step {{ $isPaid ? 'step-done' : '' }}">
                <span><i class="bi {{ $isPaid ? 'bi-check-lg' : 'bi-credit-card' }}"></i></span>
                <small>Pembayaran<br>Diverifikasi</small>
            </div>

            <div class="status-step {{ $isQueued ? 'step-done' : '' }}">
                <span><i class="bi {{ $isQueued ? 'bi-check-lg' : 'bi-shop' }}"></i></span>
                <small>Diterima<br>Kasir</small>
            </div>

            <div class="status-step {{ $isProcessing ? 'step-done' : '' }}">
                <span><i class="bi {{ $isProcessing ? 'bi-check-lg' : 'bi-cup-hot' }}"></i></span>
                <small>Diproses<br>Dapur</small>
            </div>

            <div class="status-step {{ $isCompleted ? 'step-done' : '' }}">
                <span><i class="bi {{ $isCompleted ? 'bi-check-lg' : 'bi-flag' }}"></i></span>
                <small>Selesai</small>
            </div>
        </div>

        <div class="last-updated">
            <span>
                <i class="bi bi-clock me-1"></i>
                Pembaruan terakhir:
                {{ $order->updated_at?->format('d/m/Y H:i') ?? $order->created_at->format('d/m/Y H:i') }}
            </span>

            <button class="refresh-status no-print"
                    type="button"
                    onclick="window.location.reload()">
                <i class="bi bi-arrow-clockwise"></i> Perbarui
            </button>
        </div>
    </section>

    {{-- Informasi Pesanan --}}
    <section class="customer-card info-card mb-3">
        <h6 class="card-heading">
            <i class="bi bi-receipt me-2"></i>Informasi Pesanan
        </h6>

        <div class="info-row">
            <span>Nomor Pesanan</span>
            <strong>{{ $order->order_code }}</strong>
        </div>

        <div class="info-row">
            <span>Nama Pemesan</span>
            <strong>{{ $order->customer_name }}</strong>
        </div>

        <div class="info-row">
            <span>Lokasi & Tipe</span>
            <strong>
                {{ $order->order_type === 'dine_in' ? 'Meja ' . ($table?->table_number ?? '-') : 'Takeaway' }}
            </strong>
        </div>

        <div class="info-row">
            <span>Waktu Order</span>
            <strong>{{ $order->created_at?->format('d/m/Y H:i') }}</strong>
        </div>

        <div class="info-row">
            <span>Status Pesanan</span>
            <strong>{{ $orderLabels[$order->order_status] ?? $order->order_status }}</strong>
        </div>

        <div class="info-row">
            <span>Total Tagihan</span>
            <strong class="amount">
                Rp{{ number_format($order->total, 0, ',', '.') }}
            </strong>
        </div>
    </section>

    {{-- Instruksi pembayaran tunai di kasir --}}
    @if($payment?->paymentMethod?->code === 'CASH' && $payment->payment_status === 'PENDING')
        <section class="customer-card midtrans-pay-card mb-3">
            <h6 class="card-heading mb-2"><i class="bi bi-cash-coin me-2"></i>Pembayaran Tunai</h6>
            <div class="payment-result payment-waiting">
                Silakan lakukan pembayaran langsung kepada kasir. Pesanan baru diteruskan ke dapur setelah kasir mengonfirmasi pembayaran.
            </div>
            <div class="mt-3 small text-muted">
                Batas pembayaran: 5 menit sejak metode pembayaran dipilih.
                Jika melewati batas waktu, pesanan akan dibatalkan otomatis.
            </div>
        </section>
    @endif

    {{-- Pembayaran Midtrans --}}
    @if($payment?->paymentMethod?->code === 'QRIS' && $payment->payment_status === 'PENDING')
        <section class="customer-card midtrans-pay-card mb-3">

            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <h6 class="card-heading mb-0">
                    <i class="bi bi-qr-code me-2"></i>
                    Pembayaran QRIS
                </h6>

                <span class="midtrans-badge">MIDTRANS</span>
            </div>

            @if($snapToken && $midtransClientKey)
                <button type="button"
                        id="payMidtransButton"
                        class="btn btn-dark w-100 py-3">
                    <i class="bi bi-qr-code-scan me-2"></i>
                    Bayar Sekarang dengan QRIS
                </button>

                <small class="d-block text-muted text-center mt-2">
                    Nominal pembayaran:
                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                </small>
            @else
                <div class="payment-result payment-waiting">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Sesi pembayaran belum tersedia. Silakan muat ulang halaman.
                    Jika masalah berlanjut, hubungi kasir.
                </div>
            @endif

        </section>
    @endif

    {{-- Hasil Pembayaran --}}
    <section class="customer-card info-card mb-3">
        <h6 class="card-heading">
            <i class="bi bi-wallet2 me-2"></i>Hasil Pembayaran
        </h6>

        @if($payment)
            <div class="info-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $payment->paymentMethod->name ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Status Pembayaran</span>
                <strong class="{{ $isPaid ? 'text-success' : 'text-warning-emphasis' }}">
                    {{ $paymentLabels[$payment->payment_status] ?? $payment->payment_status }}
                </strong>
            </div>

            <div class="info-row">
                <span>Nominal</span>
                <strong>Rp{{ number_format($payment->amount, 0, ',', '.') }}</strong>
            </div>

            @if($payment->paid_at)
                <div class="info-row">
                    <span>Waktu Pembayaran</span>
                    <strong>{{ $payment->paid_at->format('d/m/Y H:i') }}</strong>
                </div>
            @endif

            @if($payment->paymentMethod?->code === 'QRIS' && $payment->payment_status === 'PENDING' && $payment->midtrans_snap_token)
                <div class="payment-result payment-waiting">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Menunggu pembayaran QRIS melalui Midtrans.
                    Pesanan akan diteruskan otomatis setelah pembayaran dikonfirmasi.
                </div>

            @elseif($payment->paymentMethod?->code === 'QRIS' && $payment->payment_status === 'PAID')
                <div class="payment-result payment-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Pembayaran QRIS berhasil dikonfirmasi.
                </div>

            @elseif($payment->paymentMethod?->code === 'CASH' && $payment->payment_status === 'PENDING')
                <div class="payment-result payment-waiting">
                    <i class="bi bi-cash-coin me-2"></i>
                    Pembayaran dilakukan langsung di kasir.
                </div>

            @elseif($isPaid)
                <div class="payment-result payment-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Pembayaran telah dikonfirmasi oleh kasir.
                </div>
            @endif
        @else
            <p class="small text-muted mb-0">
                Data pembayaran belum tersedia.
            </p>
        @endif
    </section>

    {{-- Struk Pesanan --}}
    <section class="customer-card receipt-card mb-3">
        <div class="receipt-shop text-center">
            <strong>Paragraf Coffee & Eatery</strong>
            <small>Struk Pesanan Digital</small>
        </div>

        <div class="receipt-dash"></div>

        <div class="receipt-meta">
            <div>
                <span>Waktu</span>
                <strong>{{ $order->created_at?->format('d/m/Y H:i') }}</strong>
            </div>

            <div>
                <span>No. Pesanan</span>
                <strong>{{ $order->order_code }}</strong>
            </div>

            <div>
                <span>Nama Pemesan</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div>
                <span>Meja / Tipe</span>
                <strong>
                    {{ $order->order_type === 'dine_in' ? 'Meja ' . ($table?->table_number ?? '-') : 'Takeaway' }}
                </strong>
            </div>
        </div>

        <div class="receipt-dash"></div>

        @foreach($order->orderDetails as $detail)
            <div class="receipt-product">
                <div class="d-flex justify-content-between gap-2">
                    <strong>{{ $detail->menu_name }}</strong>
                    <strong>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                </div>

                <small>
                    {{ $detail->quantity }} × Rp{{ number_format($detail->price, 0, ',', '.') }}
                </small>

                @if($detail->cup_size || $detail->milk_type)
                    <small class="d-block">
                        {{ $detail->cup_size }} {{ $detail->milk_type }}
                    </small>
                @endif

                @if($detail->extra_espresso)
                    <small class="d-block">+ Extra Espresso</small>
                @endif

                @if($detail->notes)
                    <small class="d-block">Catatan: {{ $detail->notes }}</small>
                @endif
            </div>
        @endforeach

        <div class="receipt-dash"></div>

        <div class="receipt-total">
            <span>Subtotal</span>
            <strong>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</strong>
        </div>

        <div class="receipt-total receipt-grand">
            <span>Total</span>
            <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>

        <div class="receipt-dash"></div>

        <div class="receipt-meta">
            <div>
                <span>Metode Bayar</span>
                <strong>{{ $payment?->paymentMethod?->name ?? '-' }}</strong>
            </div>

            <div>
                <span>Status Pembayaran</span>
                <strong>
                    {{ $paymentLabels[$payment?->payment_status] ?? ($payment?->payment_status ?? '-') }}
                </strong>
            </div>
        </div>

        <p class="receipt-thanks">
            Terima kasih telah memesan di Paragraf Coffee & Eatery.
        </p>
    </section>

    {{-- Tombol Aksi --}}
    <div class="receipt-actions no-print">
        <button type="button"
                class="btn btn-dark w-100 py-3"
                onclick="window.print()">
            <i class="bi bi-download me-2"></i>
            Unduh / Cetak Struk
        </button>

        <a href="{{ route('customer.tracking.form') }}"
           class="btn btn-outline-dark w-100 py-3 mt-2">
            <i class="bi bi-search me-2"></i>
            Lacak Pesanan Lain
        </a>

        @if($table && $table->qr_token)
            <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
               class="btn btn-dark w-100 py-3 mt-2">
                <i class="bi bi-cup-hot me-2"></i>
                Kembali ke Halaman Menu (Pesan Lagi)
            </a>
        @else
            <div class="text-muted small text-center mt-3">
                Untuk memesan kembali, silakan pindai QR Code meja di cafe.
            </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<style>
.tracking-result-page {
    max-width: 760px;
    padding-top: 12px;
    padding-bottom: 45px;
}

.tracking-result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.back-link {
    font-size: 12px;
    color: #77766E;
    text-decoration: none;
}

.tracking-brand {
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #353631;
}

.tracking-brand small {
    display: block;
    text-align: right;
    font-size: 8px;
    font-weight: 500;
    color: #77766E;
}

.result-code-card,
.status-card,
.info-card,
.receipt-card {
    padding: 22px;
    border-radius: 18px;
}

.receipt-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
    color: #77766E;
}

.order-code-line {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin: 9px 0;
}

.order-code-line strong {
    font-size: clamp(21px, 5vw, 30px);
    letter-spacing: 1px;
    color: #353631;
}

.copy-code {
    border: 1px solid #E8E7E2;
    background: #F7F7F5;
    border-radius: 20px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 700;
    color: #353631;
}

.download-button {
    border-radius: 30px;
    background: #353631;
    border-color: #353631;
    font-size: 12px;
    font-weight: 700;
}

.status-emblem {
    width: 68px;
    height: 68px;
    margin: 14px auto 10px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
}

.tone-dark {
    background: #E8E7E2;
    color: #353631;
}

.tone-success {
    background: #e3eee5;
    color: #287347;
}

.tone-danger {
    background: #f5e3e1;
    color: #963d35;
}

.status-title {
    font-size: 21px;
    font-weight: 800;
    color: #353631;
    margin-bottom: 6px;
}

.status-description {
    font-size: 12px;
    color: #77766E;
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.6;
}

.status-steps {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin: 25px 0 17px;
    padding-top: 18px;
    border-top: 1px solid #E8E7E2;
}

.status-step {
    flex: 1;
    text-align: center;
    color: #aaa;
    font-size: 10px;
    font-weight: 700;
}

.status-step span {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 7px;
    background: #E8E7E2;
    color: #77766E;
    font-size: 13px;
}

.status-step.step-done {
    color: #287347;
}

.status-step.step-done span {
    background: #287347;
    color: #fff;
}

.last-updated {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 11px;
    background: #F7F7F5;
    border-radius: 10px;
    color: #77766E;
    font-size: 10px;
}

.refresh-status {
    border: 0;
    background: transparent;
    color: #353631;
    font-weight: 700;
    font-size: 10px;
}

.card-heading {
    font-size: 14px;
    font-weight: 800;
    color: #353631;
    margin-bottom: 14px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    padding: 9px 0;
    border-bottom: 1px solid #F0EFEC;
    font-size: 12px;
}

.info-row:last-child {
    border-bottom: 0;
}

.info-row span {
    color: #77766E;
}

.info-row strong {
    text-align: right;
    color: #353631;
}

.info-row .amount {
    font-size: 16px;
}

.midtrans-pay-card {
    padding: 22px;
    border-radius: 18px;
}

.midtrans-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #E8E7E2;
    color: #353631;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

#payMidtransButton {
    border-radius: 12px;
    background: #353631;
    border-color: #353631;
    font-size: 13px;
    font-weight: 700;
}

#payMidtransButton:disabled {
    opacity: .65;
    cursor: wait;
}

.payment-result {
    padding: 13px;
    border-radius: 10px;
    margin-top: 14px;
    font-size: 12px;
    line-height: 1.6;
}

.payment-waiting {
    background: #f5edda;
    color: #765b1e;
}

.payment-success {
    background: #e3eee5;
    color: #315d3b;
}

.receipt-shop strong {
    display: block;
    font-size: 15px;
}

.receipt-shop small {
    font-size: 11px;
    color: #77766E;
}

.receipt-dash {
    border-top: 1px dashed #999;
    margin: 15px 0;
}

.receipt-meta > div,
.receipt-total {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 0;
    font-size: 11px;
}

.receipt-meta span,
.receipt-total span {
    color: #77766E;
}

.receipt-meta strong,
.receipt-total strong {
    text-align: right;
}

.receipt-product {
    padding: 8px 0;
    font-size: 11px;
}

.receipt-product small {
    color: #77766E;
    font-size: 10px;
}

.receipt-total {
    font-size: 12px;
}

.receipt-grand {
    font-size: 15px;
    font-weight: 800;
    border-top: 1px solid #E8E7E2;
    padding-top: 12px;
    margin-top: 5px;
}

.receipt-thanks {
    text-align: center;
    color: #77766E;
    font-size: 11px;
    margin: 18px 0 0;
}

.receipt-actions {
    max-width: 420px;
    margin: 0 auto;
}

.receipt-actions .btn {
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
}

@media(max-width:576px) {
    .result-code-card,
    .status-card,
    .info-card,
    .receipt-card {
        padding: 17px;
    }

    .status-title {
        font-size: 19px;
    }

    .status-step {
        font-size: 9px;
    }

    .info-row {
        font-size: 11px;
    }
}

@media print {
    @page {
        size: 80mm auto;
        margin: 2mm;
    }

    html, body {
        width: 76mm !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    body * {
        visibility: hidden !important;
    }

    .receipt-card,
    .receipt-card * {
        visibility: visible !important;
    }

    .receipt-card {
        position: static !important;
        width: 76mm !important;
        max-width: 76mm !important;
        margin: 0 !important;
        padding: 2mm !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
        font-family: Arial, sans-serif !important;
        color: #000 !important;
        break-inside: auto !important;
        page-break-inside: auto !important;
    }

    .receipt-shop strong { font-size: 12px !important; }
    .receipt-shop small,
    .receipt-meta > div,
    .receipt-total,
    .receipt-product { font-size: 9px !important; }
    .receipt-product small { font-size: 8px !important; }
    .receipt-grand { font-size: 11px !important; }
    .receipt-thanks { font-size: 8px !important; }

    .receipt-dash {
        margin: 7px 0 !important;
    }
}
</style>
@endpush

@push('scripts')

{{-- Midtrans Snap.js --}}
@if($snapToken && $midtransClientKey && $payment?->payment_status === 'PENDING')
<script
    src="{{ $midtransSnapJsUrl }}?client-key={{ urlencode($midtransClientKey) }}"
    data-client-key="{{ $midtransClientKey }}">
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tombol pembayaran Midtrans
    const payButton = document.getElementById('payMidtransButton');

    if (payButton) {
        if (typeof window.snap === 'undefined') {
            payButton.disabled = true;
            payButton.innerHTML = 'Pembayaran belum dapat dimuat. Muat ulang halaman.';
        } else {
            payButton.addEventListener('click', function () {

                payButton.disabled = true;
                payButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Membuka pembayaran...';

                window.snap.pay(@json($snapToken), {

                    onSuccess: function () {
                        payButton.innerHTML =
                            'Pembayaran diterima, memperbarui status...';

                        setTimeout(function () {
                            window.location.reload();
                        }, 1500);
                    },

                    onPending: function () {
                        payButton.disabled = false;
                        payButton.innerHTML =
                            '<i class="bi bi-qr-code-scan me-2"></i>Lanjutkan Pembayaran QRIS';

                        alert(
                            'Transaksi masih menunggu pembayaran. Selesaikan pembayaran pada instruksi Midtrans.'
                        );
                    },

                    onError: function () {
                        payButton.disabled = false;
                        payButton.innerHTML =
                            '<i class="bi bi-arrow-clockwise me-2"></i>Coba Pembayaran Lagi';

                        alert(
                            'Terjadi kendala saat membuka pembayaran. Silakan coba kembali.'
                        );
                    },

                    onClose: function () {
                        payButton.disabled = false;
                        payButton.innerHTML =
                            '<i class="bi bi-qr-code-scan me-2"></i>Lanjutkan Pembayaran QRIS';
                    }

                });
            });
        }
    }

    // Perbarui status pesanan secara berkala.
    @if(!in_array($order->order_status, ['COMPLETED', 'CANCELLED'], true))
        setTimeout(function () {
            if (document.visibilityState === 'visible') {
                window.location.reload();
            }
        }, 15000);
    @endif

});

// Salin nomor pesanan.
function copyOrderCode(code) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code).then(function () {
            alert('Nomor pesanan berhasil disalin.');
        });
    } else {
        const field = document.createElement('textarea');
        field.value = code;
        document.body.appendChild(field);
        field.select();
        document.execCommand('copy');
        field.remove();

        alert('Nomor pesanan berhasil disalin.');
    }
}
</script>
@endpush
