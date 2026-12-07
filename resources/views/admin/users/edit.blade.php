@extends('layouts.cashier')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('content')
<div class="container-fluid py-3"><a href="{{ route('admin.users.index') }}" class="text-muted">← Kembali</a><div class="content-card mt-3">
<h4 class="fw-bold mb-3">{{ $user->exists ? 'Edit Akun' : 'Tambah Akun' }}</h4>
<form method="POST" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}">@csrf @if($user->exists) @method('PUT') @endif
<div class="row g-3"><div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$user->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username',$user->username) }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required></div>
<div class="col-md-6"><label class="form-label">Role</label><select name="role" class="form-select" required>@foreach(['admin'=>'Admin / Owner','cashier'=>'Kasir','kitchen'=>'Dapur / Barista'] as $key=>$label)<option value="{{ $key }}" @selected(old('role',$user->role)===$key)>{{ $label }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}></div>
<div class="col-md-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" {{ $user->exists ? '' : 'required' }}></div>
<div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active',$user->exists ? $user->is_active : true))><label class="form-check-label" for="is_active">Akun aktif</label></div></div></div>
<div class="mt-4"><button class="btn btn-dark">Simpan</button><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a></div></form></div></div>
@endsection
