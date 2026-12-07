@extends('layouts.cashier')
@section('title','Buka Kasir')
@section('page-title','Buka Sesi Kasir')
@section('content')
<div class="container py-3" style="max-width:760px">
    <div class="content-card">
        <h4 class="fw-bold">Buka Kasir</h4>
        <p class="text-muted">Masukkan modal awal sebelum memulai operasional. Satu akun hanya dapat memiliki satu sesi aktif.</p>
        <form method="POST" action="{{ route('cashier.sessions.open.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Kasir</label>
                <input class="form-control" value="{{ auth()->user()->name }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal dan Waktu Buka</label>
                <input class="form-control" value="{{ now()->format('d/m/Y H:i') }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Modal Awal (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="opening_cash" min="0" step="1" class="form-control" value="{{ old('opening_cash') }}" placeholder="Contoh: 100000" required>
                @error('opening_cash')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="opening_notes" class="form-control" rows="2">{{ old('opening_notes') }}</textarea>
            </div>
            <button class="btn btn-dark w-100">Mulai Sesi Kasir</button>
        </form>
    </div>
</div>
@endsection
