
@extends('layouts.cashier')

@section('title', 'Edit Meja')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('cashier.tables.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Pengelolaan Meja
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Meja</h4>
        <p class="text-muted mb-0">
            Perbarui informasi meja {{ $table->table_number }}.
        </p>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 650px;">
        <div class="card-body p-4">

            <form action="{{ route('cashier.tables.update', $table) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="table_number" class="form-label fw-semibold">
                        Nomor Meja <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="table_number"
                        id="table_number"
                        class="form-control @error('table_number') is-invalid @enderror"
                        value="{{ old('table_number', $table->table_number) }}"
                        maxlength="20"
                        required
                    >

                    @error('table_number')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Nomor meja harus unik dan maksimal 20 karakter.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Meja</label>

                    <div>
                        @if($table->status === 'active')
                            <span class="badge bg-success-subtle text-success">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <small class="text-muted">
                        Untuk mengubah status, gunakan tombol pada halaman daftar meja.
                    </small>
                </div>

                <div class="alert alert-light border small">
                    <i class="bi bi-shield-check me-1"></i>
                    Token QR meja tidak akan berubah ketika nomor meja diedit.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('cashier.tables.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
