<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mengambil username dan password
        $credentials = $request->only('username', 'password');

        // Memeriksa akun
        if (!Auth::attempt($credentials + ['status_aktif' => 1])) {
            return back()->withErrors([
                'login' => 'Username atau password salah, atau akun tidak aktif.'
            ])->onlyInput('username');
        }

        // Memperbarui session
        $request->session()->regenerate();

        // Mengambil data pengguna yang login
        $user = Auth::user();

        // Memastikan hanya Admin dan Manajer yang bisa login melalui web
        if (!in_array($user->role, ['admin', 'manajer'])) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'login' => 'Akun ini tidak memiliki akses login web.'
            ])->onlyInput('username');
        }

        // Mengarahkan pengguna berdasarkan role
        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/manajer/dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
