@extends('customer.layouts.app')

@section('title', 'Keranjang - Paragraf Coffee & Eatery')

@section('content')
<div class="customer-container cart-page">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Keranjang Saya</h4>
            <p class="text-muted mb-0 small">
                Periksa kembali menu dan pilihan pesananmu.
            </p>
        </div>

        <span class="badge bg-dark rounded-pill">
            Meja {{ $table->table_number }}
        </span>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if(count($cart) > 0)

        <div class="row g-4">

            {{-- Daftar menu --}}
            <div class="col-lg-8">

                @foreach($cart as $item)

                    <div class="customer-card p-3 mb-3 cart-item">

                        <div class="row g-3 align-items-start">

                            {{-- Foto --}}
                            <div class="col-4 col-md-3">
                                @if(!empty($item['image']))
                                    <img
                                        src="{{ asset('storage/' . $item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        class="menu-image cart-image"
                                    >
                                @else
                                    <div class="menu-image cart-image d-flex align-items-center justify-content-center">
                                        <i class="bi bi-cup-hot fs-2 text-secondary"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Informasi menu --}}
                            <div class="col-8 col-md-9">

                                <div class="d-flex justify-content-between gap-2">

                                    <div class="flex-grow-1">

                                        <h6 class="fw-bold mb-1">
                                            {{ $item['name'] }}
                                        </h6>

                                        <div class="small text-muted mb-2">
                                            {{ $item['cup_size'] ?? '-' }}
                                            <span class="mx-1">•</span>
                                            {{ $item['milk_type'] ?? '-' }}
                                        </div>

                                        @if(!empty($item['extra_espresso']))
                                            <div class="small mb-2">
                                                <span class="badge bg-light text-dark border">
                                                    <i class="bi bi-plus-circle me-1"></i>
                                                    Extra Espresso
                                                </span>
                                            </div>
                                        @endif

                                        <div class="small text-muted">
                                            Harga satuan:
                                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                                        </div>

                                    </div>

                                    {{-- Hapus --}}
                                    <form action="{{ route('customer.order.cart.remove', [
                                            'token' => $table->qr_token,
                                            'menu' => $item['menu_id']
                                        ]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus menu ini dari keranjang?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                aria-label="Hapus menu">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                                {{-- Form update --}}
                                <form action="{{ route('customer.order.cart.update', [
                                        'token' => $table->qr_token,
                                        'menu' => $item['menu_id']
                                    ]) }}"
                                      method="POST"
                                      class="mt-3">

                                    @csrf
                                    @method('PATCH')

                                    <div class="row g-2">

                                        <div class="col-4 col-md-3">
                                            <label class="small text-muted mb-1">
                                                Jumlah
                                            </label>

                                            <input
                                                type="number"
                                                name="quantity"
                                                class="form-control form-control-sm"
                                                value="{{ $item['quantity'] }}"
                                                min="1"
                                                max="99"
                                                required
                                            >
                                        </div>

                                        <div class="col-8 col-md-6">
                                            <label class="small text-muted mb-1">
                                                Catatan
                                            </label>

                                            <input
                                                type="text"
                                                name="notes"
                                                class="form-control form-control-sm"
                                                value="{{ $item['notes'] ?? '' }}"
                                                maxlength="500"
                                                placeholder="Catatan menu"
                                            >
                                        </div>

                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-dark w-100">
                                                Perbarui
                                            </button>
                                        </div>

                                    </div>
                                </form>

                                {{-- Catatan --}}
                                @if(!empty($item['notes']))
                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        {{ $item['notes'] }}
                                    </div>
                                @endif

                                {{-- Subtotal item --}}
                                <div class="text-end fw-bold mt-3">
                                    Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

            {{-- Ringkasan pesanan --}}
            <div class="col-lg-4">

                <div class="customer-card p-4 cart-summary">

                    <h5 class="fw-bold mb-3">
                        Ringkasan Pesanan
                    </h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Jumlah Item</span>
                        <span>{{ $cartCount }} item</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <strong>
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total Sementara</strong>
                        <strong>
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                    <a href="{{ route('customer.order.checkout', ['token' => $table->qr_token]) }}"
                       class="btn btn-dark w-100 py-3">
                        Lanjut Checkout
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
                       class="btn btn-outline-secondary w-100 mt-2">
                        Tambah Menu Lain
                    </a>

                </div>

            </div>

        </div>

    @else

        {{-- Keranjang kosong --}}
        <div class="customer-card text-center p-5">

            <i class="bi bi-bag fs-1 text-secondary"></i>

            <h5 class="fw-bold mt-3">
                Keranjang Masih Kosong
            </h5>

            <p class="text-muted">
                Yuk, pilih makanan dan minuman favoritmu.
            </p>

            <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
               class="btn btn-dark">
                Lihat Menu
            </a>

        </div>

    @endif

</div>
@endsection

@push('styles')
<style>
.cart-page {
    padding-bottom: 30px;
}

.cart-item {
    border-radius: 14px;
}

.cart-image {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 10px;
}

.cart-summary {
    border-radius: 14px;
}

@media (min-width: 992px) {
    .cart-summary {
        position: sticky;
        top: 20px;
    }
}

@media (max-width: 576px) {
    .cart-page h4 {
        font-size: 19px;
    }

    .cart-item {
        padding: 12px !important;
    }

    .cart-item h6 {
        font-size: 14px;
    }

    .cart-item .small {
        font-size: 11px;
    }

    .cart-summary {
        padding: 16px !important;
    }
}
</style>
@endpush
