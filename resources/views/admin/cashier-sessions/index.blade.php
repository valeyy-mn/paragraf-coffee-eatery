@extends('layouts.cashier')
@section('title','Riwayat Tutup Kasir')
@section('page-title','Riwayat Tutup Kasir')
@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Riwayat Sesi Kasir</h4>
    <p class="text-muted small">Admin dapat memantau sesi buka/tutup dan laporan setiap kasir.</p>
    <form class="row g-2 mb-3">
        <div class="col-md-4"><select name="status" class="form-select"><option value="">Semua Status</option><option value="OPEN" @selected(request('status')==='OPEN')>Masih Buka</option><option value="CLOSED" @selected(request('status')==='CLOSED')>Sudah Tutup</option></select></div>
        <div class="col-md-4"><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
        <div class="col-md-4 d-flex gap-2"><button class="btn btn-dark">Filter</button><a href="{{ route('admin.cashier-sessions.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="content-card table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kasir</th><th>Waktu Buka</th><th>Waktu Tutup</th><th>Modal Awal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($sessions as $session)
                <tr><td class="fw-semibold">{{ $session->user->name }}</td><td>{{ $session->opened_at->format('d/m/Y H:i') }}</td><td>{{ $session->closed_at?->format('d/m/Y H:i') ?? '-' }}</td><td>Rp{{ number_format($session->opening_cash,0,',','.') }}</td><td><span class="badge {{ $session->status==='OPEN'?'text-bg-warning':'text-bg-success' }}">{{ $session->status }}</span></td><td><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.cashier-sessions.show',$session) }}">Lihat Laporan</a></td></tr>
            @empty<tr><td colspan="6" class="text-center text-muted">Belum ada sesi kasir.</td></tr>@endforelse
            </tbody>
        </table>
        {{ $sessions->links() }}
    </div>
</div>
@endsection
