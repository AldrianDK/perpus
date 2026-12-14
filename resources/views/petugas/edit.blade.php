@extends('layouts.app')
@section('title', 'Edit Petugas')
@section('page-title', 'Edit Petugas')
@section('content')
<div class="page-header">
    <h1>Edit Petugas</h1>
    <p>Perbarui informasi petugas yang sudah terdaftar.</p>
</div>
<div class="form-card">
    <form action="{{ route('petugas.update', $petugas->id_petugas) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Petugas</label>
                <input type="text" name="nama_petugas" class="form-control" value="{{ old('nama_petugas', $petugas->nama_petugas) }}" required>
                @error('nama_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_petugas" class="form-control" value="{{ old('email_petugas', $petugas->email_petugas) }}" required>
                @error('email_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="number" name="no_hp_petugas" class="form-control" value="{{ old('no_hp_petugas', $petugas->no_hp_petugas) }}" required>
                @error('no_hp_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('petugas.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection