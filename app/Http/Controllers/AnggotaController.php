<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggota = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'alamat_anggota' => 'required',
            'no_hp_anggota' => 'required',
            'email_anggota' => 'required|email|unique:anggota,email_anggota',
            'nama_anggota' => 'required',]);

        Anggota::create([
            'nama_anggota' => $request->nama_anggota,
            'alamat_anggota' => $request->alamat_anggota,
            'no_hp_anggota' => $request->no_hp_anggota,
            'email_anggota' => $request->email_anggota
        ]);
        return redirect()->route('anggota.index')
            ->with('success', 'Anggota sukses ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.show', compact('anggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_anggota' => 'required',
            'alamat_anggota' => 'required',
            'no_hp_anggota' => 'required',
            'email_anggota' => 'required|email|unique:anggota,email_anggota,' . $id. ',id_anggota',
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update([
            'nama_anggota' => $request->nama_anggota,
            'alamat_anggota' => $request->alamat_anggota,
            'no_hp_anggota' => $request->no_hp_anggota,
            'email_anggota' => $request->email_anggota
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota sukses diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota sukses dihapus.');
    }
}
