@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')

@section('content')
<div class="page-header">
    <h1>Tambah Anggota</h1>
    <p>Tambahkan anggota baru ke dalam sistem perpustakaan.</p>
</div>
<div class="form-card">
    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Anggota</label>
                <input type="text" name="nama_anggota" class="form-control" value="{{ old('nama_anggota') }}" placeholder="Masukkan nama anggota" required>
                @error('nama_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat_anggota" class="form-control" value="{{ old('alamat_anggota') }}" placeholder="Masukkan alamat anggota" required>
                @error('alamat_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_anggota" class="form-control" value="{{ old('email_anggota') }}" placeholder="Masukkan email anggota" required>
                @error('email_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="number" name="no_hp_anggota" class="form-control" value="{{ old('no_hp_anggota') }}" placeholder="Masukkan nomor telepon anggota" required>
                @error('no_hp_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection