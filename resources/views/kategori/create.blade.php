@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
@section('content')
<div class="page-header">
    <h1>Tambah Kategori</h1>
    <p>Tambahkan kategori buku baru ke dalam perpustakaan.</p>
</div>
<div class="form-card">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}" placeholder="Masukkan nama kategori" required>
                @error('nama_kategori')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection