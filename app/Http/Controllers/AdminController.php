<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Admin::all();
        return view('admin.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username_admin' => 'required|unique:admin,username_admin',
            'nama_admin' => 'required',
            'email_admin' => 'required|email|unique:admin,email_admin',
            'password_admin' => 'required|min:8',
        ]);

        Admin::create([
            'username_admin' => $request->username_admin,
            'nama_admin' => $request->nama_admin,
            'email_admin' => $request->email_admin,
            'password_admin' => bcrypt($request->password_admin),
        ]);
        return redirect()->route('admin.index')
            ->with('success', 'Admin sukses ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.show', compact('admin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'username_admin' => 'required|unique:admin,username_admin,' . $id . ',id_admin',
            'nama_admin' => 'required',
            'email_admin' => 'required|email|unique:admin,email_admin,' . $id . ',id_admin',
            'password_admin' => 'nullable|min:8',
        ]);

        $admin = Admin::findOrFail($id);
        $admin->update([
            'username_admin' => $request->username_admin,
            'nama_admin' => $request->nama_admin,
            'email_admin' => $request->email_admin,
        ]);

        if ($request->filled('password_admin')) {
            $admin->password_admin = bcrypt($request->password_admin);
        }

        $admin->save();

        return redirect()->route('admin.index')
            ->with('success', 'Admin sukses diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Admin sukses dihapus.');
    }
}
