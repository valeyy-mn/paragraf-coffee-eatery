@extends('layouts.cashier')
@section('title','Manajemen Pengguna')
@section('page-title','Manajemen Pengguna')
@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="fw-bold mb-1">Manajemen Akun</h4><p class="text-muted small mb-0">Kelola akun admin, kasir, dan dapur.</p></div><a href="{{ route('admin.users.create') }}" class="btn btn-dark">Tambah Pengguna</a></div>
    <form class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, email"></div><div class="col-md-3"><select name="role" class="form-select"><option value="">Semua role</option>@foreach(['admin'=>'Admin','cashier'=>'Kasir','kitchen'=>'Dapur'] as $key=>$label)<option value="{{ $key }}" @selected(request('role')===$key)>{{ $label }}</option>@endforeach</select></div><div class="col-md-3"><button class="btn btn-outline-dark">Filter</button> <a href="{{ route('admin.users.index') }}" class="btn btn-link">Reset</a></div></form>
    <div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->username }}</td><td>{{ $user->email }}</td><td>{{ strtoupper($user->role) }}</td><td>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="d-flex gap-1"><a href="{{ route('admin.users.edit',$user) }}" class="btn btn-sm btn-outline-dark">Edit</a><form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Hapus/nonaktifkan akun ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-muted">Belum ada pengguna.</td></tr>@endforelse
    </tbody></table>{{ $users->links() }}</div>
</div>
@endsection
