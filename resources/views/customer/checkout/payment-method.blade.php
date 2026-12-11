@extends('customer.layouts.app')

@section('title', 'Metode Pembayaran - Paragraf Coffee & Eatery')

@section('content')
<div class="customer-container py-4" style="max-width:760px;">
    <a href="{{ route('customer.order.checkout', ['token' => $table->qr_token]) }}"
       class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke checkout
    </a>

    <div class="mt-3 mb-4">
        <h4 class="fw-bold">Pilih Metode Pembayaran</h4>
        <p class="text-muted">Pilih cara pembayaran untuk menyelesaikan pesananmu.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('customer.order.payment-method.store', ['token' => $table->qr_token]) }}">
        @csrf
        <div class="row g-3">
            @foreach($paymentMethods as $method)
                <div class="col-md-6">
                    <label class="payment-choice-card w-100 h-100">
                        <input type="radio" name="payment_method_id" value="{{ $method->id }}"
                               required {{ $loop->first ? 'checked' : '' }}>
                        <span class="payment-choice-content">
                            <span class="payment-choice-icon">
                                @if($method->code === 'QRIS')
                                    <i class="bi bi-qr-code"></i>
                                @else
                                    <i class="bi bi-cash-coin"></i>
                                @endif
                            </span>
                            <strong>{{ $method->code === 'QRIS' ? 'QRIS Midtrans' : 'Bayar di Kasir (Tunai)' }}</strong>
                            <small>
                                @if($method->code === 'QRIS')
                                    Pembayaran online otomatis. Pesanan diteruskan ke dapur setelah pembayaran berhasil.
                                @else
                                    Bayar langsung ke kasir. Pesanan diteruskan ke dapur setelah kasir memvalidasi pembayaran.
                                @endif
                            </small>
                        </span>
                    </label>
                </div>
            @endforeach
        </div>

        <div class="alert alert-warning mt-3 mb-3">
            <i class="bi bi-clock me-1"></i>
            Selesaikan pembayaran dalam <strong>5 menit</strong>. Pesanan yang belum dibayar akan dibatalkan otomatis.
        </div>

        <button type="submit" class="btn btn-dark w-100 py-3">
            Lanjutkan <i class="bi bi-arrow-right ms-2"></i>
        </button>
    </form>
</div>
@endsection

@push('styles')
<style>
.payment-choice-card { display:block; cursor:pointer; height:100%; }
.payment-choice-card input { position:absolute; opacity:0; pointer-events:none; }
.payment-choice-content {
    display:flex; flex-direction:column; gap:10px; height:100%;
    padding:22px; border:1px solid #E8E7E2; border-radius:14px;
    background:#fff; transition:.15s ease;
}
.payment-choice-card input:checked + .payment-choice-content {
    border:2px solid #353631; background:#F7F7F5; padding:21px;
}
.payment-choice-icon { font-size:28px; color:#353631; }
.payment-choice-content small { color:#77766E; line-height:1.55; }
</style>
@endpush
