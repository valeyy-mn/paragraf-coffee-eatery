@extends('layouts.cashier')

@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Daftar Menu</h4>
        <p class="text-muted mb-0">
            Kelola makanan dan minuman Paragraf Coffee & Eatery.
        </p>
    </div>

    <a href="{{ route('cashier.menus.create') }}"
       class="btn btn-dark-custom">
        <i class="bi bi-plus-lg me-2"></i>
        Tambah Menu
    </a>
</div>

<div class="content-card">

    {{-- Filter --}}
    <form action="{{ route('cashier.menus.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama menu..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="availability" class="form-select">
                <option value="">Semua Status</option>

                <option value="available"
                    @selected(request('availability') === 'available')>
                    Tersedia
                </option>

                <option value="unavailable"
                    @selected(request('availability') === 'unavailable')>
                    Tidak Tersedia
                </option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark-custom flex-fill">
                <i class="bi bi-search"></i>
            </button>

            <a href="{{ route('cashier.menus.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>

    </form>

    {{-- Tabel menu --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($menus as $menu)

                    <tr>
                        <td>
                            {{ $menus->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($menu->image)
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    class="menu-thumbnail"
                                    alt="{{ $menu->name }}">
                            @else
                                <div class="menu-thumbnail d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $menu->name }}
                            </div>

                            <small class="text-muted">
                                {{ \Illuminate\Support\Str::limit($menu->description, 45) }}
                            </small>
                        </td>

                        <td>
                            {{ $menu->category->name ?? '-' }}
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($menu->is_available)
                                <span class="badge badge-active">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge badge-inactive">
                                    Tidak tersedia
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-1 flex-wrap">

                                {{-- Edit --}}
                                <a href="{{ route('cashier.menus.edit', $menu) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Toggle ketersediaan --}}
                                <form action="{{ route('cashier.menus.availability', $menu) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm {{ $menu->is_available ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="Ubah ketersediaan">
                                        <i class="bi {{ $menu->is_available ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <form action="{{ route('cashier.menus.destroy', $menu) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-cup-hot fs-2 text-muted"></i>

                            <p class="text-muted mt-2 mb-0">
                                Belum ada menu yang ditemukan.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $menus->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
