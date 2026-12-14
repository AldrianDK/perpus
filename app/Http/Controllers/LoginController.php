<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username_admin', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password_admin)) {
            return back()->withErrors([
                'username' => 'Username atau password salah.'
            ]);
        }

        session(['login' => true, 'admin_id' => $admin->id_admin, 'admin_name' => $admin->nama_admin]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        session()->forget(['login', 'admin_id', 'admin_name']);
        return redirect()->route('login');
    }
}