@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')

<div class="page-header">
    <h1>Detail Pengembalian</h1>
    <p>Informasi lengkap transaksi pengembalian buku.</p>
</div>

<div class="detail-card">

    <h2 style="color: #1e3a5f; font-size: 20px; margin-bottom: 15px;">
        Informasi Pengembalian
    </h2>

    <div class="detail-grid">

        <!-- ID Pengembalian -->
        <div class="detail-item">
            <span class="detail-label">ID Pengembalian</span>
            <div class="detail-value">
                {{ $pengembalian->id_pengembalian }}
            </div>
        </div>

        <!-- ID Peminjaman -->
        <div class="detail-item">
            <span class="detail-label">ID Peminjaman</span>
            <div class="detail-value">
                #{{ $pengembalian->detail->peminjaman->id_peminjaman ?? '-' }}
            </div>
        </div>

        <!-- Anggota -->
        <div class="detail-item">
            <span class="detail-label">Nama Anggota</span>
            <div class="detail-value">
                {{ $pengembalian->detail->peminjaman->anggota->nama_anggota ?? '-' }}
            </div>
        </div>

        <!-- Buku -->
        <div class="detail-item">
            <span class="detail-label">Nama Buku</span>
            <div class="detail-value">
                {{ $pengembalian->detail->buku->judul_buku ?? '-' }}
            </div>
        </div>

        <!-- Petugas -->
        <div class="detail-item">
            <span class="detail-label">Nama Petugas</span>
            <div class="detail-value">
                {{ $pengembalian->petugas->nama_petugas ?? '-' }}
            </div>
        </div>

        <!-- Tanggal Jatuh Tempo -->
        <div class="detail-item">
            <span class="detail-label">Tanggal Jatuh Tempo</span>
            <div class="detail-value">
                {{ $pengembalian->detail->tgl_jatuhtempo ?? '-' }}
            </div>
        </div>

        <!-- Tanggal Pengembalian -->
        <div class="detail-item">
            <span class="detail-label">Tanggal Pengembalian</span>
            <div class="detail-value">
                {{ $pengembalian->tgl_pengembalian }}
            </div>
        </div>

        <!-- Denda -->
        <div class="detail-item">
            <span class="detail-label">Total Denda</span>
            <div class="detail-value" style="color: #dc3545;">
                Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
            </div>
        </div>

    </div>

    <div class="form-actions">
        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('pengembalian.edit', $pengembalian->id_pengembalian) }}"
            class="btn btn-primary">
            Edit Pengembalian
        </a>
    </div>

</div>

@endsection