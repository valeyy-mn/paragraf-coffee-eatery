@extends('layouts.cashier')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="mb-4">
    <a href="{{ route('cashier.categories.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke kategori
    </a>
    <h4 class="fw-bold mt-3">Edit Kategori</h4>
    <p class="text-muted">Perbarui informasi kategori {{ $category->name }}.</p>
</div>

<div class="content-card">
    <form action="{{ route('cashier.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $category->name) }}" maxlength="100" required>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kelompok Kategori <span class="text-danger">*</span></label>
            <select name="category_type" class="form-select" required>
                <option value="food" @selected(old('category_type', $category->category_type) === 'food')>Makanan</option>
                <option value="drink" @selected(old('category_type', $category->category_type) === 'drink')>Minuman</option>
            </select>
            <small class="text-muted">Tidak dapat dipindahkan jika masih ada menu yang jenisnya berbeda.</small>
            @error('category_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
            @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-check form-switch mb-4">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   id="is_active" @checked(old('is_active', $category->is_active))>
            <label class="form-check-label" for="is_active">Kategori aktif</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark-custom px-4">Simpan Perubahan</button>
            <a href="{{ route('cashier.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
