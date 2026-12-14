<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Petugas;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with('anggota', 'petugas', 'detail.buku')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggota = Anggota::all();
        $petugas = Petugas::all();
        $buku = Buku::all();
        return view('peminjaman.create', compact('anggota', 'petugas', 'buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggota,id_anggota',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tgl_pinjam' => 'required|date',

            'buku' => 'required|array|min:1',

            'buku.*.id_buku' => 'required|exists:buku,id_buku',
            'buku.*.tgl_jatuhtempo' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {

            $peminjaman = Peminjaman::create([
                'id_anggota' => $request->id_anggota,
                'id_petugas' => $request->id_petugas,
                'tgl_pinjam' => $request->tgl_pinjam,
            ]);

            foreach ($request->buku as $item) {

                $buku = Buku::findOrFail($item['id_buku']);

                if ($buku->stok < 1) {
                    throw new \Exception(
                        'Stok buku "' . $buku->judul_buku . '" tidak tersedia.'
                    );
                }

                $peminjaman->detail()->create([
                    'id_buku' => $buku->id_buku,
                    'tgl_jatuhtempo' => $item['tgl_jatuhtempo'],
                ]);

                $buku->decrement('stok');
            }
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with('anggota', 'petugas', 'detail.buku')->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjaman = Peminjaman::with([
            'anggota',
            'petugas',
            'detail.buku'
        ])->findOrFail($id);
        $anggota = Anggota::all();
        $petugas = Petugas::all();
        $buku = Buku::all();
        return view('peminjaman.edit', compact('peminjaman', 'anggota', 'petugas', 'buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggota,id_anggota',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tgl_pinjam' => 'required|date',

            'buku' => 'required|array|min:1',

            'buku.*.id_buku' => [
                'required',
                'exists:buku,id_buku',
                'distinct'
            ],

            'buku.*.tgl_jatuhtempo' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {

            $peminjaman = Peminjaman::with('detail.buku')
                ->findOrFail($id);

            foreach ($peminjaman->detail as $detail) {
                $detail->buku->increment('stok');
            }

            $peminjaman->detail()->delete();

            $peminjaman->update([
                'id_anggota' => $request->id_anggota,
                'id_petugas' => $request->id_petugas,
                'tgl_pinjam' => $request->tgl_pinjam,
            ]);

            foreach ($request->buku as $item) {

                $buku = Buku::findOrFail($item['id_buku']);

                if ($buku->stok < 1) {
                    throw new \Exception(
                        'Stok buku "' . $buku->judul_buku . '" tidak tersedia.'
                    );
                }

                $peminjaman->detail()->create([
                    'id_buku' => $buku->id_buku,
                    'tgl_jatuhtempo' => $item['tgl_jatuhtempo'],
                ]);

                $buku->decrement('stok');
            }
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        foreach ($peminjaman->detail as $detail) {
            $buku = Buku::findOrFail($detail->id_buku);
            $buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Rekaman peminjaman berhasil dihapus.');
    }
}
