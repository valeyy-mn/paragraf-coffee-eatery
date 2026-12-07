@extends('layouts.cashier')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')
<div class="mb-4">
    <a href="{{ route('cashier.categories.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke kategori
    </a>
    <h4 class="fw-bold mt-3">Tambah Kategori</h4>
    <p class="text-muted">Tentukan nama kategori dan kelompok menu.</p>
</div>

<div class="content-card">
    <form action="{{ route('cashier.categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                   placeholder="Contoh: Coffee, Non-Coffee, Main Course, Snack"
                   maxlength="100" required>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kelompok Kategori <span class="text-danger">*</span></label>
            <select name="category_type" class="form-select" required>
                <option value="">Pilih kelompok kategori</option>
                <option value="food" @selected(old('category_type') === 'food')>Makanan</option>
                <option value="drink" @selected(old('category_type') === 'drink')>Minuman</option>
            </select>
            <small class="text-muted">Kelompok ini menentukan kategori muncul pada filter Makanan atau Minuman pelanggan.</small>
            @error('category_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"
                      placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>
            @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-check form-switch mb-4">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   id="is_active" @checked(old('is_active', true))>
            <label class="form-check-label" for="is_active">Kategori aktif</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark-custom px-4">Simpan Kategori</button>
            <a href="{{ route('cashier.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
