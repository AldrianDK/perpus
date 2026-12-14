@extends('layouts.app')

@section('title', 'Tambah Admin')
@section('page-title', 'Tambah Admin')

@section('content')
<div class="page-header">
    <h1>Tambah Admin</h1>
    <p>Tambahkan admin baru ke dalam sistem perpustakaan.</p>
</div>
<div class="form-card">
    <form action="{{ route('admin.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username_admin" class="form-control" value="{{ old('username_admin') }}" placeholder="Masukkan username admin" required>
                @error('username_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Admin</label>
                <input type="text" name="nama_admin" class="form-control" value="{{ old('nama_admin') }}" placeholder="Masukkan nama admin" required>
                @error('nama_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_admin" class="form-control" value="{{ old('email_admin') }}" placeholder="Masukkan email admin" required>
                @error('email_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password_admin" class="form-control" placeholder="Masukkan password admin" required>
                @error('password_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection