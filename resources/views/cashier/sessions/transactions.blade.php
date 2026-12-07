@extends('layouts.cashier')
@section('title','Kas Masuk dan Keluar')
@section('page-title','Pemasukan & Pengeluaran')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div><h4 class="fw-bold mb-1">Kas Masuk & Keluar</h4><p class="text-muted small mb-0">Sesi aktif sejak {{ $session->opened_at->format('d/m/Y H:i') }}</p></div>
        <a href="{{ route('cashier.sessions.close') }}" class="btn btn-dark">Tutup Kasir</a>
    </div>
    <div class="content-card mb-4">
        <h5 class="fw-bold mb-3">Tambah Transaksi Kas</h5>
        <form method="POST" action="{{ route('cashier.cash-transactions.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Jenis</label><select name="type" class="form-select" required><option value="IN">Uang Masuk</option><option value="OUT">Uang Keluar</option></select></div>
                <div class="col-md-3"><label class="form-label">Kategori</label><select name="category" class="form-select" required><option value="Penambahan Kas">Penambahan Kas</option><option value="Bahan Baku">Bahan Baku</option><option value="Operasional">Operasional</option><option value="Lainnya">Lainnya</option></select></div>
                <div class="col-md-3"><label class="form-label">Metode Dana</label><select name="payment_type" class="form-select" required><option value="CASH">Tunai (Kas Laci)</option><option value="NON_CASH">Non Tunai</option></select></div>
                <div class="col-md-3"><label class="form-label">Nominal (Rp)</label><input type="number" name="amount" min="1" step="1" class="form-control" required></div>
                <div class="col-md-8"><label class="form-label">Nama / Keterangan Transaksi</label><input name="description" class="form-control" maxlength="150" placeholder="Contoh: Pembelian es batu" required></div>
                <div class="col-md-4"><label class="form-label">Foto Nota (opsional)</label><input type="file" name="proof" class="form-control" accept="image/*"></div>
                <div class="col-12"><button class="btn btn-dark">Simpan Transaksi</button></div>
            </div>
        </form>
    </div>
    <div class="content-card table-responsive">
        <h5 class="fw-bold">Riwayat Transaksi Kas Sesi Ini</h5>
        <table class="table align-middle">
            <thead><tr><th>Waktu</th><th>Jenis</th><th>Keterangan</th><th>Metode</th><th>Nominal</th></tr></thead>
            <tbody>
            @forelse($transactions as $item)
                <tr>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge {{ $item->type==='IN'?'text-bg-success':'text-bg-danger' }}">{{ $item->type==='IN'?'Uang Masuk':'Uang Keluar' }}</span></td>
                    <td>{{ $item->description }}<small class="d-block text-muted">{{ $item->category }}</small></td>
                    <td>{{ $item->payment_type==='CASH'?'Tunai':'Non Tunai' }}</td>
                    <td class="fw-semibold">Rp{{ number_format($item->amount,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi kas tambahan.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $transactions->links() }}
    </div>
</div>
@endsection
