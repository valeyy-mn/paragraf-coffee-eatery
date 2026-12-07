
@extends('customer.layouts.app')

@section('title', $menu->name . ' - Paragraf Coffee & Eatery')

@section('content')
<div class="customer-container detail-page">

    <div class="mb-3">
        <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke menu
        </a>
    </div>

    <form action="{{ route('customer.order.cart.add', ['token' => $table->qr_token]) }}"
          method="POST"
          id="addToCartForm">
        @csrf

        <input type="hidden" name="menu_id" value="{{ $menu->id }}">

        <div class="row g-3">

            {{-- Foto menu --}}
            <div class="col-12 col-md-5">
                <div class="detail-image">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}"
                             alt="{{ $menu->name }}">
                    @else
                        <div class="no-image">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Informasi dan pilihan --}}
            <div class="col-12 col-md-7">

                <div class="detail-content">

                    <div class="small text-muted mb-1">
                        {{ $menu->category->name }}
                    </div>

                    <h4 class="fw-bold mb-1">
                        {{ $menu->name }}
                    </h4>

                    <p class="text-muted small mb-3">
                        {{ $menu->description ?: 'Nikmati pilihan menu Paragraf Coffee & Eatery.' }}
                    </p>

                    <hr>

                    {{-- Ukuran cup --}}
                    <div class="option-section">
                        <div class="option-heading">
                            <span>1. Ukuran Cup</span>
                            <span class="required-label">Wajib</span>
                        </div>

                        <div class="option-grid">
                            <label class="option-card">
                                <input type="radio"
                                       name="cup_size"
                                       value="Medium"
                                       checked>
                                <span class="option-name">Medium</span>
                                <span class="option-price" id="mediumPrice">
                                    Rp25.000
                                </span>
                            </label>

                            <label class="option-card">
                                <input type="radio"
                                       name="cup_size"
                                       value="Large">
                                <span class="option-name">Large</span>
                                <span class="option-price" id="largePrice">
                                    Rp30.000
                                </span>
                            </label>
                        </div>
                    </div>

                    {{-- Opsi susu --}}
                    <div class="option-section">
                        <div class="option-heading">
                            <span>2. Opsi Susu</span>
                            <span class="required-label">Wajib</span>
                        </div>

                        <div class="option-grid">
                            <label class="option-card">
                                <input type="radio"
                                       name="milk_type"
                                       value="Normal Milk"
                                       checked>
                                <span class="option-name">Normal Milk</span>
                            </label>

                            <label class="option-card">
                                <input type="radio"
                                       name="milk_type"
                                       value="Oat Milk">
                                <span class="option-name">Oat Milk</span>
                            </label>
                        </div>
                    </div>

                    {{-- Extra espresso --}}
                    <div class="option-section">
                        <div class="option-heading">
                            <span>3. Extra Espresso</span>
                            <span class="optional-label">Opsional</span>
                        </div>

                        <label class="option-card extra-card">
                            <input type="checkbox"
                                   name="extra_espresso"
                                   id="extraEspresso"
                                   value="1">

                            <span class="option-name">
                                Extra 1 Shot
                            </span>

                            <span class="option-price">
                                +Rp5.000
                            </span>
                        </label>
                    </div>

                    {{-- Catatan tambahan --}}
                    <div class="option-section">
                        <label for="notes" class="option-heading">
                            Catatan Tambahan
                            <span class="optional-label">Opsional</span>
                        </label>

                        <textarea name="notes"
                                  id="notes"
                                  class="form-control notes-input"
                                  rows="2"
                                  maxlength="500"
                                  placeholder="Contoh: Less sugar, es batu sedikit...">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Jumlah --}}
                    <div class="option-section">
                        <div class="option-heading">
                            Jumlah Pesanan
                        </div>

                        <div class="quantity-control">
                            <button type="button"
                                    id="decreaseQty"
                                    aria-label="Kurangi jumlah">
                                −
                            </button>

                            <input type="number"
                                   name="quantity"
                                   id="quantity"
                                   value="1"
                                   min="1"
                                   max="99"
                                   readonly>

                            <button type="button"
                                    id="increaseQty"
                                    aria-label="Tambah jumlah">
                                +
                            </button>
                        </div>
                    </div>

                    {{-- Ringkasan harga --}}
                    <div class="price-summary">
                        <div>
                            <span class="small text-muted">Total Harga</span>
                            <div class="fw-bold fs-5" id="totalPrice">
                                Rp25.000
                            </div>
                        </div>

                        <span class="small text-muted" id="priceDescription">
                            Medium • Normal Milk
                        </span>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger small mt-3">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <button type="submit"
                            class="btn btn-dark w-100 add-cart-button"
                            id="addToCartButton">
                        <i class="bi bi-cart-plus me-2"></i>
                        Tambah ke Keranjang
                    </button>

                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.detail-page {
    padding-bottom: 24px;
}

