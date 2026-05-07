<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // menampilkan halaman login
    public function showLogin()
    {
        return view('login'); // pastikan resources/views/login.blade.php ada
    }

    // action login
public function actionLogin(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $credentials = [
        'email' => $request->username,
        'password' => $request->password
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // ambil user login
        $user = Auth::user();

        // simpan ke session
        session([
            'nama' => $user->name,
            'role' => $user->role
        ]);

        return redirect()->route('dashboard.index')
            ->with('success', 'Login berhasil sebagai ' . $user->role);
    }

    return back()->with('error', 'Email atau password salah');
}
    // action logout
    public function actionLogout(Request $request)
    {
        Auth::logout();

$request->session()->flush(); // hapus session
        return redirect()->route('login'); // pastikan route showLogin ada
    }
}