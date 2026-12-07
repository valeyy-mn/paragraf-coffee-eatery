@extends('layouts.cashier')
@section('title','Dashboard Admin')
@section('page-title','Dashboard Admin')
@section('content')
<div class="container-fluid py-3">
    <div class="mb-4"><h4 class="fw-bold mb-1">Dashboard Admin / Owner</h4><p class="text-muted small">Ringkasan operasional Paragraf Coffee & Eatery.</p></div>
    <div class="row g-3 mb-4">
        @foreach([['Pesanan Hari Ini',$ordersToday,'receipt'],['Menunggu Verifikasi',$pendingPayments,'hourglass-split'],['Penjualan Hari Ini','Rp'.number_format($paidToday,0,',','.'),'cash-stack'],['Pengguna Aktif',$activeUsers,'people']] as [$label,$value,$icon])
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><div><small class="text-muted">{{ $label }}</small><h3 class="fw-bold mt-2 mb-0">{{ $value }}</h3></div><i class="bi bi-{{ $icon }} fs-2 text-secondary"></i></div></div></div>
        @endforeach
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><a class="btn btn-dark w-100 py-3" href="{{ route('admin.users.index') }}">Manajemen Pengguna</a></div>
        <div class="col-md-4"><a class="btn btn-outline-dark w-100 py-3" href="{{ route('admin.reports.index') }}">Laporan Penjualan</a></div>
        <div class="col-md-4"><a class="btn btn-outline-dark w-100 py-3" href="{{ route('admin.activities.index') }}">Riwayat Aktivitas</a></div>
    </div>
    <div class="content-card table-responsive">
        <h6 class="fw-bold mb-3">Pesanan Terbaru</h6>
        <table class="table align-middle"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead><tbody>
        @forelse($recentOrders as $order)<tr><td>{{ $order->order_code }}</td><td>{{ $order->customer_name }}</td><td>Rp{{ number_format($order->total,0,',','.') }}</td><td>{{ $order->order_status }}</td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">Belum ada transaksi.</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
