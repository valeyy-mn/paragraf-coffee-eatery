
@extends('layouts.cashier')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')

@section('content')

<div class="mb-4">
    <a href="{{ route('cashier.menus.index') }}"
       class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke menu
    </a>

    <h4 class="fw-bold mt-3">Edit Menu</h4>

    <p class="text-muted">
        Perbarui informasi {{ $menu->name }}.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('cashier.menus.update', $menu) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Menu
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $menu->name) }}"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="category_id"
                            class="form-select"
                            required>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $menu->category_id) == $category->id)>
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
                        Harga
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>

                        <input type="number"
                               name="price"
                               class="form-control"
                               value="{{ old('price', $menu->price) }}"
                               min="0.01"
                               step="0.01"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description', $menu->description) }}</textarea>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Foto Menu
                    </label>

                    <div class="border rounded-3 p-3 text-center"
                         style="background:#F7F7F5">

                        @if($menu->image)
                            <img id="imagePreview"
                                 src="{{ asset('storage/' . $menu->image) }}"
                                 class="img-fluid rounded mb-3"
                                 style="max-height:180px;">
                        @else
                            <img id="imagePreview"
                                 src=""
                                 class="img-fluid rounded mb-3"
                                 style="max-height:180px;display:none;">
                        @endif

                        <input type="file"
                               name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp"
                               id="imageInput">

                        <small class="text-muted d-block mt-2">
                            Kosongkan jika tidak ingin mengganti foto.
                            Maksimal 2 MB.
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
                           @checked(old('is_available', $menu->is_available))>

                    <label class="form-check-label"
                           for="is_available">
                        Menu tersedia
                    </label>

                </div>

            </div>

        </div>

        @if(!empty($optionGroups))
            <hr class="my-4">
            <div class="mb-4">
                <h5 class="fw-bold mb-1">Pengaturan Extra & Pilihan Menu</h5>
                <p class="text-muted small mb-3">Hilangkan centang untuk menonaktifkan pilihan pada menu ini. Opsi yang dinonaktifkan tidak akan muncul ke pelanggan.</p>
                @foreach($optionGroups as $group)
                    @if(!$group['required'])
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="fw-semibold mb-2">{{ $group['label'] }}</div>
                        <div class="row g-2">
                            @foreach($group['options'] as $option)
                                <div class="col-md-6">
                                    <label class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="active_options[]" value="{{ $group['id'].'|'.$option['label'] }}" @checked(!($option['disabled'] ?? false))>
                                        <span class="form-check-label">{{ $option['label'] }} @if($option['price'] > 0)<small class="text-muted">(+Rp{{ number_format($option['price'],0,',','.') }})</small>@endif</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
                <small class="text-muted">Centang = aktif. Tidak dicentang = nonaktif.</small>
            </div>
        @endif

        <hr class="my-4">

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark-custom px-4">
                <i class="bi bi-save me-2"></i>
                Simpan Perubahan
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

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endpush
