@extends('layouts.cashier')

@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kategori Menu</h4>
        <p class="text-muted mb-0">Kelola kategori makanan dan minuman.</p>
    </div>
    <a href="{{ route('cashier.categories.create') }}" class="btn btn-dark-custom">
        <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
    </a>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Kelompok</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Menu</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td>
                            @if($category->category_type === 'food')
                                <span class="badge bg-warning-subtle text-dark">Makanan</span>
                            @else
                                <span class="badge bg-info-subtle text-dark">Minuman</span>
                            @endif
                        </td>
                        <td>{{ $category->description ?: '-' }}</td>
                        <td>{{ $category->menus_count }} menu</td>
                        <td>
                            @if($category->is_active)
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge badge-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('cashier.categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('cashier.categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-tags fs-2 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada kategori.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
