@extends('layouts.cashier')
@section('title','Laporan Tutup Kasir')
@section('page-title','Laporan Tutup Kasir')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
        <a href="{{ auth()->user()->role==='admin' ? route('admin.cashier-sessions.index') : route('cashier.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        <button onclick="window.print()" class="btn btn-dark btn-sm"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
    </div>
    <div class="content-card mx-auto" style="max-width:900px" id="print-report">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">LAPORAN TUTUP KASIR</h3>
            <div class="fw-semibold">PARAGRAF COFFEE & EATERY</div>
            <small class="text-muted">Ringkasan sesi kasir</small>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><div>Nama Kasir: <strong>{{ $session->user->name }}</strong></div><div>Waktu Buka: {{ $session->opened_at->format('d/m/Y H:i') }}</div></div>
            <div class="col-md-6"><div>Status: <strong>{{ $session->status }}</strong></div><div>Waktu Tutup: {{ $session->closed_at?->format('d/m/Y H:i') ?? 'Belum ditutup' }}</div></div>
        </div>
        <hr>
        <h6 class="fw-bold">Rincian Penjualan</h6>
        <div class="row g-2">
            <div class="col-6">Penjualan Tunai</div><div class="col-6 text-end">Rp{{ number_format($cashSales,0,',','.') }}</div>
            <div class="col-6">Penjualan QRIS</div><div class="col-6 text-end">Rp{{ number_format($qrisSales,0,',','.') }}</div>
            <div class="col-6">Penjualan EDC</div><div class="col-6 text-end">Rp{{ number_format($edcSales,0,',','.') }}</div>
            @if($session->status==='CLOSED')
                <div class="col-6">QRIS aktual menurut settlement</div><div class="col-6 text-end">Rp{{ number_format($session->closing_qris_actual,0,',','.') }}</div>
                <div class="col-6">Selisih QRIS</div><div class="col-6 text-end fw-semibold {{ $session->qris_difference < 0 ? 'text-danger' : ($session->qris_difference > 0 ? 'text-success' : '') }}">Rp{{ number_format($session->qris_difference,0,',','.') }}</div>
                <div class="col-6">EDC aktual menurut mesin</div><div class="col-6 text-end">Rp{{ number_format($session->closing_edc_actual,0,',','.') }}</div>
                <div class="col-6">Selisih EDC</div><div class="col-6 text-end fw-semibold {{ $session->edc_difference < 0 ? 'text-danger' : ($session->edc_difference > 0 ? 'text-success' : '') }}">Rp{{ number_format($session->edc_difference,0,',','.') }}</div>
            @endif
            <div class="col-6 fw-bold">Total Penjualan</div><div class="col-6 text-end fw-bold">Rp{{ number_format($totalSales,0,',','.') }}</div>
        </div>
        <hr>
        <h6 class="fw-bold">Rincian Kas</h6>
        <div class="row g-2">
            <div class="col-6">Modal Awal</div><div class="col-6 text-end">Rp{{ number_format($session->opening_cash,0,',','.') }}</div>
            <div class="col-6">Pemasukan Tunai</div><div class="col-6 text-end">Rp{{ number_format($cashIn,0,',','.') }}</div>
            <div class="col-6">Pengeluaran Tunai</div><div class="col-6 text-end">Rp{{ number_format($cashOut,0,',','.') }}</div>
            <div class="col-6 fw-bold">Saldo Kas Seharusnya</div><div class="col-6 text-end fw-bold">Rp{{ number_format($expectedCash,0,',','.') }}</div>
            @if($session->status==='CLOSED')
                <div class="col-6">Uang Aktual di Laci</div><div class="col-6 text-end">Rp{{ number_format($session->closing_cash,0,',','.') }}</div>
                <div class="col-6 fw-bold">Selisih Kas</div><div class="col-6 text-end fw-bold {{ $session->cash_difference < 0 ? 'text-danger' : ($session->cash_difference > 0 ? 'text-success' : '') }}">Rp{{ number_format($session->cash_difference,0,',','.') }}</div>
            @endif
        </div>
        <hr>
        <h6 class="fw-bold">Detail Pemasukan & Pengeluaran</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Waktu</th><th>Jenis</th><th>Keterangan</th><th>Metode</th><th class="text-end">Nominal</th></tr></thead>
                <tbody>
                @forelse($transactions as $item)
                    <tr><td>{{ $item->created_at->format('d/m/Y H:i') }}</td><td>{{ $item->type==='IN'?'Masuk':'Keluar' }}</td><td>{{ $item->description }} ({{ $item->category }})</td><td>{{ $item->payment_type==='CASH'?'Tunai':'Non Tunai' }}</td><td class="text-end">Rp{{ number_format($item->amount,0,',','.') }}</td></tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada transaksi kas tambahan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($session->closing_notes)<div class="mt-3"><strong>Catatan tutup kasir:</strong> {{ $session->closing_notes }}</div>@endif
        <div class="row mt-5 text-center">
            <div class="col-6"><p>Kasir,</p><br><strong>{{ $session->user->name }}</strong></div>
            <div class="col-6"><p>Paragraf Coffee & Eatery,</p><br><strong>________________________</strong></div>
        </div>
        <small class="text-muted d-block text-center mt-4">Dicetak pada {{ now()->format('d/m/Y H:i') }}</small>
    </div>
</div>
@push('styles')
<style>
@media print {
    body { background:#fff !important; font-size:12px; }
    .sidebar, .topbar, .d-print-none { display:none !important; }
    .main-content { margin:0 !important; padding:0 !important; }
    #print-report { border:0 !important; box-shadow:none !important; max-width:100% !important; }
    @page { size:A4; margin:15mm; }
}
</style>
@endpush
@endsection
