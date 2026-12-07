@extends('layouts.cashier')
@section('title', 'Pengelolaan Meja')
@section('page-title', 'Pengelolaan Meja')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Pengelolaan Meja</h4>
            <p class="text-muted small mb-0">Pantau meja yang tersedia, sedang digunakan, dan perlu dibersihkan.</p>
        </div>
        <a href="{{ route('cashier.tables.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg me-1"></i>Tambah Meja</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Meja',$summary['total'],'bi-grid'],
            ['Kosong',$summary['available'],'bi-check-circle'],
            ['Terisi',$summary['occupied'],'bi-people'],
            ['Perlu Dibersihkan',$summary['cleaning'],'bi-stars'],
            ['Pesanan Hari Ini',$summary['today_orders'],'bi-receipt']
        ] as [$label,$value,$icon])
            <div class="col-6 col-md">
                <div class="content-card h-100 p-3">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <h3 class="fw-bold mb-0">{{ $value }}</h3>
                        <i class="bi {{ $icon }} fs-4 text-secondary"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap gap-3 small mb-3">
        <span><span class="badge rounded-pill" style="background:#e5efe8;color:#386447">●</span> Kosong</span>
        <span><span class="badge rounded-pill" style="background:#f8e4e4;color:#a33b3b">●</span> Terisi</span>
        <span><span class="badge rounded-pill" style="background:#fff1d6;color:#936313">●</span> Perlu dibersihkan</span>
        <span><span class="badge rounded-pill bg-secondary">●</span> Nonaktif</span>
    </div>

    <div class="row g-3">
        @forelse($tables as $table)
            @php
                $occupied = $table->occupancy_status === 'OCCUPIED';
                $cleaning = $table->occupancy_status === 'NEEDS_CLEANING';
                $inactive = $table->status !== 'active';
                $statusLabel = $inactive ? 'Nonaktif' : ($occupied ? 'Terisi' : ($cleaning ? 'Perlu Dibersihkan' : 'Kosong'));
                $tone = $inactive ? 'secondary' : ($occupied ? 'danger' : ($cleaning ? 'warning' : 'success'));
            @endphp
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="content-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small">Nomor Meja</div>
                            <h4 class="fw-bold mb-0">{{ $table->table_number }}</h4>
                        </div>
                        <span class="badge text-bg-{{ $tone }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><div class="rounded p-2" style="background:#F7F7F5"><small class="text-muted d-block">Pesanan hari ini</small><strong>{{ $table->today_orders_count }}</strong></div></div>
                        <div class="col-6"><div class="rounded p-2" style="background:#F7F7F5"><small class="text-muted d-block">Pesanan aktif</small><strong>{{ $table->active_orders_count }}</strong></div></div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('cashier.tables.qr',$table) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-qr-code me-1"></i>QR</a>
                        <a href="{{ route('cashier.tables.edit',$table) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        @if(!$inactive && $occupied)
                            <form method="POST" action="{{ route('cashier.tables.occupancy',$table) }}" onsubmit="return confirm('Tandai meja ini perlu dibersihkan?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="occupancy_status" value="NEEDS_CLEANING">
                                <button class="btn btn-sm btn-outline-warning">Selesai Digunakan</button>
                            </form>
                        @elseif(!$inactive && $cleaning)
                            <form method="POST" action="{{ route('cashier.tables.occupancy',$table) }}" onsubmit="return confirm('Meja sudah dibersihkan dan siap digunakan?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="occupancy_status" value="AVAILABLE">
                                <button class="btn btn-sm btn-success">Tandai Kosong</button>
                            </form>
                        @endif
                        @if(!$occupied && !$cleaning)
                            <form method="POST" action="{{ route('cashier.tables.status',$table) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary">{{ $inactive ? 'Aktifkan' : 'Nonaktifkan' }}</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="content-card text-center text-muted py-5">Belum ada meja terdaftar.</div></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $tables->links() }}</div>
</div>
@endsection
