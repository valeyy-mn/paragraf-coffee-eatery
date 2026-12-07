@extends('layouts.cashier')
@section('title','Riwayat Aktivitas')
@section('page-title','Riwayat Aktivitas')
@section('content')
<div class="container-fluid py-3"><h4 class="fw-bold">Riwayat Aktivitas Operasional</h4><p class="text-muted small">Catatan perubahan status pesanan oleh kasir dan dapur.</p>
<form class="row g-2 mb-3"><div class="col-md-6"><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Cari kode pesanan atau aktivitas"></div><div class="col-md-2"><button class="btn btn-dark">Cari</button></div></form>
<div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Waktu</th><th>Pesanan</th><th>Pengguna</th><th>Status</th><th>Keterangan</th></tr></thead><tbody>@forelse($activities as $activity)<tr><td>{{ $activity->created_at?->format('d/m/Y H:i:s') }}</td><td>{{ $activity->order?->order_code ?? '-' }}</td><td>{{ $activity->user?->name ?? 'Pelanggan / Sistem' }}</td><td>{{ $activity->status }}</td><td>{{ $activity->notes }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">Belum ada aktivitas.</td></tr>@endforelse</tbody></table>{{ $activities->links() }}</div></div>
@endsection
