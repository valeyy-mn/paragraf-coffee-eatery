
@extends('customer.layouts.app')

@section('title', 'Menu - Paragraf Coffee & Eatery')

@push('styles')
<style>
    .menu-hero {
        position: relative;
        overflow: hidden;
        background: #353631;
        color: #fff;
        border-radius: 20px;
        padding: 34px;
    }

    .menu-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.055);
        right: -65px;
        top: -100px;
    }

    .hero-label {
        color: #C5C2B9;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 600;
    }

    .hero-title {
        font-size: clamp(25px, 4vw, 38px);
        font-weight: 700;
        line-height: 1.2;
        max-width: 480px;
    }

    .hero-description {
        color: #E8E7E2;
        font-size: 14px;
        max-width: 450px;
    }

    .table-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 30px;
        padding: 9px 15px;
        font-size: 12px;
    }

    .cart-button {
        background: #353631;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 11px 17px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .cart-button:hover {
        background: #77766E;
        color: white;
    }

    .cart-count {
        background: #E8E7E2;
        color: #353631;
        border-radius: 20px;
        padding: 3px 8px;
        margin-left: 5px;
        font-size: 11px;
    }

    .search-wrapper {
        position: relative;
    }

    .search-wrapper .form-control {
        border: 1px solid #E8E7E2;
        border-radius: 12px;
        padding: 13px 15px 13px 43px;
        font-size: 13px;
        background: #fff;
    }

    .search-wrapper .form-control:focus {
        border-color: #77766E;
        box-shadow: 0 0 0 3px rgba(119,118,110,.12);
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #77766E;
        z-index: 3;
    }

    .tracking-search-card{background:#fff;border:1px solid #E8E7E2;border-radius:15px;padding:15px;margin-bottom:20px}
    .tracking-search-card .form-control{border-color:#E8E7E2;font-size:13px;min-width:0}
    .tracking-search-card .btn{background:#353631;color:#fff;font-size:12px;font-weight:700;white-space:nowrap}
    .tracking-search-label{font-size:11px;font-weight:700;color:#353631;margin-bottom:8px;display:block}
    .filter-caption{font-size:11px;color:#77766E;margin-bottom:9px}
    .bestseller-pill{border-color:#C5C2B9;background:#F7F7F5;color:#353631}
    .bestseller-pill.active{background:#353631;color:#fff;border-color:#353631}
    .bestseller-tag{position:absolute;top:9px;left:9px;background:#353631;color:#fff;border-radius:20px;padding:5px 8px;font-size:9px;font-weight:700;z-index:2}

    .menu-type-scroll { display:flex; gap:9px; overflow-x:auto; padding:2px 0 10px; scrollbar-width:none; }
    .menu-type-scroll::-webkit-scrollbar { display:none; }
    .menu-type-pill { flex-shrink:0; display:inline-flex; align-items:center; gap:7px; text-decoration:none; border:1px solid #E8E7E2; background:#fff; color:#77766E; border-radius:12px; padding:10px 15px; font-size:12px; font-weight:600; transition:.2s; }
    .menu-type-pill:hover,.menu-type-pill.active { background:#353631; color:#fff; border-color:#353631; }

    .category-scroll {
        display: flex;
        gap: 9px;
        overflow-x: auto;
        padding: 3px 0 10px;
        scrollbar-width: none;
    }

    .category-scroll::-webkit-scrollbar {
        display: none;
    }

    .category-pill {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        border: 1px solid #E8E7E2;
        background: #fff;
        color: #77766E;
        border-radius: 30px;
        padding: 9px 17px;
        font-size: 12px;
        font-weight: 500;
        transition: .2s;
    }

    .category-pill:hover,
    .category-pill.active {
        background: #353631;
        color: #fff;
        border-color: #353631;
    }

    .menu-card {
        height: 100%;
        background: #fff;
        border: 1px solid #E8E7E2;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(53,54,49,.08);
    }

    .menu-image-wrapper {
        position: relative;
        overflow: hidden;
        background: #E8E7E2;
        aspect-ratio: 4 / 3;
    }

    .menu-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s;
    }

    .menu-card:hover .menu-image {
        transform: scale(1.04);
    }

    .menu-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #77766E;
        font-size: 35px;
    }

    .menu-category {
        color: #77766E;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .8px;
    }

    .menu-name {
        font-size: 14px;
        font-weight: 700;
        color: #353631;
        text-decoration: none;
        display: block;
        margin: 6px 0;
    }

    .menu-name:hover {
        color: #77766E;
    }

    .menu-description {
        color: #77766E;
        font-size: 11px;
        line-height: 1.6;
        min-height: 35px;
    }

    .menu-price {
        font-size: 14px;
        font-weight: 700;
        color: #353631;
    }

    .detail-button {
        display: block;
        text-align: center;
        background: #353631;
        color: white;
        text-decoration: none;
        border-radius: 9px;
        padding: 9px;
        font-size: 11px;
        font-weight: 600;
        transition: .2s;
    }

    .detail-button:hover {
        background: #77766E;
        color: white;
    }

    .empty-menu {
        background: white;
        border: 1px dashed #C5C2B9;
        border-radius: 16px;
        padding: 55px 20px;
        text-align: center;
    }

    @media(max-width: 576px) {
        .menu-hero {
            padding: 25px 21px;
            border-radius: 16px;
        }

        .hero-title {
            font-size: 27px;
        }

        .menu-card {
            border-radius: 13px;
        }

        .menu-description {
            min-height: 48px;
        }

        .menu-card-body {
            padding: 11px !important;
        }

        .menu-price {
            font-size: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="customer-container">

    {{-- TRACKING PESANAN --}}
    <form action="{{ route('customer.tracking.lookup') }}" method="POST" class="tracking-search-card">
        @csrf
        <label for="home_order_code" class="tracking-search-label">LACAK PESANAN</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-receipt"></i></span>
            <input type="text" id="home_order_code" name="order_code" class="form-control border-start-0"
                   placeholder="Masukkan nomor pesanan" maxlength="40" autocomplete="off" required>
            <button class="btn px-3" type="submit"><i class="bi bi-search me-1"></i> Lacak</button>
        </div>
        @error('order_code')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
    </form>

    {{-- HERO --}}
    <section class="menu-hero mb-4">
        <div class="position-relative" style="z-index: 1;">
            <div class="hero-label mb-3">
                PARAGRAF COFFEE & EATERY
            </div>

            <h1 class="hero-title mb-3">
                Good food,<br>
                good coffee,<br>
                good moments.
            </h1>

            <p class="hero-description mb-4">
                Temukan pilihan makanan dan minuman favoritmu
                dan nikmati setiap momen bersama kami.
            </p>

            <span class="table-indicator">
                <i class="bi bi-geo-alt"></i>
                Kamu berada di Meja {{ $table->table_number }}
            </span>
        </div>
    </section>

    {{-- HEADER MENU DAN KERANJANG --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Explore Our Menu</h5>
            <small class="text-muted-custom">
                Pilih menu favoritmu hari ini.
            </small>
        </div>

        <a href="{{ route('customer.order.cart', ['token' => $table->qr_token]) }}"
           class="cart-button text-decoration-none">
            <i class="bi bi-bag me-1"></i>
            Keranjang
            <span class="cart-count">{{ $cartCount ?? 0 }}</span>
        </a>
    </div>

    {{-- SEARCH --}}
    <form action="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
          method="GET"
          class="mb-4">

        <div class="search-wrapper">
            <i class="bi bi-search search-icon"></i>

            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Cari makanan atau minuman..."
                value="{{ request('search') }}"
            >
        </div>

        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
        @if(request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
    </form>

    {{-- FILTER JENIS MENU --}}
    <section class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0">Jenis Menu</h6>
            <small class="text-muted-custom">Pilih makanan atau minuman</small>
        </div>
        <div class="menu-type-scroll">
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'search'=>request('search')])) }}"
               class="menu-type-pill {{ !request('type') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'type'=>'food','search'=>request('search')])) }}"
               class="menu-type-pill {{ request('type') === 'food' ? 'active' : '' }}"><i class="bi bi-egg-fried"></i> Makanan</a>
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'type'=>'drink','search'=>request('search')])) }}"
               class="menu-type-pill {{ request('type') === 'drink' ? 'active' : '' }}"><i class="bi bi-cup-hot"></i> Minuman</a>
        </div>
    </section>

    {{-- KATEGORI TERMASUK BESTSELLER TERPISAH BERDASARKAN JENIS --}}
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Kategori</h6>
            @if(request('search') || request('category') || request('type'))
                <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}" class="small text-muted-custom text-decoration-none">Reset filter</a>
            @endif
        </div>
        <div class="category-scroll">
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'type'=>request('type'),'search'=>request('search')])) }}"
               class="category-pill {{ !request('category') ? 'active' : '' }}">Semua Kategori</a>
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'category'=>'bestseller_food','search'=>request('search')])) }}"
               class="category-pill bestseller-pill {{ request('category') === 'bestseller_food' ? 'active' : '' }}"><i class="bi bi-star-fill me-1"></i> Bestseller Makanan</a>
            <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'category'=>'bestseller_drink','search'=>request('search')])) }}"
               class="category-pill bestseller-pill {{ request('category') === 'bestseller_drink' ? 'active' : '' }}"><i class="bi bi-star-fill me-1"></i> Bestseller Minuman</a>
            @foreach($categories as $category)
                <a href="{{ route('customer.order.table', array_filter(['token'=>$table->qr_token,'category'=>$category->id,'type'=>request('type'),'search'=>request('search')])) }}"
                   class="category-pill {{ request('category') == $category->id ? 'active' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </section>

    {{-- MENU LIST --}}
    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="fw-bold mb-1">Our Menu</h6>
                <small class="text-muted-custom">
                    {{ $menus->count() }} menu ditemukan
                </small>
            </div>
        </div>

        <div class="row g-3">
            @forelse($menus as $menu)
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="menu-card">

                        {{-- IMAGE --}}
                        <div class="menu-image-wrapper">
                            @if($menu->is_bestseller)
                                <span class="bestseller-tag"><i class="bi bi-star-fill me-1"></i>BESTSELLER</span>
                            @endif
                            @if($menu->image)
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="menu-image"
                                    loading="lazy"
                                >
                            @else
                                <div class="menu-image-placeholder">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                            @endif
                        </div>

                        {{-- INFORMATION --}}
                        <div class="menu-card-body p-3">

                            <div class="menu-category">
                                {{ $menu->category->name }}
                            </div>

                            <a href="{{ route('customer.order.menu.show', [
                                'token' => $table->qr_token,
                                'menu' => $menu->id
                            ]) }}"
                               class="menu-name">
                                {{ $menu->name }}
                            </a>

                            <p class="menu-description mb-3">
                                {{ \Illuminate\Support\Str::limit($menu->description, 55) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="menu-price">
                                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('customer.order.menu.show', [
                                'token' => $table->qr_token,
                                'menu' => $menu->id
                            ]) }}"
                               class="detail-button">
                                Lihat Detail
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-menu">
                        <i class="bi bi-search fs-1 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Menu Tidak Ditemukan
                        </h6>

                        <p class="text-muted small mb-3">
                            Coba gunakan kata kunci atau kategori lainnya.
                        </p>

                        <a href="{{ route('customer.order.table', ['token' => $table->qr_token]) }}"
                           class="detail-button d-inline-block px-4">
                            Tampilkan Semua Menu
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
