@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="container-fluid py-4">

    {{-- Header Dashboard --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Kasir</h4>
        <p class="text-muted mb-0">
            Selamat datang kembali, {{ auth()->user()->name ?? 'Kasir' }}.
            Kelola aktivitas operasional Paragraf Coffee & Eatery.
        </p>
    </div>

    {{-- Informasi Selamat Datang --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: #353631; color: #fff;">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-2">
                Selamat Datang di Paragraf Coffee & Eatery
            </h5>
            <p class="mb-0" style="color: #E8E7E2;">
                Sistem pengelolaan pesanan, menu, meja, dan transaksi
                cafe dalam satu dashboard.
            </p>
        </div>
    </div>

    <div class="content-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="small text-muted">Sesi kasir aktif</div>
                <h5 class="fw-bold mb-1">Modal awal: Rp{{ number_format($session->opening_cash,0,',','.') }}</h5>
                <small class="text-muted">Dibuka {{ $session->opened_at->format('d/m/Y H:i') }}</small>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('cashier.cash-transactions.index') }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left-right me-1"></i> Kas Masuk/Keluar</a>
                <a href="{{ route('cashier.sessions.close') }}" class="btn btn-dark btn-sm"><i class="bi bi-calculator me-1"></i> Tutup Kasir</a>
            </div>
        </div>
    </div>

    {{-- Statistik Operasional --}}
    <div class="row g-3 mb-4">
        @foreach([['Pesanan Hari Ini',$ordersToday ?? 0],['Menunggu Pembayaran',$waitingPayments ?? 0],['Antrean Dapur',$queuedOrders ?? 0],['Penjualan Hari Ini','Rp'.number_format($salesToday ?? 0,0,',','.')]] as [$label,$value])
            <div class="col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><small class="text-muted">{{ $label }}</small><h4 class="fw-bold mt-2 mb-0">{{ $value }}</h4></div></div></div>
        @endforeach
    </div>

    {{-- Ringkasan Sistem --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Meja</p>
                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\CafeTable::count() }}
                            </h3>
                        </div>
                        <div class="fs-3" style="color: #77766E;">
                            <i class="bi bi-grid"></i>
                        </div>
                    </div>
                    <small class="text-muted">Meja terdaftar dalam sistem</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Meja Aktif</p>
                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\CafeTable::where('status', 'active')->count() }}
                            </h3>
                        </div>
                        <div class="fs-3 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <small class="text-muted">Meja yang dapat digunakan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Meja Nonaktif</p>
                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\CafeTable::where('status', 'inactive')->count() }}
                            </h3>
                        </div>
                        <div class="fs-3" style="color: #77766E;">
                            <i class="bi bi-slash-circle"></i>
                        </div>
                    </div>
                    <small class="text-muted">Meja yang sementara dinonaktifkan</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu Navigasi --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Menu Pengelolaan</h5>
        <p class="text-muted small">
            Pilih fitur yang ingin kamu kelola.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                <i class="bi bi-receipt fs-2 mb-3 d-block"></i><h6 class="fw-bold">Pesanan & Pembayaran</h6>
                <p class="text-muted small">Periksa pesanan masuk dan verifikasi pembayaran pelanggan.</p>
                <a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-dark btn-sm">Lihat Pesanan</a>
            </div></div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-tags fs-2 mb-3 d-block"
                       style="color: #77766E;"></i>
                    <h6 class="fw-bold">Kategori Menu</h6>
                    <p class="text-muted small">
                        Kelola kategori makanan dan minuman cafe.
                    </p>
                    <a href="{{ route('cashier.categories.index') }}"
                       class="btn btn-outline-dark btn-sm">
                        Kelola Kategori
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-cup-hot fs-2 mb-3 d-block"
                       style="color: #77766E;"></i>
                    <h6 class="fw-bold">Menu Produk</h6>
                    <p class="text-muted small">
                        Tambah, edit, dan kelola ketersediaan menu.
                    </p>
                    <a href="{{ route('cashier.menus.index') }}"
                       class="btn btn-outline-dark btn-sm">
                        Kelola Menu
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-grid-3x3-gap fs-2 mb-3 d-block"
                       style="color: #77766E;"></i>
                    <h6 class="fw-bold">Pengelolaan Meja</h6>
                    <p class="text-muted small">
                        Kelola meja cafe dan QR Code pelanggan.
                    </p>
                    <a href="{{ route('cashier.tables.index') }}"
                       class="btn btn-outline-dark btn-sm">
                        Kelola Meja
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
