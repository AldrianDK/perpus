
@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="page-header">
    <h1>Detail Buku</h1>
    <p>Informasi lengkap mengenai koleksi buku.</p>
</div>

<div class="detail-card">

    <!-- Header Detail -->
    <div style="margin-bottom: 20px;">
        <h2 style="color: #1e3a5f; font-size: 22px;">
            {{ $buku->judul_buku }}
        </h2>

        <p style="color: #777; margin-top: 6px;">
            Kode Buku: {{ $buku->kode_buku }}
        </p>
    </div>

    <hr style="border: 0; border-top: 1px solid #eee;">

    <!-- Informasi Buku -->
    <div class="detail-grid">

        <div class="detail-item">
            <span class="detail-label">Kode Buku</span>
            <div class="detail-value">
                {{ $buku->kode_buku }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Judul Buku</span>
            <div class="detail-value">
                {{ $buku->judul_buku }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Kategori</span>
            <div class="detail-value">
                {{ $buku->kategori->nama_kategori ?? '-' }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Penulis</span>
            <div class="detail-value">
                {{ $buku->penulis }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Penerbit</span>
            <div class="detail-value">
                {{ $buku->penerbit }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Tahun Terbit</span>
            <div class="detail-value">
                {{ $buku->thn_terbit }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Stok Buku</span>
            <div class="detail-value">
                <span class="stock-badge">
                    {{ $buku->stok }} Buku
                </span>
            </div>
        </div>

        <div class="detail-item full-width">
            <span class="detail-label">Deskripsi</span>
            <div class="detail-value" style="font-weight: normal; line-height: 1.6;">
                {{ $buku->deskripsi ?: 'Tidak ada deskripsi.' }}
            </div>
        </div>

    </div>

    <!-- Tombol -->
    <div class="form-actions">

        <a href="{{ route('buku.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('buku.edit', $buku->id_buku) }}"
            class="btn btn-primary">
            Edit Buku
        </a>

    </div>

</div>

@endsection
