@extends('layouts.app')
@section('title', 'Tambah Petugas')
@section('page-title', 'Tambah Petugas')
@section('content')
<div class="page-header">
    <h1>Tambah Petugas</h1>
    <p>Form untuk menambahkan petugas baru ke dalam sistem.</p>
</div>
<div class="form-card">
    <form action="{{ route('petugas.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Petugas</label>
                <input type="text" name="nama_petugas" class="form-control" value="{{ old('nama_petugas') }}" placeholder="Masukkan nama petugas" required>
                @error('nama_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_petugas" class="form-control" value="{{ old('email_petugas') }}" placeholder="Masukkan email petugas" required>
                @error('email_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="number" name="no_hp_petugas" class="form-control" value="{{ old('no_hp_petugas') }}" placeholder="Masukkan nomor telepon petugas" required>
                @error('no_hp_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('petugas.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection