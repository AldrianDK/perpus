@extends('layouts.app')

@section('title', 'Daftar Admin')
@section('page-title', 'Daftar Admin')

@section('content')
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <div class="page-header">
        <h1>Daftar Admin</h1>
        <p>Berikut adalah daftar admin yang memiliki akses ke sistem perpustakaan.</p>
    </div>

    <a href="{{ route('admin.create') }}" class="add-button">Tambah Admin</a>

    <br><br>

    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Admin</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($admin as $admin)
                    <tr>
                        <td>{{ $admin->id_admin }}</td>
                        <td>{{ $admin->username_admin }}</td>
                        <td>{{ $admin->nama_admin }}</td>
                        <td>{{ $admin->email_admin }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('admin.edit', $admin->id_admin) }}" class="edit-button">Edit</a>

                            <form action="{{ route('admin.destroy', $admin->id_admin) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                            <a href="{{ route('admin.show', $admin->id_admin) }}" class="show-button">Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
@endsection