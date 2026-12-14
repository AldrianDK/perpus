<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $petugas = Petugas::all();
        return view('petugas.index', compact('petugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('petugas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_petugas' => 'required',
            'no_hp_petugas' => 'required',
            'email_petugas' => 'required|email|unique:petugas,email_petugas'
        ]);

        Petugas::create([
            'nama_petugas' => $request->nama_petugas,
            'no_hp_petugas' => $request->no_hp_petugas,
            'email_petugas' => $request->email_petugas
        ]);
        return redirect()->route('petugas.index')
            ->with('success', 'Petugas sukses ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        return view('petugas.show', compact('petugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        return view('petugas.edit', compact('petugas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'nama_petugas' => 'required',
            'no_hp_petugas' => 'required',
            'email_petugas' => 'required|email|unique:petugas,email_petugas,' . $id. ',id_petugas',
        ]);

        $petugas->update([
            'nama_petugas' => $request->nama_petugas,
            'no_hp_petugas' => $request->no_hp_petugas,
            'email_petugas' => $request->email_petugas,
        ]);

        return redirect()->route('petugas.index')
            ->with('success', 'Petugas sukses diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->delete();
        return redirect()->route('petugas.index')
            ->with('success', 'Petugas sukses dihapus.');
    }
}
