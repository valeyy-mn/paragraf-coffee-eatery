@extends('layouts.cashier')
@section('title', 'Pesanan & Pembayaran')
@section('page-title', 'Pesanan & Pembayaran')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div><h4 class="fw-bold mb-1">Pesanan Masuk</h4><p class="text-muted small mb-0">Periksa pesanan, pembayaran, dan antrean operasional.</p></div>
        @if(auth()->user()->role === 'cashier')
            <a href="{{ route('cashier.orders.manual.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-circle me-1"></i> Buat Pesanan Manual
            </a>
        @endif
    </div>
    <form class="row g-2 mb-3">
        <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan / nama pelanggan"></div>
        <div class="col-md-3"><select class="form-select" name="status"><option value="">Semua status</option>@foreach(['WAITING_PAYMENT'=>'Menunggu Pembayaran','QUEUED'=>'Antrean Dapur','PROCESSING'=>'Diproses','COMPLETED'=>'Selesai','CANCELLED'=>'Dibatalkan'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-2"><input type="date" class="form-control" name="date" value="{{ request('date') }}"></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-dark flex-fill">Filter</button><a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="content-card table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Meja / Tipe</th><th>Total</th><th>Pembayaran</th><th>Status Pesanan</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                @php($payment=$order->payments->sortByDesc('id')->first())
                <tr>
                    <td class="fw-semibold">{{ $order->order_code }}<small class="d-block text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>{{ $order->customer_name ?? '-' }}</td>
                    <td>{{ $order->order_type==='dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}</td>
                    <td>Rp{{ number_format($order->total,0,',','.') }}</td>
                    <td>{{ $payment?->paymentMethod?->name ?? '-' }}<small class="d-block text-muted">{{ $payment?->payment_status ?? '-' }}</small></td>
                    <td><span class="badge text-bg-light">{{ $order->order_status }}</span></td>
                    <td><a href="{{ route('cashier.orders.show',$order) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
