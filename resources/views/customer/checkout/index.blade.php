@extends('customer.layouts.app')

@section('title', 'Checkout - Paragraf Coffee & Eatery')

@section('content')
<div class="customer-container checkout-page">

    {{-- Navigasi --}}
    <a href="{{ route('customer.order.cart', ['token' => $table->qr_token]) }}"
       class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke keranjang
    </a>

    <div class="mt-3 mb-4">
        <h4 class="fw-bold">Checkout Pesanan</h4>
        <p class="text-muted small">
            Lengkapi informasi untuk menyelesaikan pesananmu.
        </p>
    </div>

    {{-- Error validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.order.checkout.store', ['token' => $table->qr_token]) }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="checkout_token"
               value="{{ $checkoutToken }}">

        <div class="row g-4">

            {{-- Informasi pelanggan --}}
            <div class="col-lg-7">

                <div class="customer-card p-4 mb-3">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-person me-2"></i>
                        Informasi Pelanggan
                    </h6>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nama Pelanggan *
                        </label>

                        <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            value="{{ old('customer_name') }}"
                            maxlength="100"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="text"
                            name="customer_whatsapp"
                            class="form-control"
                            value="{{ old('customer_whatsapp') }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="25"
                        >

                        <small class="text-muted">
                            Opsional, digunakan untuk memudahkan komunikasi.
                        </small>

                    </div>

                </div>

                {{-- Jenis pesanan --}}
                <div class="customer-card p-4 mb-3">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-bag me-2"></i>
                        Jenis Pesanan
                    </h6>

                    <div class="form-check border rounded p-3 mb-2">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="order_type"
                            id="dine_in"
                            value="dine_in"
                            {{ old('order_type', 'dine_in') === 'dine_in' ? 'checked' : '' }}
                        >

                        <label class="form-check-label ms-2"
                               for="dine_in">

                            <strong>Dine-in</strong>

                            <small class="d-block text-muted">
                                Makan di tempat, Meja {{ $table->table_number }}
                            </small>

                        </label>

                    </div>

                    <div class="form-check border rounded p-3">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="order_type"
                            id="takeaway"
                            value="takeaway"
                            {{ old('order_type') === 'takeaway' ? 'checked' : '' }}
                        >

                        <label class="form-check-label ms-2"
                               for="takeaway">

                            <strong>Takeaway</strong>

                            <small class="d-block text-muted">
                                Pesanan dibawa pulang.
                            </small>

                        </label>

                    </div>

                </div>

                {{-- Catatan pesanan --}}
                <div class="customer-card p-4 mt-3">

                    <label class="form-label fw-semibold">
                        Catatan Pesanan
                    </label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="3"
                        maxlength="1000"
                        placeholder="Catatan tambahan untuk pesanan..."
                    >{{ old('notes') }}</textarea>

                </div>

            </div>

            {{-- Ringkasan pesanan --}}
            <div class="col-lg-5">

                <div class="customer-card p-4 checkout-summary">

                    <h6 class="fw-bold mb-3">
                        Ringkasan Pesanan
                    </h6>

                    @foreach($items as $item)

                        <div class="checkout-item mb-3">

                            <div class="d-flex justify-content-between gap-3">

                                <div class="flex-grow-1">

                                    <div class="fw-semibold">
                                        {{ $item['menu']->name }}
                                    </div>

                                    <small class="text-muted d-block mt-1">

                                        {{ $item['cup_size'] ?? '-' }}
                                        •
                                        {{ $item['milk_type'] ?? '-' }}

                                    </small>

                                    @if(!empty($item['extra_espresso']))
                                        <small class="text-muted d-block">
                                            + Extra Espresso
                                        </small>
                                    @endif

                                    <small class="text-muted d-block mt-1">
                                        {{ $item['quantity'] }} ×
                                        Rp{{ number_format($item['price'], 0, ',', '.') }}
                                    </small>

                                    @if(!empty($item['notes']))
                                        <small class="text-muted d-block mt-1">
                                            Catatan: {{ $item['notes'] }}
                                        </small>
                                    @endif

                                </div>

                                <strong class="text-nowrap">
                                    Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                </strong>

                            </div>

                        </div>

                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Subtotal</span>

                        <strong>
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <strong>Total Pembayaran</strong>

                        <h5 class="fw-bold mb-0">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </h5>

                    </div>

                    <button type="submit"
                            class="btn btn-dark w-100 py-3">
                        Buat Pesanan & Lanjut Pembayaran
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                    <small class="d-block text-center text-muted mt-3">
                        Pastikan data dan pilihan pesanan sudah benar.
                    </small>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Metode pembayaran pelanggan ditetapkan ke QRIS Midtrans.
});
</script>

@endsection

@push('styles')
<style>
.checkout-page {
    padding-bottom: 30px;
}

.checkout-summary {
    border-radius: 14px;
}

.checkout-item {
    padding-bottom: 12px;
    border-bottom: 1px solid #E8E7E2;
}

.checkout-item:last-of-type {
    border-bottom: none;
}

@media (min-width: 992px) {
    .checkout-summary {
        position: sticky;
        top: 20px;
    }
}

@media (max-width: 576px) {
    .checkout-page h4 {
        font-size: 20px;
    }

    .checkout-page .customer-card {
        padding: 15px !important;
    }

    .checkout-item {
        font-size: 13px;
    }
}

.qris-payment-panel {
    padding: 18px;
    border: 1px solid #E8E7E2;
    border-radius: 12px;
    background: #F7F7F5;
}
.qris-label {
    padding: 5px 10px;
    border-radius: 20px;
    background: #353631;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
}
</style>
