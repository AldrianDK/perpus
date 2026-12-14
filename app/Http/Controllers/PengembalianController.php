<?php

namespace App\Http\Controllers;
use App\Models\Pengembalian;
use App\Models\Detail_Peminjaman;
use App\Models\Petugas;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('detail.buku', 'detail.peminjaman.anggota', 'petugas')->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        $detail = Detail_Peminjaman::with('peminjaman.anggota', 'buku')->get();
        $petugas = Petugas::all();
        return view('pengembalian.create', compact('detail', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_detail' => 'required|exists:detail_peminjaman,id_detail',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tgl_pengembalian' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            $detail = Detail_Peminjaman::findOrFail($request->id_detail);
            $buku = Buku::findOrFail($detail->id_buku);

            if ($detail->pengembalian) {
                throw new \Exception('Buku sudah dikembalikan.');
            }

            $tgl_jatuhtempo = Carbon::parse($detail->tgl_jatuhtempo);
            $tgl_pengembalian = Carbon::parse($request->tgl_pengembalian);

            $denda = 0;
            if ($tgl_pengembalian->gt($tgl_jatuhtempo)) {
                $hariterlambat = $tgl_jatuhtempo->diffInDays($tgl_pengembalian);
                $denda = $hariterlambat * 1000;
            }
            Pengembalian::create([
                'id_detail' => $request->id_detail,
                'id_petugas' => $request->id_petugas,
                'tgl_pengembalian' => Carbon::parse($request->tgl_pengembalian),
                'denda' => $denda
            ]);
            $detail->buku->increment('stok');
        });
        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil.');
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with('detail.buku', 'detail.peminjaman.anggota', 'petugas')->findOrFail($id);
        return view('pengembalian.show', compact('pengembalian'));
    }

    public function edit(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $detail = Detail_Peminjaman::with('peminjaman.anggota', 'buku')->get();
        $petugas = Petugas::all();
        return view('pengembalian.edit', compact('pengembalian', 'detail', 'petugas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_detail' => 'required|exists:detail_peminjaman,id_detail',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tgl_pengembalian' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pengembalian = Pengembalian::findOrFail($id);
            $detail = Detail_Peminjaman::findOrFail($request->id_detail);
            $buku = Buku::findOrFail($detail->id_buku);

            if ($pengembalian->id_detail != $request->id_detail) {
                if ($detail->pengembalian) {
                    throw new \Exception('Buku sudah dikembalikan.');
                }
                $pengembalian->detail->buku->increment('stok');
                $buku->decrement('stok');
            }

            $tgl_jatuhtempo = Carbon::parse($detail->tgl_jatuhtempo);
            $tgl_pengembalian = Carbon::parse($request->tgl_pengembalian);

            $denda = 0;
            if ($tgl_pengembalian->gt($tgl_jatuhtempo)) {
                $hariterlambat = $tgl_jatuhtempo->diffInDays($tgl_pengembalian);
                $denda = $hariterlambat * 1000;
            }

            $pengembalian->update([
                'id_detail' => $request->id_detail,
                'id_petugas' => $request->id_petugas,
                'tgl_pengembalian' => Carbon::parse($request->tgl_pengembalian),
                'denda' => $denda
            ]);
        });

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil diperbarui.');
    }
    
    public function destroy(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();
        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dihapus.');
    }
}
