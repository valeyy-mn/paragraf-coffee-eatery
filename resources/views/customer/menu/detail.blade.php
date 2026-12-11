@extends('customer.layouts.app')

@section('title', $menu->name . ' - Paragraf Coffee & Eatery')

@section('content')
<div class="customer-container detail-page">
    <div class="mb-3">
        <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke menu
        </a>
    </div>

    <form action="{{ route('customer.order.cart.add', ['token' => $table->qr_token]) }}" method="POST" id="addToCartForm">
        @csrf
        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
        <div class="row g-3">
            <div class="col-12 col-md-5">
                <div class="detail-image">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                    @else
                        <div class="no-image"><i class="bi bi-cup-hot"></i></div>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-7">
                <div class="detail-content">
                    <div class="small text-muted mb-1">{{ $menu->category->name }}</div>
                    <h4 class="fw-bold mb-1">{{ $menu->name }}</h4>
                    <p class="text-muted small mb-3">{{ $menu->description ?: 'Nikmati pilihan menu Paragraf Coffee & Eatery.' }}</p>
                    <hr>

                    {{-- Semua pilihan dibangun dari konfigurasi MenuOptionService. Tidak ada opsi produk yang di-hardcode di Blade. --}}
                    @foreach(($optionGroups ?? []) as $index => $group)
                        @if(collect($group['options'])->contains(fn ($option) => empty($option['disabled'])))
                        <section class="option-section">
                            <div class="option-heading">
                                <span>{{ $index + 1 }}. {{ $group['label'] }}</span>
                                <span class="{{ $group['required'] ? 'required-label' : 'optional-label' }}">
                                    {{ $group['required'] ? 'Wajib' : 'Opsional' }}
                                </span>
                            </div>
                            <div class="option-grid">
                                @foreach($group['options'] as $option)
                                    @if(empty($option['disabled']))
                                    <label class="option-card">
                                        <input
                                            type="{{ $group['multiple'] ? 'checkbox' : 'radio' }}"
                                            name="options[{{ $group['id'] }}]{{ $group['multiple'] ? '[]' : '' }}"
                                            value="{{ $option['label'] }}"
                                            data-option-price="{{ (int) $option['price'] }}"
                                            @if(!$group['multiple'] && count($group['options']) === 1) checked @endif
                                            @if($group['required'] && !$group['multiple'] && $loop->first) required @endif
                                        >
                                        <span class="option-name">{{ $option['label'] }}</span>
                                        @if((int) $option['price'] > 0)
                                            <span class="option-price">+Rp{{ number_format($option['price'], 0, ',', '.') }}</span>
                                        @endif
                                    </label>
                                    @endif
                                @endforeach
                            </div>
                            @error('options.' . $group['id'])
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </section>
                        @endif
                    @endforeach

                    <section class="option-section">
                        <label for="notes" class="option-heading">Catatan Tambahan <span class="optional-label">Opsional</span></label>
                        <textarea name="notes" id="notes" class="form-control notes-input" rows="2" maxlength="500" placeholder="Tulis catatan khusus untuk pesanan ini...">{{ old('notes') }}</textarea>
                    </section>

                    <section class="option-section">
                        <div class="option-heading">Jumlah Pesanan</div>
                        <div class="quantity-control">
                            <button type="button" id="decreaseQty" aria-label="Kurangi jumlah">−</button>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="99" readonly>
                            <button type="button" id="increaseQty" aria-label="Tambah jumlah">+</button>
                        </div>
                    </section>

                    <div class="price-summary">
                        <span class="small text-muted">Total Harga</span>
                        <div class="fw-bold fs-5" id="totalPrice">Rp{{ number_format($menu->price, 0, ',', '.') }}</div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger small mt-3">
                            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                        </div>
                    @endif

                    <button type="submit" class="btn btn-dark w-100 add-cart-button mt-3">
                        <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.detail-page{padding-bottom:24px}.detail-image{width:100%;aspect-ratio:1/1;overflow:hidden;border-radius:16px;background:#E8E7E2}.detail-image img{width:100%;height:100%;object-fit:cover}.no-image{height:100%;display:flex;justify-content:center;align-items:center;font-size:55px;color:#77766E}.detail-content{background:#fff;border-radius:16px;padding:20px}.option-section{margin-bottom:18px}.option-heading{display:flex;align-items:center;gap:8px;font-weight:600;font-size:14px;margin-bottom:9px}.required-label,.optional-label{font-size:10px;font-weight:500;border-radius:20px;padding:3px 7px;background:#E8E7E2;color:#77766E}.option-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.option-card{display:flex;align-items:center;gap:8px;min-height:42px;padding:9px 11px;border:1px solid #D8D7D2;border-radius:9px;cursor:pointer;font-size:12px}.option-card:has(input:checked){border-color:#353631;background:#F7F7F5}.option-card input{accent-color:#353631}.option-name{flex:1}.option-price{white-space:nowrap;color:#77766E;font-size:11px}.notes-input{font-size:13px}.quantity-control{display:flex;align-items:center;gap:10px;border:1px solid #ddd;border-radius:9px;width:max-content;padding:4px}.quantity-control button{width:28px;height:28px;border:0;border-radius:6px;background:#F1F0EC}.quantity-control input{width:28px;text-align:center;border:0;background:transparent;font-weight:600}.price-summary{display:flex;justify-content:space-between;align-items:center;background:#F7F7F5;border-radius:10px;padding:12px;margin:16px 0}.add-cart-button{min-height:44px}@media(max-width:767px){.detail-content{padding:16px}.option-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('addToCartForm');
    const quantity = document.getElementById('quantity');
    const totalPrice = document.getElementById('totalPrice');
    const basePrice = {{ (int) $menu->price }};
    const money = value => 'Rp' + new Intl.NumberFormat('id-ID').format(value);

    function updateTotal() {
        let extras = 0;
        form.querySelectorAll('input[name^="options["]:checked').forEach(input => {
            extras += Number(input.dataset.optionPrice || 0);
        });
        totalPrice.textContent = money((basePrice + extras) * Number(quantity.value || 1));
    }
    form.querySelectorAll('input[name^="options["]').forEach(input => input.addEventListener('change', updateTotal));
    document.getElementById('increaseQty').addEventListener('click', () => { quantity.value = Math.min(99, Number(quantity.value) + 1); updateTotal(); });
    document.getElementById('decreaseQty').addEventListener('click', () => { quantity.value = Math.max(1, Number(quantity.value) - 1); updateTotal(); });
    updateTotal();
});
</script>
@endpush
