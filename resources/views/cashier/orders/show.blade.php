@extends('layouts.cashier')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')
@section('content')
<div class="container-fluid py-3">
    <a href="{{ route('cashier.orders.index') }}" class="text-muted text-decoration-none">← Kembali ke pesanan</a>
    <div class="d-flex flex-wrap justify-content-between mt-3 mb-3"><div><h4 class="fw-bold mb-1">{{ $order->order_code }}</h4><div class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</div></div><span class="badge text-bg-dark align-self-start">{{ $order->order_status }}</span></div>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="content-card">
                <h6 class="fw-bold">Detail Menu</h6>
                @foreach($order->orderDetails as $detail)
                    <div class="d-flex justify-content-between border-bottom py-3 gap-3">
                        <div><strong>{{ $detail->menu_name }}</strong><small class="d-block text-muted">{{ $detail->quantity }} × Rp{{ number_format($detail->price,0,',','.') }}</small>
                        @if($detail->cup_size || $detail->milk_type)<small class="d-block text-muted">{{ $detail->cup_size }} {{ $detail->milk_type }}</small>@endif
                        @if($detail->extra_espresso)<small class="d-block text-muted">+ Extra Espresso</small>@endif
                        @if($detail->notes)<small class="d-block text-muted">Catatan: {{ $detail->notes }}</small>@endif</div>
                        <strong>Rp{{ number_format($detail->subtotal,0,',','.') }}</strong>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between pt-3 fw-bold"><span>Total</span><span>Rp{{ number_format($order->total,0,',','.') }}</span></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="content-card mb-3">
                <h6 class="fw-bold">Informasi Pelanggan</h6>
                <p class="mb-1">{{ $order->customer_name }}</p>
                <p class="text-muted small mb-1">{{ $order->order_type==='dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}</p>
                <p class="text-muted small mb-0">{{ $order->customer_whatsapp ?? 'WhatsApp tidak diisi' }}</p>
                @if($order->notes)<hr><small>Catatan pesanan: {{ $order->notes }}</small>@endif
            </div>
            @foreach($order->payments as $payment)
                <div class="content-card mb-3">
                    <h6 class="fw-bold">Pembayaran {{ $payment->paymentMethod?->name }}</h6>
                    <div class="small mb-2">Status: <strong>{{ $payment->payment_status }}</strong></div>
                    @if($payment->paymentMethod?->code==='QRIS')
                        @if($payment->proof_path)
                            <a class="btn btn-outline-dark btn-sm w-100 mb-2" target="_blank" href="{{ route('cashier.payments.proof',$payment) }}"><i class="bi bi-image me-1"></i>Lihat Bukti QRIS</a>
                        @else
                            <div class="alert alert-warning small">Bukti QRIS belum diunggah.</div>
                        @endif
                        @if($payment->rejection_reason)
                            <div class="alert alert-danger small">Penolakan terakhir: {{ $payment->rejection_reason }}</div>
                        @endif
                        @if($payment->payment_status==='PENDING' && $payment->proof_path)
                            <form method="POST" action="{{ route('cashier.payments.verify',$payment) }}" class="mb-2">@csrf
                                <div class="mb-2"><input name="transaction_reference" class="form-control form-control-sm" placeholder="Referensi transaksi (opsional)"></div>
                                <button class="btn btn-success w-100" onclick="return confirm('Verifikasi pembayaran ini?')">Verifikasi Pembayaran</button>
                            </form>
                            <form method="POST" action="{{ route('cashier.payments.reject',$payment) }}">@csrf
                                <textarea name="rejection_reason" class="form-control form-control-sm mb-2" rows="2" placeholder="Alasan penolakan bukti" required></textarea>
                                <button class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Tolak bukti pembayaran ini?')">Tolak Bukti</button>
                            </form>
                        @endif
                    @elseif($payment->paymentMethod?->code==='CASH' && $payment->payment_status==='PENDING')
                        <div class="alert alert-warning small">Konfirmasi setelah pelanggan membayar di kasir.</div>
                        <form method="POST" action="{{ route('cashier.payments.confirm-cash',$payment) }}">@csrf<button class="btn btn-success w-100" onclick="return confirm('Konfirmasi pembayaran tunai?')">Konfirmasi Pembayaran Tunai</button></form>
                    @elseif($payment->paymentMethod?->code==='EDC' && $payment->payment_status==='PENDING')
                        <div class="alert alert-warning small">Konfirmasi setelah pembayaran kartu berhasil melalui mesin EDC.</div>
                        <form method="POST" action="{{ route('cashier.payments.confirm-edc',$payment) }}">@csrf<button class="btn btn-success w-100" onclick="return confirm('Konfirmasi pembayaran EDC?')">Konfirmasi Pembayaran EDC</button></form>
                    @endif
                    @if($payment->verified_at)<small class="text-muted d-block mt-2">Diverifikasi {{ $payment->verified_at->format('d/m/Y H:i') }}</small>@endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
