<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\admin;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required|string|max:255',
            'username_admin' => 'required|string|max:255|unique:admin',
            'password_admin' => 'required|string|min:8|confirmed',
            'email_admin' => 'required|string|email|max:255|unique:admin',
        ]);

        $admin = admin::create([
            'nama_admin' => $request->nama_admin,
            'username_admin' => $request->username_admin,
            'password_admin' => bcrypt($request->password_admin),
            'email_admin' => $request->email_admin,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }
}
