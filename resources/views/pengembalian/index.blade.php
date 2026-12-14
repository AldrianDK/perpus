@extends('layouts.app')

@section('title', 'Data Pengembalian')
@section('page-title', 'Data Pengembalian')

@section('content')

<div class="page-header">
    <div>
        <h1>Data Pengembalian</h1>
        <p>Kelola seluruh transaksi pengembalian buku perpustakaan.</p>
    </div>
<br>
    <a href="{{ route('pengembalian.create') }}" class="add-button">
    Tambah Pengembalian
    </a>

<!-- NOTIFIKASI -->
@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="table-wrapper">
    <table class="crud-table">

        <thead>
            <tr>
                <th>ID Pengembalian</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Petugas</th>
                <th>Tanggal Jatuh Tempo</th>
                <th>Tanggal Pengembalian</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($pengembalian as $item)

                <tr>
                    <!-- ID Pengembalian -->
                    <td>{{ $item->id_pengembalian }}</td>

                    <!-- Anggota -->
                    <td>
                        {{ $item->detail->peminjaman->anggota->nama_anggota }}
                    </td>

                    <!-- Buku -->
                    <td>
                        {{ $item->detail->buku->judul_buku  }}
                    </td>

                    <!-- Petugas -->
                    <td>
                        {{ $item->petugas->nama_petugas }}
                    </td>

                    <!-- Tanggal Jatuh Tempo -->
                    <td>
                        {{ $item->detail->tgl_jatuhtempo  }}
                    </td>

                    <!-- Tanggal Pengembalian -->
                    <td>
                        {{ $item->tgl_pengembalian }}
                    </td>

                    <!-- Denda -->
                    <td>
                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                    </td>

                    <!-- Aksi -->
                    <td>
                        <div class="action-buttons">

                            <a href="{{ route('pengembalian.edit', $item->id_pengembalian) }}"
                                class="edit-button">
                                Edit
                            </a>

                            <a href="{{ route('pengembalian.show', $item->id_pengembalian) }}"
                                class="show-button">
                                Detail
                            </a>

                        </div>
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>


@endsection