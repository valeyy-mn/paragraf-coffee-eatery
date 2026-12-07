@extends('layouts.cashier')
@section('title', 'Pemesanan Manual')
@section('page-title', 'Pemesanan Manual')
@push('styles')
<style>
.manual-catalog-card{border:1px solid #E8E7E2;border-radius:14px;background:#fff;overflow:hidden;height:100%;transition:.15s}
.manual-catalog-card:hover{border-color:#77766E;transform:translateY(-2px)}
.manual-catalog-image{width:100%;height:145px;object-fit:cover;background:#F7F7F5}
.manual-catalog-placeholder{height:145px;background:#F7F7F5;display:grid;place-items:center;color:#C5C2B9;font-size:38px}
.manual-cart{position:sticky;top:16px}
.table-choice{border:1px solid #E8E7E2;border-radius:10px;padding:10px;display:flex;align-items:center;gap:8px;cursor:pointer}
.table-choice:has(input:checked){border-color:#353631;background:#F7F7F5}
.table-choice.disabled{opacity:.5;cursor:not-allowed;background:#f3f3f3}
.cart-item{border-bottom:1px solid #E8E7E2;padding:12px 0}
</style>
@endpush
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h4 class="fw-bold mb-1">Pemesanan Manual</h4><p class="text-muted small mb-0">Pilih menu seperti katalog pelanggan. Gunakan saat QR Code atau pemesanan pelanggan bermasalah.</p></div>
        <a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-secondary">Kembali ke Pesanan</a>
    </div>

    <form method="POST" action="{{ route('cashier.orders.manual.store') }}" id="manual-order-form">
        @csrf
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="content-card mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-7"><input type="search" id="menu-search" class="form-control" placeholder="Cari nama menu..."></div>
                        <div class="col-md-5"><select id="category-filter" class="form-select"><option value="">Semua kategori</option>@foreach($menus->pluck('category.name')->filter()->unique()->sort() as $category)<option value="{{ strtolower($category) }}">{{ $category }}</option>@endforeach</select></div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        <button type="button" class="btn btn-sm btn-dark category-chip" data-type="">Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-dark category-chip" data-type="food">Makanan</button>
                        <button type="button" class="btn btn-sm btn-outline-dark category-chip" data-type="drink">Minuman</button>
                    </div>
                </div>

                <div class="row g-3" id="menu-grid">
                    @foreach($menus as $menu)
                        <div class="col-6 col-md-4 col-lg-3 menu-grid-item"
                             data-name="{{ Str::lower($menu->name) }}"
                             data-category="{{ Str::lower($menu->category?->name ?? '') }}"
                             data-type="{{ $menu->menu_type }}">
                            <div class="manual-catalog-card">
                                @if($menu->image)
                                    <img src="{{ asset('storage/'.$menu->image) }}" class="manual-catalog-image" alt="{{ $menu->name }}" loading="lazy">
                                @else
                                    <div class="manual-catalog-placeholder"><i class="bi bi-cup-hot"></i></div>
                                @endif
                                <div class="p-2 p-md-3">
                                    <div class="small text-muted text-truncate">{{ $menu->category?->name }}</div>
                                    <div class="fw-semibold text-truncate" title="{{ $menu->name }}">{{ $menu->name }}</div>
                                    <div class="small text-muted mb-2">Pilih varian setelah ditambahkan</div>
                                    <button type="button" class="btn btn-dark btn-sm w-100 add-menu"
                                        data-id="{{ $menu->id }}" data-name="{{ $menu->name }}">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="no-menu-result" class="content-card text-center text-muted mt-3 d-none">Menu tidak ditemukan.</div>
            </div>

            <div class="col-xl-4">
                <div class="content-card manual-cart mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0"><i class="bi bi-basket me-2"></i>Keranjang</h5>
                        <span class="badge text-bg-dark" id="cart-count">0 item</span>
                    </div>
                    <div id="cart-items"><div class="text-muted small py-4 text-center">Belum ada menu dipilih. Klik tombol Tambah pada kartu menu.</div></div>
                    <div class="d-flex justify-content-between border-top pt-3 mt-2 fw-bold"><span>Estimasi Total</span><span id="cart-total">Rp0</span></div>
                    @error('items')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>

                <div class="content-card mb-3">
                    <h5 class="fw-bold mb-3">Detail Pelanggan</h5>
                    <label class="form-label">Nama pelanggan *</label>
                    <input name="customer_name" class="form-control mb-2" value="{{ old('customer_name') }}" required maxlength="100">
                    <label class="form-label">WhatsApp</label>
                    <input name="customer_whatsapp" class="form-control mb-3" value="{{ old('customer_whatsapp') }}" maxlength="25" placeholder="Opsional">
                    <label class="form-label">Jenis pesanan *</label>
                    <select name="order_type" id="order_type" class="form-select mb-3" required>
                        <option value="dine_in" @selected(old('order_type','dine_in')==='dine_in')>Dine In</option>
                        <option value="takeaway" @selected(old('order_type')==='takeaway')>Takeaway</option>
                    </select>
                    <div id="table-selection">
                        <label class="form-label fw-semibold">Pilih meja yang kosong *</label>
                        <div class="row g-2">
                            @forelse($tables as $table)
                                @php($free = $table->occupancy_status === 'AVAILABLE')
                                <div class="col-6">
                                    <label class="table-choice {{ $free ? '' : 'disabled' }}">
                                        <input type="radio" name="table_id" value="{{ $table->id }}" {{ $free ? '' : 'disabled' }} @checked((string)old('table_id')===(string)$table->id)>
                                        <span><strong>{{ $table->table_number }}</strong><small class="d-block {{ $free ? 'text-success' : 'text-danger' }}">{{ $free ? 'Kosong' : ($table->occupancy_status==='OCCUPIED' ? 'Terisi' : 'Perlu dibersihkan') }}</small></span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12"><div class="alert alert-warning small mb-0">Belum ada meja aktif.</div></div>
                            @endforelse
                        </div>
                        <small class="text-muted d-block mt-2">Meja terisi tidak dapat dipilih. Jika pelanggan hanya memesan untuk dibawa pulang, pilih Takeaway.</small>
                        @error('table_id')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <label class="form-label mt-3">Catatan pesanan</label>
                    <textarea name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                </div>

                <div class="content-card">
                    <h5 class="fw-bold mb-3">Pembayaran</h5>
                    <label class="form-label">Metode pembayaran *</label>
                    <select name="payment_method_id" class="form-select mb-2" required>
                        <option value="">Pilih metode</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method->id }}" @selected((string)old('payment_method_id')===(string)$method->id)>{{ $method->name }}</option>
                        @endforeach
                    </select>
                    <label class="form-label">Referensi transaksi</label>
                    <input name="transaction_reference" class="form-control mb-2" value="{{ old('transaction_reference') }}" maxlength="100" placeholder="Opsional untuk QRIS / EDC">
                    <div class="alert alert-warning small mt-3">Pesanan akan langsung masuk antrean dapur setelah disimpan. Pastikan pembayaran sudah diterima atau dikonfirmasi.</div>
                    <button type="submit" id="submit-order" class="btn btn-dark w-100"><i class="bi bi-check-circle me-1"></i>Simpan Pesanan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<template id="cart-row-template">
    <div class="cart-item">
        <div class="d-flex justify-content-between gap-2">
            <strong class="cart-name small"></strong>
            <button type="button" class="btn btn-sm text-danger remove-item p-0"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="row g-2 mt-1">
            <div class="col-6"><select class="form-select form-select-sm cup-size"><option value="Medium">Medium</option><option value="Large">Large</option></select></div>
            <div class="col-6"><select class="form-select form-select-sm milk-type"><option value="Normal Milk">Normal Milk</option><option value="Oat Milk">Oat Milk</option></select></div>
            <div class="col-5"><input type="number" min="1" max="99" value="1" class="form-control form-control-sm quantity"></div>
            <div class="col-7 d-flex align-items-center"><div class="form-check"><input type="checkbox" class="form-check-input extra-espresso"><label class="form-check-label small">Extra Espresso</label></div></div>
            <div class="col-12"><input class="form-control form-control-sm item-note" placeholder="Catatan item (opsional)" maxlength="500"></div>
            <div class="col-12 text-end"><strong class="line-total small">Rp0</strong></div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const menus = @json($menus->map(fn($menu) => ['id'=>$menu->id,'name'=>$menu->name])->values());
    const cart = [];
    const cartRoot = document.getElementById('cart-items');
    const template = document.getElementById('cart-row-template');
    const rupiah = n => 'Rp' + Number(n).toLocaleString('id-ID');
    const priceFor = item => {
        let price = item.cup === 'Large' ? (item.milk === 'Oat Milk' ? 38000 : 30000) : (item.milk === 'Oat Milk' ? 31000 : 25000);
        if (item.extra) price += 5000;
        return price;
    };
    const refreshCart = () => {
        cartRoot.innerHTML = '';
        let total = 0, qty = 0;
        if (!cart.length) cartRoot.innerHTML = '<div class="text-muted small py-4 text-center">Belum ada menu dipilih.</div>';
        cart.forEach((item, i) => {
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('.cart-item');
            row.querySelector('.cart-name').textContent = item.name;
            const cup = row.querySelector('.cup-size'), milk = row.querySelector('.milk-type'), quantity = row.querySelector('.quantity'), extra = row.querySelector('.extra-espresso'), note = row.querySelector('.item-note');
            cup.value=item.cup; milk.value=item.milk; quantity.value=item.quantity; extra.checked=item.extra; note.value=item.note;
            cup.name=`items[${i}][cup_size]`; milk.name=`items[${i}][milk_type]`; quantity.name=`items[${i}][quantity]`; extra.name=`items[${i}][extra_espresso]`; note.name=`items[${i}][notes]`;
            const menuInput=document.createElement('input'); menuInput.type='hidden'; menuInput.name=`items[${i}][menu_id]`; menuInput.value=item.id; row.appendChild(menuInput);
            const update=()=>{item.cup=cup.value;item.milk=milk.value;item.quantity=Math.max(1,Math.min(99,Number(quantity.value||1)));item.extra=extra.checked;item.note=note.value;row.querySelector('.line-total').textContent=rupiah(priceFor(item)*item.quantity);};
            [cup,milk,quantity,extra,note].forEach(el=>el.addEventListener('change',()=>{update();refreshTotalsOnly();}));
            quantity.addEventListener('input',()=>{update();refreshTotalsOnly();});
            row.querySelector('.remove-item').addEventListener('click',()=>{cart.splice(i,1);refreshCart();});
            update(); total += priceFor(item)*item.quantity; qty += item.quantity; cartRoot.appendChild(row);
        });
        document.getElementById('cart-count').textContent=qty+' item';
        document.getElementById('cart-total').textContent=rupiah(total);
        syncMenuButtons();
    };
    const refreshTotalsOnly=()=>{let total=0,qty=0;cart.forEach(item=>{total+=priceFor(item)*item.quantity;qty+=item.quantity;});document.getElementById('cart-count').textContent=qty+' item';document.getElementById('cart-total').textContent=rupiah(total);};
    const syncMenuButtons=()=>document.querySelectorAll('.add-menu').forEach(btn=>{const exists=cart.some(item=>String(item.id)===btn.dataset.id);btn.disabled=exists;btn.innerHTML=exists?'<i class="bi bi-check me-1"></i>Ditambahkan':'<i class="bi bi-plus-lg me-1"></i>Tambah';});
    document.querySelectorAll('.add-menu').forEach(btn=>btn.addEventListener('click',()=>{
        if(cart.some(item=>String(item.id)===btn.dataset.id)) return;
        const menu=menus.find(m=>String(m.id)===btn.dataset.id);
        cart.push({id:menu.id,name:menu.name,cup:'Medium',milk:'Normal Milk',quantity:1,extra:false,note:''});
        refreshCart();
    }));
    const applyFilter=()=>{
        const term=document.getElementById('menu-search').value.toLowerCase();
        const cat=document.getElementById('category-filter').value;
        const type=document.querySelector('.category-chip.active')?.dataset.type ?? '';
        let shown=0;
        document.querySelectorAll('.menu-grid-item').forEach(card=>{
            const match=card.dataset.name.includes(term)&&(!cat||card.dataset.category===cat)&&(!type||card.dataset.type===type);
            card.classList.toggle('d-none',!match); if(match)shown++;
        });
        document.getElementById('no-menu-result').classList.toggle('d-none',shown>0);
    };
    document.getElementById('menu-search').addEventListener('input',applyFilter);
    document.getElementById('category-filter').addEventListener('change',applyFilter);
    document.querySelectorAll('.category-chip').forEach(btn=>btn.addEventListener('click',()=>{
        document.querySelectorAll('.category-chip').forEach(b=>b.classList.replace('btn-dark','btn-outline-dark'));
        btn.classList.replace('btn-outline-dark','btn-dark');applyFilter();
    }));
    const orderType=document.getElementById('order_type'), tableSelection=document.getElementById('table-selection');
    const syncTable=()=>{const dine=orderType.value==='dine_in';tableSelection.classList.toggle('d-none',!dine);tableSelection.querySelectorAll('input[name="table_id"]').forEach(input=>input.required=dine);};
    orderType.addEventListener('change',syncTable);syncTable();
    document.getElementById('manual-order-form').addEventListener('submit',e=>{
        if(!cart.length){e.preventDefault();alert('Tambahkan minimal satu menu ke keranjang.');return;}
        if(orderType.value==='dine_in'&&!document.querySelector('input[name="table_id"]:checked')){e.preventDefault();alert('Pilih meja yang kosong.');return;}
        document.getElementById('submit-order').disabled=true;
        document.getElementById('submit-order').textContent='Menyimpan...';
    });
    refreshCart();
});
</script>
@endsection
