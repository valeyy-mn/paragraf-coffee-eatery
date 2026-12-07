@extends('layouts.cashier')
@section('title','Tutup Kasir')
@section('page-title','Tutup Kasir')
@section('content')
<div class="container-fluid py-3">
    <div class="content-card mb-3">
        <h4 class="fw-bold">Konfirmasi Tutup Kasir</h4>
        <p class="text-muted">Periksa ringkasan sesi, hitung uang fisik di laci, lalu masukkan jumlah aktual.</p>
        <div class="row g-3">
            <div class="col-md-3"><small class="text-muted">Kasir</small><div class="fw-semibold">{{ $session->user->name }}</div></div>
            <div class="col-md-3"><small class="text-muted">Waktu Buka</small><div class="fw-semibold">{{ $session->opened_at->format('d/m/Y H:i') }}</div></div>
            <div class="col-md-3"><small class="text-muted">Modal Awal</small><div class="fw-semibold">Rp{{ number_format($session->opening_cash,0,',','.') }}</div></div>
            <div class="col-md-3"><small class="text-muted">Total Penjualan</small><div class="fw-semibold">Rp{{ number_format($totalSales,0,',','.') }}</div></div>
        </div>
    </div>
    <div class="content-card mb-3">
        <h5 class="fw-bold">Rincian Penjualan</h5>
        <div class="row g-2">
            <div class="col-md-4">Tunai <strong class="float-end">Rp{{ number_format($cashSales,0,',','.') }}</strong></div>
            <div class="col-md-4">QRIS <strong class="float-end">Rp{{ number_format($qrisSales,0,',','.') }}</strong></div>
            <div class="col-md-4">EDC <strong class="float-end">Rp{{ number_format($edcSales,0,',','.') }}</strong></div>
        </div>
        <hr>
        <h5 class="fw-bold">Kas Masuk / Keluar</h5>
        <div class="mb-2">Pemasukan tunai <strong class="float-end text-success">+Rp{{ number_format($cashIn,0,',','.') }}</strong></div>
        <div class="mb-2">Pengeluaran tunai <strong class="float-end text-danger">-Rp{{ number_format($cashOut,0,',','.') }}</strong></div>
        <div class="mb-2 text-muted small">Pemasukan non-tunai: Rp{{ number_format($otherIn,0,',','.') }} · Pengeluaran non-tunai: Rp{{ number_format($otherOut,0,',','.') }}</div>
        <hr>
        <div class="d-flex justify-content-between align-items-center"><span class="fw-bold">Saldo kas seharusnya</span><h4 class="fw-bold mb-0">Rp{{ number_format($expectedCash,0,',','.') }}</h4></div>
    </div>
    <div class="content-card">
        <form method="POST" action="{{ route('cashier.sessions.close.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Uang aktual di laci (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="closing_cash" min="0" step="1" class="form-control" value="{{ old('closing_cash') }}" required placeholder="Hitung uang fisik lalu masukkan nominal">
                @error('closing_cash')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <hr>
            <h5 class="fw-bold mb-1">Pengecekan Pembayaran Non-Tunai</h5>
            <p class="text-muted small">Masukkan nominal yang tercatat pada aplikasi/settlement QRIS dan mesin EDC. Sistem akan membandingkannya dengan total pembayaran di Paragraf.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pendapatan QRIS aktual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="closing_qris_actual" min="0" step="1" class="form-control" value="{{ old('closing_qris_actual', $qrisSales) }}" required>
                    <div class="form-text">Menurut sistem: Rp{{ number_format($qrisSales,0,',','.') }}</div>
                    @error('closing_qris_actual')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pendapatan EDC aktual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="closing_edc_actual" min="0" step="1" class="form-control" value="{{ old('closing_edc_actual', $edcSales) }}" required>
                    <div class="form-text">Menurut sistem: Rp{{ number_format($edcSales,0,',','.') }}</div>
                    @error('closing_edc_actual')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3"><label class="form-label">Catatan tutup kasir</label><textarea name="closing_notes" class="form-control" rows="2"></textarea></div>
            <div class="alert alert-warning small">Setelah sesi ditutup, kasir tidak dapat menambahkan atau mengubah transaksi pada sesi ini. Pastikan nominal uang aktual sudah benar.</div>
            <button class="btn btn-danger" onclick="return confirm('Yakin ingin menutup sesi kasir? Setelah ditutup, sesi tidak dapat dibuka kembali.')">Konfirmasi Tutup Kasir</button>
            <a href="{{ route('cashier.cash-transactions.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
