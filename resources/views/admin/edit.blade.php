@extends('layouts.app')

@section('title', 'Edit Admin')
@section('page-title', 'Edit Admin')

@section('content')
<div class="page-header">
    <h1>Edit Admin</h1>
    <p>Perbarui informasi admin yang sudah terdaftar.</p>
</div>
<div class="form-card">
    
    <form action="{{ route('admin.update', $admin->id_admin) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username_admin" class="form-control" value="{{ old('username_admin', $admin->username_admin) }}" required>
                @error('username_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Admin</label>
                <input type="text" name="nama_admin" class="form-control" value="{{ old('nama_admin', $admin->nama_admin) }}" required>
                @error('nama_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_admin" class="form-control" value="{{ old('email_admin', $admin->email_admin) }}" required>
                @error('email_admin')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection