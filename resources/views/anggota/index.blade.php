@extends('layouts.app')

@section('title', 'Daftar Anggota')
@section('page-title', 'Daftar Anggota')

@section('content')
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <div class="page-header">
        <h1>Daftar Anggota</h1>
        <p>Berikut adalah daftar anggota yang terdaftar di perpustakaan.</p>
    </div>
    <a href="{{ route('anggota.create') }}" class="add-button">Tambah Anggota</a>
    <br><br>
    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Anggota</th>
                    <th>Alamat</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($anggota as $a)
                    <tr>
                        <td>{{ $a->id_anggota }}</td>
                        <td>{{ $a->nama_anggota }}</td>
                        <td>{{ $a->alamat_anggota }}</td>
                        <td>{{ $a->email_anggota }}</td>
                        <td>{{ $a->no_hp_anggota }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('anggota.edit', $a->id_anggota) }}" class="edit-button">Edit</a>

                            <form action="{{ route('anggota.destroy', $a->id_anggota) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                            <a href="{{ route('anggota.show', $a->id_anggota) }}" class="show-button">Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection