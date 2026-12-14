@extends('layouts.app')

@section('title', 'Daftar Buku')
@section('page-title', 'Daftar Buku')

@section('content')
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <div class="page-header">
        <h1>Daftar Buku</h1>
        <p>Berikut adalah daftar buku yang tersedia di perpustakaan.</p>
    </div>
    <a href="{{ route('buku.create') }}" class="add-button">Tambah Buku</a>
    <br><br>

    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $index => $b)
                    <tr>
                        <td>{{ $b->kode_buku }}</td>
                        <td>{{ $b->judul_buku }}</td>
                        <td>{{ $b->kategori->nama_kategori }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->penerbit }}</td>
                        <td>{{ $b->thn_terbit }}</td>
                        <td>{{ $b->deskripsi }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('buku.edit', $b->id_buku) }}" class="edit-button">Edit</a>

                            <form action="{{ route('buku.destroy', $b->id_buku) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                            <a href="{{ route('buku.show', $b->id_buku) }}" class="show-button">Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection