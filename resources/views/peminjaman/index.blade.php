@extends('layouts.app')

@section('title', 'Daftar Peminjaman')
@section('page-title', 'Daftar Peminjaman')

@section('content')
    <div class="page-header">
        <h1>Daftar Peminjaman</h1>
        <p>Berikut adalah daftar peminjaman yang telah dilakukan.</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="add-button">Tambah Peminjaman</a>
    <br><br>
    <div class="table-wrapper">
        <table class="crud-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Petugas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Judul Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman as $item)
                    <tr>
                        <td>{{ $item->id_peminjaman }}</td>
                        <td>{{ $item->anggota->nama_anggota }}</td>
                        <td>{{ $item->petugas->nama_petugas }}</td>
                        <td>{{ $item->tgl_pinjam }}</td>
                        <td>
                            <div class="book-list">

                                @foreach($item->detail as $detail)

                                    <div class="book-info">

                                        <strong>
                                            {{ $detail->buku->judul_buku}}
                                        </strong>

                                        <small>
                                            Jatuh tempo:
                                            {{ $detail->tgl_jatuhtempo }}
                                        </small>

                                    </div>

                                @endforeach

                            </div>

                            <small style="color: #777; display: block; margin-top: 8px;">
                                Total: {{ $item->detail->count() }} buku
                            </small>

                        </td>
                        <td class="action-buttons">
                            <a href="{{ route('peminjaman.edit', $item->id_peminjaman) }}" class="edit-button">Edit</a>

                            <form action="{{ route('peminjaman.destroy', $item->id_peminjaman) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                            <a href="{{ route('peminjaman.show', $item->id_peminjaman) }}" class="show-button">Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection