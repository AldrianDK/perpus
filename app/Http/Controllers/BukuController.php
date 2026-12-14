<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku = Buku::with('kategori')->get();
        return view('buku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $jumlah_buku = Buku::count();
        $kode_buku = 'BK' . str_pad($jumlah_buku + 1, 3, '0', STR_PAD_LEFT);
        $request->validate([
            'judul_buku' => 'required|max:100',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'penulis' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'thn_terbit' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'deskripsi' => 'nullable|max:500',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::create([
            'kode_buku' => $kode_buku,
            'judul_buku' => $request->judul_buku,
            'id_kategori' => $request->id_kategori,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'thn_terbit' => $request->thn_terbit,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();

        return view('buku.edit', compact('buku', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul_buku' => 'required|max:100',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'penulis' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'thn_terbit' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'deskripsi' => 'nullable|max:500',
            'stok' => 'required|integer|min:0',
        ]);

        $buku = Buku::findOrFail($id);

        $buku->update([
            'judul_buku' => $request->judul_buku,
            'id_kategori' => $request->id_kategori,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'thn_terbit' => $request->thn_terbit,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
