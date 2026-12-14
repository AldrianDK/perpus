@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="page-header">
    <h1>Edit Buku</h1>
    <p>Perbarui informasi buku yang sudah terdaftar.</p>
</div>

<div class="form-card">

    <form action="{{ route('buku.update', $buku->id_buku) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <!-- Kode Buku -->
            <div class="form-group">
                <label class="form-label">Kode Buku</label>

                <input type="text"
                    class="form-control"
                    value="{{ $buku->kode_buku }}"
                    readonly>
            </div>

            <!-- Judul Buku -->
            <div class="form-group">
                <label class="form-label">Judul Buku</label>

                <input type="text"
                    name="judul_buku"
                    class="form-control"
                    value="{{ old('judul_buku', $buku->judul_buku) }}"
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
                            {{ old('id_kategori', $buku->id_kategori) == $item->id_kategori ? 'selected' : '' }}>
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
                    value="{{ old('penulis', $buku->penulis) }}"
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
                    value="{{ old('penerbit', $buku->penerbit) }}"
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
                    value="{{ old('thn_terbit', $buku->thn_terbit) }}"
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
                    placeholder="Masukkan deskripsi buku">{{ old('deskripsi', $buku->deskripsi) }}</textarea>

                @error('deskripsi')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stok -->
            <div class="form-group">
                <label class="form-label">Stok Buku</label>

                <input type="number"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $buku->stok) }}"
                    min="0"
                    required>

                @error('stok')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Tombol -->
        <div class="form-actions">

            <a href="{{ route('buku.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection