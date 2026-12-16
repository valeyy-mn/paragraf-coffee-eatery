@extends('layouts.cashier')

@section('title', 'Detail Pesanan Dapur')
@section('page-title', 'Detail Pesanan')

@section('content')
@php
    $isQueued = $order->order_status === 'QUEUED';
    $isProcessing = $order->order_status === 'PROCESSING';
    $isCompleted = $order->order_status === 'COMPLETED';
@endphp

<div class="container-fluid py-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <a href="{{ route('kitchen.orders.index') }}" class="text-muted text-decoration-none">
        ← Kembali ke antrean
    </a>

    <div class="content-card mt-3 p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
                <div class="text-muted small mb-1">DETAIL PESANAN</div>
                <h4 class="fw-bold mb-1">{{ $order->order_code }}</h4>
                <p class="text-muted mb-0">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                    · {{ $order->order_type === 'dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}
                </p>
            </div>
            <span class="badge {{ $isQueued ? 'text-bg-warning' : ($isProcessing ? 'text-bg-primary' : 'text-bg-success') }} px-3 py-2">
                {{ $isQueued ? 'Menunggu Diproses' : ($isProcessing ? 'Sedang Diproses' : 'Selesai') }}
            </span>
        </div>

        <hr class="my-4">

        <h6 class="fw-bold mb-3">Lacak Proses Pesanan</h6>
        <div class="row g-3 text-center">
            <div class="col-4">
                <div class="rounded-3 border p-3 h-100 {{ !$isQueued ? 'border-success bg-success-subtle' : 'bg-light' }}">
                    <div class="fs-4 mb-2">
                        <i class="bi {{ !$isQueued ? 'bi-check-circle-fill text-success' : 'bi-receipt text-secondary' }}"></i>
                    </div>
                    <div class="fw-semibold small">Pesanan Diterima</div>
                    <div class="small {{ !$isQueued ? 'text-success' : 'text-muted' }}">
                        {{ !$isQueued ? 'Selesai' : 'Menunggu' }}
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="rounded-3 border p-3 h-100 {{ $isProcessing || $isCompleted ? 'border-primary bg-primary-subtle' : 'bg-light' }}">
                    <div class="fs-4 mb-2">
                        <i class="bi {{ $isProcessing || $isCompleted ? 'bi-check-circle-fill text-primary' : 'bi-hourglass-split text-secondary' }}"></i>
                    </div>
                    <div class="fw-semibold small">Sedang Diproses</div>
                    <div class="small {{ $isProcessing ? 'text-primary fw-semibold' : (($isCompleted) ? 'text-success' : 'text-muted') }}">
                        {{ $isProcessing ? 'Sedang berlangsung' : ($isCompleted ? 'Selesai' : 'Menunggu') }}
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="rounded-3 border p-3 h-100 {{ $isCompleted ? 'border-success bg-success-subtle' : 'bg-light' }}">
                    <div class="fs-4 mb-2">
                        <i class="bi {{ $isCompleted ? 'bi-check-circle-fill text-success' : 'bi-flag text-secondary' }}"></i>
                    </div>
                    <div class="fw-semibold small">Pesanan Selesai</div>
                    <div class="small {{ $isCompleted ? 'text-success fw-semibold' : 'text-muted' }}">
                        {{ $isCompleted ? 'Selesai' : 'Menunggu' }}
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <h6 class="fw-bold">Daftar Menu</h6>
        @foreach($order->orderDetails as $detail)
            <div class="py-3 border-bottom">
                <strong>
                    {{ $detail->quantity }} × {{ $detail->menu_name }}
                    @if(!empty($detail->selected_options))
                        <div class="small text-muted">
                            {{ collect($detail->selected_options)->pluck('label')->implode(' • ') }}
                        </div>
                    @endif
                </strong>
                @if($detail->notes)
                    <div class="small text-danger">Catatan: {{ $detail->notes }}</div>
                @endif
            </div>
        @endforeach

        @if($order->notes)
            <div class="alert alert-light mt-3 mb-0">
                <strong>Catatan pelanggan:</strong> {{ $order->notes }}
            </div>
        @endif

        <div class="mt-4">
            @if($isQueued)
                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="order_status" value="PROCESSING">
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        <i class="bi bi-play-fill me-1"></i> Mulai Proses
                    </button>
                </form>
            @elseif($isProcessing)
                <form method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="order_status" value="COMPLETED">
                    <button type="submit" class="btn btn-success w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Tandai Selesai
                    </button>
                </form>
            @else
                <div class="alert alert-success text-center mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Pesanan ini sudah selesai diproses.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
