<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Proses login kurir
    public function login(Request $request)
    {
        // Memeriksa username dan password
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mencari akun berdasarkan username dan role kurir
        $kurir = User::where('username', $request->username)
            ->where('role', 'kurir')
            ->first();

        // Memeriksa apakah akun ditemukan dan password benar
        if (!$kurir || !Hash::check($request->password, $kurir->password)) {
            return response()->json([
                'message' => 'Username atau password salah.'
            ], 401);
        }

        // Memeriksa apakah akun kurir aktif
        if (!$kurir->status_aktif) {
            return response()->json([
                'message' => 'Akun kurir tidak aktif.'
            ], 403);
        }

        // Membuat token untuk kurir
        $token = $kurir->createToken('token-kurir')->plainTextToken;

        // Mengirim data kurir dan token
        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'id' => $kurir->id,
                'nama' => $kurir->nama,
                'username' => $kurir->username,
                'kode_kurir' => $kurir->kode_kurir,
                'token' => $token,
            ]
        ], 200);
    }
}
