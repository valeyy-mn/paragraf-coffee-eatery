@extends('customer.layouts.app')
@section('title', 'Status Pesanan - Paragraf Coffee & Eatery')
@section('content')
@php
    $payment = $order->payments->sortByDesc('id')->first();
    $orderLabels = ['WAITING_PAYMENT'=>'Menunggu Pembayaran','QUEUED'=>'Diterima','PROCESSING'=>'Sedang Diproses','COMPLETED'=>'Selesai','CANCELLED'=>'Dibatalkan'];
    $paymentLabels = ['PENDING'=>'Menunggu Verifikasi','PAID'=>'Berhasil Dibayar','FAILED'=>'Gagal','EXPIRED'=>'Kedaluwarsa','REFUNDED'=>'Dikembalikan'];
@endphp
<div class="customer-container tracking-result-page">
    <div class="tracking-result-card">
        <div class="text-center mb-4">
            <span class="tracking-kicker">PARAGRAF COFFEE & EATERY</span>
            <h3 class="fw-bold mt-2">Status Pesanan</h3>
            <div class="order-code">{{ $order->order_code }}</div>
        </div>
        <div class="status-panel">
            <div class="status-icon"><i class="bi bi-{{ $order->order_status === 'COMPLETED' ? 'check-circle' : ($order->order_status === 'CANCELLED' ? 'x-circle' : 'clock-history') }}"></i></div>
            <small>STATUS PESANAN</small>
            <h4>{{ $orderLabels[$order->order_status] ?? $order->order_status }}</h4>
            <p class="mb-0">{{ $order->order_status === 'COMPLETED' ? 'Pesanan telah selesai. Terima kasih telah berkunjung.' : ($order->order_status === 'CANCELLED' ? 'Pesanan ini dibatalkan.' : 'Pesananmu sedang diproses sesuai tahapan layanan.') }}</p>
        </div>
        <div class="detail-panel">
            <div><span>Nama Pemesan</span><strong>{{ $order->customer_name }}</strong></div>
            <div><span>Lokasi</span><strong>{{ $order->order_type === 'dine_in' ? 'Meja ' . ($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}</strong></div>
            <div><span>Waktu Pesanan</span><strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong></div>
            <div><span>Metode Pembayaran</span><strong>{{ $payment?->paymentMethod?->name ?? '-' }}</strong></div>
            <div><span>Status Pembayaran</span><strong>{{ $paymentLabels[$payment?->payment_status] ?? ($payment?->payment_status ?? '-') }}</strong></div>
            <div class="total"><span>Total Tagihan</span><strong>Rp{{ number_format($order->total,0,',','.') }}</strong></div>
        </div>
        <div class="mt-3">
            <h6 class="fw-bold mb-3">Rincian Pesanan</h6>
            @foreach($order->orderDetails as $detail)
                <div class="item-row"><div><strong>{{ $detail->menu_name }}</strong><small>{{ $detail->quantity }} × Rp{{ number_format($detail->price,0,',','.') }}</small>
                @if($detail->cup_size || $detail->milk_type)<small>{{ $detail->cup_size }} {{ $detail->milk_type }}</small>@endif
                @if($detail->extra_espresso)<small>+ Extra Espresso</small>@endif
                @if($detail->notes)<small>Catatan: {{ $detail->notes }}</small>@endif</div><strong>Rp{{ number_format($detail->subtotal,0,',','.') }}</strong></div>
            @endforeach
        </div>
        @if($payment?->paymentMethod?->code === 'QRIS')
            <div class="payment-note {{ $payment->payment_status === 'PAID' ? 'paid' : 'pending' }}">
                @if($payment->payment_status === 'PAID')Pembayaran QRIS sudah diverifikasi.@elseif($payment->proof_path)Bukti QRIS sudah diterima dan sedang menunggu verifikasi kasir.@else>Status pembayaran QRIS: {{ $paymentLabels[$payment->payment_status] ?? $payment->payment_status }}.@endif
            </div>
        @elseif($payment?->paymentMethod?->code === 'CASH' && $payment->payment_status === 'PENDING')
            <div class="payment-note pending">Silakan lakukan pembayaran langsung kepada kasir.</div>
        @endif
        @if($payment?->rejection_reason)
            <div class="payment-note pending">
                <strong>Bukti pembayaran perlu diperbaiki:</strong> {{ $payment->rejection_reason }}
                <form class="mt-3" method="POST" enctype="multipart/form-data" action="{{ route('customer.tracking.proof', $order->tracking_token) }}">
                    @csrf
                    <label class="form-label fw-semibold">Unggah ulang bukti QRIS</label>
                    <input type="file" name="proof" class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                    @error('proof')<small class="text-danger">{{ $message }}</small>@enderror
                    <button class="btn btn-dark btn-sm mt-2">Kirim Bukti Pengganti</button>
                </form>
            </div>
        @endif
        <div class="d-grid gap-2 mt-4 no-print">
            <button class="btn btn-dark py-3" onclick="window.print()"><i class="bi bi-printer me-2"></i>Unduh / Cetak Struk</button>
            <a href="{{ route('customer.tracking.form') }}" class="btn btn-outline-secondary">Lacak Pesanan Lain</a>
            @if($order->order_type === 'dine_in' && $order->cafeTable?->qr_token)
                <a href="{{ route('customer.order.table', ['token' => $order->cafeTable->qr_token]) }}" class="btn btn-dark py-3">
                    <i class="bi bi-cup-hot me-2"></i>Kembali ke Halaman Menu (Pesan Lagi)
                </a>
            @else
                <div class="small text-muted text-center">Untuk memesan kembali, silakan pindai QR Code meja di cafe.</div>
            @endif
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
.tracking-result-page{max-width:650px;padding:24px 14px 45px}.tracking-result-card{background:#fff;border:1px solid #E8E7E2;border-radius:20px;padding:24px}.tracking-kicker{font-size:10px;letter-spacing:2px;font-weight:800;color:#77766E}.order-code{font-size:22px;font-weight:800;letter-spacing:1px;color:#353631;margin-top:8px}.status-panel{text-align:center;background:#F7F7F5;border:1px solid #E8E7E2;border-radius:16px;padding:24px 18px}.status-icon{font-size:34px;color:#353631}.status-panel small{font-size:10px;font-weight:800;letter-spacing:1px;color:#77766E}.status-panel h4{font-weight:800;margin:8px 0;color:#353631}.status-panel p{font-size:12px;color:#77766E;line-height:1.6}.detail-panel{background:#353631;color:#fff;border-radius:15px;padding:16px;margin-top:16px}.detail-panel>div{display:flex;justify-content:space-between;gap:14px;padding:9px 0;font-size:12px;border-bottom:1px solid rgba(255,255,255,.12)}.detail-panel>div:last-child{border:0}.detail-panel span{color:#C5C2B9}.detail-panel strong{text-align:right}.detail-panel .total{font-size:15px;font-weight:800;padding-top:13px}.item-row{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #E8E7E2;font-size:12px}.item-row small{display:block;color:#77766E;margin-top:3px}.payment-note{padding:13px;border-radius:11px;margin-top:15px;font-size:12px;line-height:1.6}.payment-note.pending{background:#f5edda;color:#765b1e}.payment-note.paid{background:#e3eee5;color:#315d3b}@media(max-width:576px){.tracking-result-card{padding:17px}.order-code{font-size:19px}}@media print{@page{margin:12mm}body{background:#fff!important}.no-print,header,nav,footer{display:none!important}.tracking-result-page{max-width:100%;padding:0}.tracking-result-card{border:0;padding:0}.status-panel,.detail-panel,.payment-note{print-color-adjust:exact;-webkit-print-color-adjust:exact}}
</style>
@endpush
