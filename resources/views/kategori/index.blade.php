@extends('layouts.app')

@section('title', 'Daftar Kategori')
@section('page-title', 'Daftar Kategori')

@section('content')
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <div class="page-header">
        <h1>Daftar Kategori</h1>
        <p>Berikut adalah daftar kategori buku yang tersedia di perpustakaan.</p>
    </div>
    <a href="{{ route('kategori.create') }}" class="add-button">Tambah Kategori</a>

    <br><br>

    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('kategori.edit', $k->id_kategori) }}" class="edit-button">Edit</a>

                            <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
@endsection