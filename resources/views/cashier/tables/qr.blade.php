@extends('layouts.cashier')

@section('title', 'QR Code Meja')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('cashier.tables.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Pengelolaan Meja
        </a>

        <h4 class="fw-bold mt-3 mb-1">QR Code Meja</h4>
        <p class="text-muted mb-0">
            QR Code untuk meja {{ $table->table_number }}.
        </p>
    </div>

    <div class="card border-0 shadow-sm"
         style="max-width: 500px;">

        <div class="card-body text-center p-4">

            <div class="mb-3">
                <span class="badge bg-success-subtle text-success">
                    {{ $table->status === 'active' ? 'Meja Aktif' : 'Meja Nonaktif' }}
                </span>
            </div>

            <h3 class="fw-bold">
                Meja {{ $table->table_number }}
            </h3>

            <p class="text-muted small">
                Scan QR Code untuk membuka halaman pemesanan.
            </p>

            <div class="my-4">
                <img
                    src="{{ $qrImage }}"
                    alt="QR Code Meja {{ $table->table_number }}"
                    style="width: 280px; max-width: 100%;"
                >
            </div>

            <div class="bg-light rounded p-3 text-break small mb-3">
                {{ $url }}
            </div>

            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <button onclick="window.print()"
                        class="btn btn-dark">
                    <i class="bi bi-printer me-1"></i>
                    Cetak QR Code
                </button>

                <a href="{{ $qrImage }}"
                   download="QR-Meja-{{ $table->table_number }}.svg"
                   class="btn btn-outline-dark">
                    <i class="bi bi-download me-1"></i>
                    Unduh QR
                </a>
            </div>

        </div>
    </div>

</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    .card, .card * {
        visibility: visible;
    }

    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
    }

    .btn, a {
        display: none !important;
    }
}
</style>
@endsection