.detail-image {
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    border-radius: 16px;
    background: #E8E7E2;
}

.detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-image {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 55px;
    color: #77766E;
}

.detail-content {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
}

.option-section {
    margin-bottom: 18px;
}

.option-heading {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 9px;
}

.required-label,
.optional-label {
    font-size: 10px;
    padding: 3px 8px;
    border-radius: 20px;
    background: #E8E7E2;
    color: #77766E;
}

.option-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}

.option-card {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    padding: 11px 12px;
    border: 1px solid #D8D6D0;
    border-radius: 11px;
    cursor: pointer;
    background: #fff;
    transition: .15s ease;
}

.option-card:has(input:checked) {
    border: 1.5px solid #353631;
    background: #F7F7F5;
}

.option-card input {
    width: 16px;
    height: 16px;
    accent-color: #353631;
    flex-shrink: 0;
    margin: 0;
}

.option-name {
    font-size: 12px;
    font-weight: 600;
    line-height: 1.3;
}

.option-price {
    margin-left: auto;
    font-size: 11px;
    font-weight: 600;
    color: #77766E;
    white-space: nowrap;
}

.extra-card {
    width: 100%;
}

.notes-input {
    font-size: 13px;
    border-color: #D8D6D0;
    border-radius: 10px;
    resize: vertical;
}

.notes-input:focus {
    border-color: #77766E;
    box-shadow: none;
}

.quantity-control {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 5px;
    border: 1px solid #D8D6D0;
    border-radius: 10px;
    background: #F7F7F5;
}

.quantity-control button {
    width: 32px;
    height: 32px;
    border: 1px solid #D8D6D0;
    border-radius: 8px;
    background: #fff;
    font-size: 18px;
}

.quantity-control input {
    width: 32px;
    border: 0;
    background: transparent;
    text-align: center;
    font-weight: 700;
}

.price-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding: 13px;
    border-radius: 11px;
    background: #F7F7F5;
    margin-top: 18px;
}

.price-summary #priceDescription {
    text-align: right;
}

.add-cart-button {
    margin-top: 14px;
    padding: 12px;
    border-radius: 10px;
    font-size: 14px;
}

@media (max-width: 576px) {
    .detail-page {
        padding-left: 2px;
        padding-right: 2px;
    }

    .detail-image {
        aspect-ratio: 1.25 / 1;
        max-height: 260px;
    }

    .detail-content {
        padding: 14px;
    }

    .option-section {
        margin-bottom: 15px;
    }

    .option-card {
        padding: 10px 9px;
        gap: 6px;
    }

    .option-name {
        font-size: 11px;
    }

    .option-price {
        font-size: 10px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const quantity = document.getElementById('quantity');
    const totalPrice = document.getElementById('totalPrice');
    const priceDescription = document.getElementById('priceDescription');
    const extraEspresso = document.getElementById('extraEspresso');

    const form = document.getElementById('addToCartForm');
    const submitButton = document.getElementById('addToCartButton');

    const prices = {
        Medium: {
            'Normal Milk': 25000,
            'Oat Milk': 31000
        },
        Large: {
            'Normal Milk': 30000,
            'Oat Milk': 38000
        }
    };

    const formatRupiah = (value) => {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
    };

    function getSelected(name) {
        return form.querySelector('input[name="' + name + '"]:checked').value;
    }

    function updateTotal() {

        const size = getSelected('cup_size');
        const milk = getSelected('milk_type');
        const qty = Number(quantity.value);

        let unitPrice = prices[size][milk];

        if (extraEspresso.checked) {
            unitPrice += 5000;
        }

        const total = unitPrice * qty;

        totalPrice.textContent = formatRupiah(total);

        priceDescription.textContent =
            size + ' • ' + milk +
            (extraEspresso.checked ? ' • Extra Espresso' : '') +
            ' • ' + qty + ' item';

    }

    form.querySelectorAll(
        'input[name="cup_size"], input[name="milk_type"], #extraEspresso'
    ).forEach(function (input) {
        input.addEventListener('change', updateTotal);
    });

    document.getElementById('increaseQty').addEventListener('click', function () {
        if (Number(quantity.value) < 99) {
            quantity.value = Number(quantity.value) + 1;
            updateTotal();
        }
    });

    document.getElementById('decreaseQty').addEventListener('click', function () {
        if (Number(quantity.value) > 1) {
            quantity.value = Number(quantity.value) - 1;
            updateTotal();
        }
    });

    form.addEventListener('submit', function () {
        submitButton.disabled = true;
        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>' +
            'Menambahkan...';
    });

    updateTotal();

});
</script>
@endpush
