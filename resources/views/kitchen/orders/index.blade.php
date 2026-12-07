@extends('layouts.cashier')

@section('title', 'Antrean Pesanan')
@section('page-title', 'Antrean Pesanan Dapur')

@section('content')
<div class="container-fluid py-3">
    <div id="kitchen-new-order-alert" class="alert alert-info d-none align-items-center justify-content-between" role="alert">
        <div><i class="bi bi-bell-fill me-2"></i><strong id="kitchen-alert-message">Ada pesanan baru!</strong></div>
        <button type="button" class="btn-close" aria-label="Tutup" onclick="document.getElementById('kitchen-new-order-alert').classList.add('d-none')"></button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Ringkasan Antrean</h5>
            <p class="text-muted small mb-0">Pesanan yang sudah dikonfirmasi pembayarannya akan muncul di sini.</p>
        </div>
        <span class="small text-muted"><i class="bi bi-arrow-repeat me-1"></i>Memperbarui otomatis</span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="content-card p-3 h-100">
            <div class="small text-muted">Menunggu Diproses</div>
            <div class="fs-3 fw-bold" id="queued-count">{{ $queuedCount }}</div>
        </div></div>
        <div class="col-md-4"><div class="content-card p-3 h-100">
            <div class="small text-muted">Sedang Diproses</div>
            <div class="fs-3 fw-bold">{{ $processingCount }}</div>
        </div></div>
        <div class="col-md-4"><div class="content-card p-3 h-100">
            <div class="small text-muted">Selesai Hari Ini</div>
            <div class="fs-3 fw-bold">{{ $completedToday }}</div>
        </div></div>
    </div>

    <div class="content-card p-3">
        <form method="GET" action="{{ route('kitchen.orders.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari kode pesanan...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="QUEUED" @selected(request('status') === 'QUEUED')>Menunggu</option>
                    <option value="PROCESSING" @selected(request('status') === 'PROCESSING')>Diproses</option>
                    <option value="COMPLETED" @selected(request('status') === 'COMPLETED')>Selesai</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-dark" type="submit">Filter</button>
                <a href="{{ route('kitchen.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        @forelse($orders as $order)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 border-bottom">
                <div>
                    <div class="fw-bold">{{ $order->order_code }}</div>
                    <div class="small text-muted">
                        {{ $order->order_type === 'dine_in' ? 'Meja '.($order->cafeTable?->table_number ?? '-') : 'Takeaway' }}
                        · {{ $order->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="small text-muted">{{ $order->orderDetails->sum('quantity') }} item</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $order->order_status === 'QUEUED' ? 'text-bg-warning' : ($order->order_status === 'PROCESSING' ? 'text-bg-primary' : 'text-bg-success') }}">
                        {{ $order->order_status === 'QUEUED' ? 'MENUNGGU' : ($order->order_status === 'PROCESSING' ? 'DIPROSES' : 'SELESAI') }}
                    </span>
                    <a href="{{ route('kitchen.orders.show', $order) }}" class="btn btn-outline-dark btn-sm">Lihat Detail</a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4">Belum ada pesanan sesuai filter.</div>
        @endforelse

        <div class="mt-3">{{ $orders->links() }}</div>
    </div>
</div>
@endsection

@push('scripts')
@if(!request()->filled('status') && !request()->filled('q'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const knownIds = new Set(@json($knownQueuedOrderIds));
    const alertBox = document.getElementById('kitchen-new-order-alert');
    const alertMessage = document.getElementById('kitchen-alert-message');
    const queuedCount = document.getElementById('queued-count');
    let audioContext = null;
    let isFirstPoll = true;

    // Browser memerlukan interaksi pengguna sebelum suara notifikasi dapat diputar.
    const unlockAudio = () => {
        if (!audioContext) {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (AudioContextClass) audioContext = new AudioContextClass();
        }
        if (audioContext && audioContext.state === 'suspended') audioContext.resume();
    };
    document.addEventListener('click', unlockAudio, { once: true });

    function playKitchenNotification() {
        if (!audioContext || audioContext.state !== 'running') return;
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(880, audioContext.currentTime);
        oscillator.frequency.setValueAtTime(1175, audioContext.currentTime + 0.14);
        gain.gain.setValueAtTime(0.0001, audioContext.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.18, audioContext.currentTime + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.42);
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.45);
    }

    async function checkNewKitchenOrders() {
        try {
            const response = await fetch(@json(route('kitchen.notifications')), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok) return;
            const data = await response.json();
            if (queuedCount) queuedCount.textContent = data.count;

            const newOrders = (data.orders || []).filter(order => !knownIds.has(String(order.id)));
            (data.orders || []).forEach(order => knownIds.add(String(order.id)));

            if (isFirstPoll) {
                isFirstPoll = false;
                return;
            }

            if (newOrders.length > 0) {
                const firstOrder = newOrders[0];
                alertMessage.textContent = newOrders.length === 1
                    ? 'Pesanan baru ' + firstOrder.code + ' masuk ke antrean!'
                    : newOrders.length + ' pesanan baru masuk ke antrean!';
                alertBox.classList.remove('d-none');
                alertBox.classList.add('d-flex');
                playKitchenNotification();

                // Muat ulang antrean agar pesanan baru langsung tampil.
                window.setTimeout(() => window.location.reload(), 1800);
            }
        } catch (error) {
            // Polling akan mencoba lagi pada interval berikutnya.
        }
    }

    window.setInterval(checkNewKitchenOrders, 8000);
});
</script>
@endif
@endpush
