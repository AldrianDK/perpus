<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Detail_Peminjaman;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();

        $Dipinjam = Detail_Peminjaman::whereDoesntHave('pengembalian')
            ->count();

        $dataTerlambat = Detail_Peminjaman::with([
            'peminjaman.anggota',
            'buku'
        ])
            ->whereDoesntHave('pengembalian')
            ->where('tgl_jatuhtempo', '<', now())
            ->orderBy('tgl_jatuhtempo', 'asc')
            ->get();

        $Terlambat = $dataTerlambat->count();

        return view('dashboard.index', compact(
            'totalBuku',
            'totalAnggota',
            'Dipinjam',
            'Terlambat',
            'dataTerlambat'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
