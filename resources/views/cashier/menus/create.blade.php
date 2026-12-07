
@extends('layouts.cashier')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu')

@section('content')

<div class="mb-4">
    <a href="{{ route('cashier.menus.index') }}"
       class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke menu
    </a>

    <h4 class="fw-bold mt-3">Tambah Menu Baru</h4>

    <p class="text-muted">
        Lengkapi informasi makanan atau minuman.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('cashier.menus.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Menu <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Cafe Latte"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori <span class="text-danger">*</span>
                    </label>

                    <select name="category_id"
                            class="form-select"
                            required>

                        <option value="">Pilih kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Menu <span class="text-danger">*</span></label>
                    <select name="menu_type" class="form-select" required>
                        <option value="food" @selected(old('menu_type', isset($menu) ? $menu->menu_type : 'drink') === 'food')>Makanan</option>
                        <option value="drink" @selected(old('menu_type', isset($menu) ? $menu->menu_type : 'drink') === 'drink')>Minuman</option>
                    </select>
                    <small class="text-muted">Digunakan untuk filter makanan dan minuman.</small>
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_bestseller" value="0">
                    <input class="form-check-input" type="checkbox" name="is_bestseller" value="1"
                           id="is_bestseller" @checked(old('is_bestseller', isset($menu) ? $menu->is_bestseller : false))>
                    <label class="form-check-label fw-semibold" for="is_bestseller">Tandai sebagai Bestseller</label>
                    <small class="d-block text-muted">Bestseller akan dikelompokkan sebagai Bestseller Makanan atau Bestseller Minuman.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Harga <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>

                        <input type="number"
                               name="price"
                               class="form-control"
                               value="{{ old('price') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="Contoh: 25000"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Deskripsi menu...">{{ old('description') }}</textarea>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Foto Menu
                    </label>

                    <div class="border rounded-3 p-3 text-center"
                         style="background:#F7F7F5">

                        <img id="imagePreview"
                             src=""
                             class="img-fluid rounded mb-3"
                             style="max-height:180px;display:none;">

                        <div id="imagePlaceholder" class="py-4">
                            <i class="bi bi-image fs-1 text-muted"></i>

                            <p class="small text-muted mt-2">
                                Preview foto menu
                            </p>
                        </div>

                        <input type="file"
                               name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp"
                               id="imageInput">

                        <small class="text-muted d-block mt-2">
                            JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </small>

                    </div>

                </div>

                <div class="form-check form-switch mt-4">

                    <input type="hidden" name="is_available" value="0">

                    <input class="form-check-input"
                           type="checkbox"
                           name="is_available"
                           value="1"
                           id="is_available"
                           @checked(old('is_available', true))>

                    <label class="form-check-label"
                           for="is_available">
                        Menu tersedia
                    </label>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark-custom px-4">
                <i class="bi bi-save me-2"></i>
                Simpan Menu
            </button>

            <a href="{{ route('cashier.menus.index') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('imagePlaceholder');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
    });
</script>
@endpush
