@extends('layouts.cashier')

@section('title', 'Dashboard Dapur')
@section('page-title', 'Dashboard Dapur')

@section('content')
<div class="container-fluid py-3">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="content-card h-100 p-3">
                <div class="text-muted small">Menunggu Diproses</div>
                <div class="fs-2 fw-bold">{{ $queuedCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100 p-3">
                <div class="text-muted small">Sedang Diproses</div>
                <div class="fs-2 fw-bold">{{ $processingCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100 p-3">
                <div class="text-muted small">Selesai Hari Ini</div>
                <div class="fs-2 fw-bold">{{ $completedToday }}</div>
            </div>
        </div>
    </div>

    <div class="content-card p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Pesanan Terbaru</h5>
                <p class="text-muted small mb-0">Ringkasan pesanan yang ditangani dapur/barista.</p>
            </div>
            <a href="{{ route('kitchen.orders.index') }}" class="btn btn-dark btn-sm">
                Lihat Antrean Pesanan
            </a>
        </div>

        @forelse($latestOrders as $order)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 border-bottom">
                <div>
                    <div class="fw-semibold">{{ $order->order_code }}</div>
                    <div class="small text-muted">
                        {{ $order->order_type === 'dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}
                        · {{ $order->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="small text-muted">
                        {{ $order->orderDetails->sum('quantity') }} item
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $order->order_status === 'QUEUED' ? 'text-bg-warning' : ($order->order_status === 'PROCESSING' ? 'text-bg-primary' : 'text-bg-success') }}">
                        {{ $order->order_status }}
                    </span>
                    <a href="{{ route('kitchen.orders.show', $order) }}" class="btn btn-outline-dark btn-sm">
                        Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4">
                Belum ada pesanan yang masuk ke dapur.
            </div>
        @endforelse
    </div>
</div>
@endsection
