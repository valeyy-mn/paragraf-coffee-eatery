@extends('layouts.cashier')

@section('title', 'Tambah Meja')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('cashier.tables.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Pengelolaan Meja
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Meja</h4>
        <p class="text-muted mb-0">
            Tambahkan meja baru untuk kebutuhan pemesanan pelanggan.
        </p>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 650px;">
        <div class="card-body p-4">

            <form action="{{ route('cashier.tables.store') }}"
                  method="POST">

                @csrf

                <div class="mb-4">
                    <label for="table_number" class="form-label fw-semibold">
                        Nomor Meja <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="table_number"
                        id="table_number"
                        class="form-control @error('table_number') is-invalid @enderror"
                        value="{{ old('table_number') }}"
                        placeholder="Contoh: A01"
                        maxlength="20"
                        required
                    >

                    @error('table_number')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Gunakan nomor meja yang unik, misalnya A01, A02, atau B01.
                    </small>
                </div>

                <div class="alert alert-light border small">
                    <i class="bi bi-info-circle me-1"></i>
                    QR Code akan dibuat secara otomatis setelah meja berhasil disimpan.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('cashier.tables.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-plus-lg me-1"></i>
                        Simpan Meja
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
