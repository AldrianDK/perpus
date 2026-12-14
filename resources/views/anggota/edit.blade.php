@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="page-header">
    <h1>Edit Anggota</h1>
    <p>Perbarui informasi anggota yang sudah terdaftar.</p>
</div>
<div class="form-card">
    
    <form action="{{ route('anggota.update', $anggota->id_anggota) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Anggota</label>
                <input type="text" name="nama_anggota" class="form-control" value="{{ old('nama_anggota', $anggota->nama_anggota) }}" required>
                @error('nama_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat_anggota" class="form-control" value="{{ old('alamat_anggota', $anggota->alamat_anggota) }}" required>
                @error('alamat_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email_anggota" class="form-control" value="{{ old('email_anggota', $anggota->email_anggota) }}" required>
                @error('email_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="number" name="no_hp_anggota" class="form-control" value="{{ old('no_hp_anggota', $anggota->no_hp_anggota) }}" required>
                @error('no_hp_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
@endsection