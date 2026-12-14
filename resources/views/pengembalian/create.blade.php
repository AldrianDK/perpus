@extends('layouts.app')

@section('title', 'Tambah Pengembalian')

@section('content')

<div class="page-header">
    <h1>Tambah Pengembalian</h1>
    <p>Catat pengembalian buku dari transaksi peminjaman.</p>
</div>

<div class="form-card">

    <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <!-- Buku yang Dipinjam -->
            <div class="form-group full-width">
                <label class="form-label">Peminjaman / Buku</label>

                <select name="id_detail" class="form-control" required>
                    <option value="">-- Pilih Buku yang Dikembalikan --</option>

                    @foreach($detail as $item)
                        @if(!$item->pengembalian)

                            <option value="{{ $item->id_detail }}"
                                {{ old('id_detail') == $item->id_detail ? 'selected' : '' }}>

                                {{ $item->peminjaman->anggota->nama_anggota ?? '-' }}
                                -
                                {{ $item->buku->judul_buku ?? '-' }}
                                -
                                Jatuh tempo: {{ $item->tgl_jatuhtempo }}

                            </option>

                        @endif
                    @endforeach
                </select>

                @error('id_detail')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Petugas -->
            <div class="form-group">
                <label class="form-label">Petugas</label>

                <select name="id_petugas" class="form-control" required>
                    <option value="">-- Pilih Petugas --</option>

                    @foreach($petugas as $item)
                        <option value="{{ $item->id_petugas }}"
                            {{ old('id_petugas') == $item->id_petugas ? 'selected' : '' }}>

                            {{ $item->nama_petugas }}

                        </option>
                    @endforeach
                </select>

                @error('id_petugas')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal Pengembalian -->
            <div class="form-group">
                <label class="form-label">Tanggal Pengembalian</label>

                <input
                    type="date"
                    name="tgl_pengembalian"
                    class="form-control"
                    value="{{ old('tgl_pengembalian', date('Y-m-d')) }}"
                    required
                >

                @error('tgl_pengembalian')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <p style="color: #777; font-size: 13px; margin-top: 5px;">
            Denda akan dihitung otomatis berdasarkan tanggal jatuh tempo
            dan tanggal pengembalian.
        </p>

        <div class="form-actions">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Pengembalian
            </button>
        </div>

    </form>

</div>

@endsection