@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

@php
    $daftarBuku = old('buku', [
        ['id_buku' => '', 'tgl_jatuhtempo' => '']
    ]);
@endphp

<div class="page-header">
    <h1>Tambah Peminjaman</h1>
    <p>Catat transaksi peminjaman buku perpustakaan.</p>
</div>

<div class="form-card">

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <!-- Anggota -->
            <div class="form-group">
                <label class="form-label">Anggota</label>

                <select name="id_anggota" class="form-control" required>
                    <option value="">Pilih Anggota</option>

                    @foreach ($anggota as $item)
                        <option value="{{ $item->id_anggota }}"
                            {{ old('id_anggota') == $item->id_anggota ? 'selected' : '' }}>
                            {{ $item->nama_anggota }}
                        </option>
                    @endforeach
                </select>

                @error('id_anggota')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Petugas -->
            <div class="form-group">
                <label class="form-label">Petugas</label>

                <select name="id_petugas" class="form-control" required>
                    <option value="">Pilih Petugas</option>

                    @foreach ($petugas as $item)
                        <option value="{{ $item->id_petugas }}"
                            {{ old('id_petugas') == $item->id_petugas ? 'selected' : '' }}>
                            {{ $item->nama_petugas }}
                        </option>
                    @endforeach
                </select>

                @error('id_petugas')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Pinjam -->
            <div class="form-group">
                <label class="form-label">Tanggal Peminjaman</label>

                <input type="date"
                    name="tgl_pinjam"
                    class="form-control"
                    value="{{ old('tgl_pinjam') }}"
                    required>

                @error('tgl_pinjam')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- DAFTAR BUKU -->
        <div class="loan-book-section">

            <h2>Daftar Buku</h2>
            <p>Tambahkan satu atau lebih buku yang dipinjam.</p>

            <div id="daftar-buku">

                @foreach ($daftarBuku as $index => $baris)
                    <div class="loan-book-item">

                        <div class="loan-book-header">
                            <h3>Buku</h3>

                            @if (!$loop->first)
                                <button type="button"
                                    class="btn btn-delete"
                                    onclick="hapusBuku(this)">
                                    Hapus
                                </button>
                            @endif
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label class="form-label">Pilih Buku</label>

                                <select name="buku[{{ $index }}][id_buku]"
                                    class="form-control" required>

                                    <option value="">Pilih Buku</option>

                                    @foreach ($buku as $item)
                                        <option value="{{ $item->id_buku }}"
                                            {{ $baris['id_buku'] == $item->id_buku ? 'selected' : '' }}
                                            {{ $item->stok < 1 ? 'disabled' : '' }}>
                                            {{ $item->judul_buku }}
                                            (Stok: {{ $item->stok }})
                                        </option>
                                    @endforeach

                                </select>

                                @error("buku.$index.id_buku")
                                    <p class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tanggal Jatuh Tempo</label>

                                <input type="date"
                                    name="buku[{{ $index }}][tgl_jatuhtempo]"
                                    class="form-control"
                                    value="{{ $baris['tgl_jatuhtempo'] }}"
                                    required>

                                @error("buku.$index.tgl_jatuhtempo")
                                    <p class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

            <button type="button"
                class="btn btn-add"
                onclick="tambahBuku()">
                + Tambah Buku
            </button>

            @error('buku')
                <p class="field-error">{{ $message }}</p>
            @enderror

        </div>

        <!-- BUTTON -->
        <div class="form-actions">

            <a href="{{ route('peminjaman.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>

        </div>

    </form>

</div>

<!-- TEMPLATE BUKU TAMBAHAN -->
<template id="template-buku">
    <div class="loan-book-item">

        <div class="loan-book-header">
            <h3>Buku</h3>

            <button type="button"
                class="btn btn-delete"
                onclick="hapusBuku(this)">
                Hapus
            </button>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label class="form-label">Pilih Buku</label>

                <select name="buku[__INDEX__][id_buku]"
                    class="form-control" required>

                    <option value="">Pilih Buku</option>

                    @foreach ($buku as $item)
                        <option value="{{ $item->id_buku }}"
                            {{ $item->stok < 1 ? 'disabled' : '' }}>
                            {{ $item->judul_buku }}
                            (Stok: {{ $item->stok }})
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Jatuh Tempo</label>

                <input type="date"
                    name="buku[__INDEX__][tgl_jatuhtempo]"
                    class="form-control"
                    required>
            </div>

        </div>
    </div>
</template>

<script>
    let indexBuku = {{ count($daftarBuku) }};

    function tambahBuku() {
        const template = document.getElementById('template-buku');
        const daftar = document.getElementById('daftar-buku');

        let html = template.innerHTML.replace(/__INDEX__/g, indexBuku);

        daftar.insertAdjacentHTML('beforeend', html);

        indexBuku++;
    }

    function hapusBuku(button) {
        button.closest('.loan-book-item').remove();
    }
</script>

@endsection