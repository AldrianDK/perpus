@extends('layouts.app')
@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')
@section('content')
<div class="page-header">
    <h1>Detail Anggota</h1>
    <p>Informasi lengkap mengenai anggota perpustakaan.</p>
</div>
<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span class="detail-label">Nama Anggota</span>
            <div class="detail-value">{{ $anggota->nama_anggota }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">Alamat</span>
            <div class="detail-value">{{ $anggota->alamat_anggota }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">Email</span>
            <div class="detail-value">{{ $anggota->email_anggota }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">No. Telepon</span>
            <div class="detail-value">{{ $anggota->no_hp_anggota }}</div>
        </div>
    </div>

    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
@endsection