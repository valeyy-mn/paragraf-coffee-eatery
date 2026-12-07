@extends('layouts.cashier')
@section('title','Riwayat Transaksi')
@section('page-title','Riwayat Transaksi')
@section('content')
<div class="container-fluid py-3"><h4 class="fw-bold mb-1">Riwayat Transaksi</h4><p class="text-muted small">Daftar pembayaran yang telah dikonfirmasi kasir.</p>
<form class="row g-2 mb-3"><div class="col-md-5"><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Cari kode pesanan / pelanggan"></div><div class="col-md-3"><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div><div class="col-md-2"><button class="btn btn-dark">Filter</button></div><div class="col-md-2"><a href="{{ route('cashier.transactions.index') }}" class="btn btn-outline-secondary">Reset</a></div></form>
<div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Waktu Bayar</th><th>Kode Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Nominal</th><th>Diverifikasi Oleh</th></tr></thead><tbody>
@forelse($payments as $payment)<tr><td>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td><td>{{ $payment->order?->order_code }}</td><td>{{ $payment->order?->customer_name }}</td><td>{{ $payment->paymentMethod?->name }}</td><td>Rp{{ number_format($payment->amount,0,',','.') }}</td><td>{{ $payment->verifier?->name ?? '-' }}</td></tr>@empty<tr><td colspan="6" class="text-center text-muted">Belum ada transaksi lunas.</td></tr>@endforelse
</tbody></table>{{ $payments->links() }}</div></div>
@endsection
