@extends('layouts.app')
@section('title', 'Detail Petugas')
@section('page-title', 'Detail Petugas')
@section('content')
<div class="page-header">
    <h1>Detail Petugas</h1>
    <p>Informasi lengkap mengenai petugas perpustakaan.</p>
</div>
<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span class="detail-label">Nama Petugas</span>
            <div class="detail-value">{{ $petugas->nama_petugas }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">Email</span>
            <div class="detail-value">{{ $petugas->email_petugas }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">No. Telepon</span>
            <div class="detail-value">{{ $petugas->no_hp_petugas }}</div>
        </div>
    </div>
    <br>
    <a href="{{ route('petugas.index') }}" class="btn btn-secondary">Kembali</a>
@endsection