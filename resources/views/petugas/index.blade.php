@extends('layouts.app')

@section('title', 'Daftar Petugas')
@section('page-title', 'Daftar Petugas')

@section('content')

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <div class="page-header">
        <h1>Daftar Petugas</h1>
        <p>Berikut adalah daftar petugas yang terdaftar di perpustakaan.</p>
    </div>
    <a href="{{ route('petugas.create') }}" class="add-button">Tambah Petugas</a>

    <br><br>

    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($petugas as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama_petugas }}</td>
                        <td>{{ $p->no_hp_petugas }}</td>
                        <td>{{ $p->email_petugas }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('petugas.edit', $p->id_petugas) }}" class="edit-button">Edit</a>

                            <form action="{{ route('petugas.destroy', $p->id_petugas) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus petugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                            <a href="{{ route('petugas.show', $p->id_petugas) }}" class="show-button">Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection