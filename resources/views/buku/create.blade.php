
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="page-header">
    <h1>Tambah Buku</h1>
    <p>Tambahkan koleksi buku baru ke dalam perpustakaan.</p>
</div>

<div class="form-card">

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <!-- Judul Buku -->
            <div class="form-group">
                <label class="form-label">Judul Buku</label>

                <input type="text"
                    name="judul_buku"
                    class="form-control"
                    value="{{ old('judul_buku') }}"
                    placeholder="Masukkan judul buku"
                    required>

                @error('judul_buku')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label class="form-label">Kategori</label>

                <select name="id_kategori" class="form-control" required>
                    <option value="">Pilih kategori</option>

                    @foreach ($kategori as $item)
                        <option value="{{ $item->id_kategori }}"
                            {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('id_kategori')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Penulis -->
            <div class="form-group">
                <label class="form-label">Penulis</label>

                <input type="text"
                    name="penulis"
                    class="form-control"
                    value="{{ old('penulis') }}"
                    placeholder="Masukkan nama penulis"
                    required>

                @error('penulis')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Penerbit -->
            <div class="form-group">
                <label class="form-label">Penerbit</label>

                <input type="text"
                    name="penerbit"
                    class="form-control"
                    value="{{ old('penerbit') }}"
                    placeholder="Masukkan nama penerbit"
                    required>

                @error('penerbit')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group">
                <label class="form-label">Tahun Terbit</label>

                <input type="number"
                    name="thn_terbit"
                    class="form-control"
                    value="{{ old('thn_terbit') }}"
                    placeholder="Contoh: 2024"
                    min="1900"
                    max="{{ date('Y') + 1 }}"
                    required>

                @error('thn_terbit')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="form-group full-width">
                <label class="form-label">Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    placeholder="Masukkan deskripsi buku">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Stok -->
        <div class="form-group">
            <label class="form-label">Stok Buku</label>

            <input type="number"
                name="stok"
                class="form-control"
                value="{{ old('stok', 1) }}"
                min="0"
                required>

            @error('stok')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="form-actions">

            <a href="{{ route('buku.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Buku
            </button>

        </div>

    </form>

</div>

@endsection
