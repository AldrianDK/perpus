@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="page-header">
    <h1>Detail Peminjaman</h1>
    <p>Informasi lengkap transaksi peminjaman buku.</p>
</div>

<!-- INFORMASI TRANSAKSI -->
<div class="detail-card">

    <h2 style="color: #1e3a5f; font-size: 20px; margin-bottom: 15px;">
        Informasi Peminjaman
    </h2>

    <div class="detail-grid">

        <div class="detail-item">
            <span class="detail-label">ID Peminjaman</span>

            <div class="detail-value">
                {{ $peminjaman->id_peminjaman }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Tanggal Peminjaman</span>

            <div class="detail-value">
                {{ $peminjaman->tgl_pinjam }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Nama Anggota</span>

            <div class="detail-value">
                {{ $peminjaman->anggota->nama_anggota ?? '-' }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Nama Petugas</span>

            <div class="detail-value">
                {{ $peminjaman->petugas->nama_petugas ?? '-' }}
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Jumlah Buku</span>

            <div class="detail-value">
                {{ $peminjaman->detail->count() }} Buku
            </div>
        </div>

    </div>

</div>

<!-- DAFTAR BUKU -->
<div class="detail-card" style="margin-top: 25px;">

    <h2 style="color: #1e3a5f; font-size: 20px;">
        Daftar Buku yang Dipinjam
    </h2>

    <div style="overflow-x: auto;">

        <table class="loan-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kode Buku</th>
                    <th>Tanggal Jatuh Tempo</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($peminjaman->detail as $index => $detail)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $detail->buku->judul_buku ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->buku->penulis ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->buku->kode_buku ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->tgl_jatuhtempo }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="text-align: center;">
                            Tidak ada buku dalam transaksi ini.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- BUTTON -->
    <div class="form-actions">

        <a href="{{ route('peminjaman.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('peminjaman.edit', $peminjaman->id_peminjaman) }}"
            class="btn btn-primary">
            Edit Peminjaman
        </a>

    </div>

</div>

@endsection