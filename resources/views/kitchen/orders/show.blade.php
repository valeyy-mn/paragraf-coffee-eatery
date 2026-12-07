@extends('layouts.cashier')

@section('title', 'Detail Pesanan Dapur')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="container-fluid py-3">
    <a href="{{ route('kitchen.orders.index') }}" class="text-muted text-decoration-none">← Kembali ke antrean</a>

    <div class="content-card mt-3 p-3">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <h4 class="fw-bold">{{ $order->order_code }}</h4>
                <p class="text-muted">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                    · {{ $order->order_type === 'dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}
                </p>
            </div>
            <span class="badge text-bg-dark">{{ $order->order_status }}</span>
        </div>
        <hr>
        <h6 class="fw-bold">Daftar Menu</h6>
        @foreach($order->orderDetails as $detail)
            <div class="py-3 border-bottom">
                <strong>{{ $detail->quantity }} × {{ $detail->menu_name }}</strong>
                @if($detail->cup_size || $detail->milk_type)
                    <div class="small text-muted">{{ $detail->cup_size }} {{ $detail->milk_type }}</div>
                @endif
                @if($detail->extra_espresso)
                    <div class="small text-muted">+ Extra Espresso</div>
                @endif
                @if($detail->notes)
                    <div class="small text-danger">Catatan: {{ $detail->notes }}</div>
                @endif
            </div>
        @endforeach

        @if($order->notes)
            <div class="alert alert-light mt-3">Catatan pelanggan: {{ $order->notes }}</div>
        @endif

        @if($order->order_status === 'QUEUED')
            <form class="mt-3" method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="order_status" value="PROCESSING">
                <button class="btn btn-dark">Mulai Proses</button>
            </form>
        @elseif($order->order_status === 'PROCESSING')
            <form class="mt-3" method="POST" action="{{ route('kitchen.orders.status', $order) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="order_status" value="COMPLETED">
                <button class="btn btn-success">Tandai Selesai</button>
            </form>
        @endif
    </div>
</div>
@endsection
