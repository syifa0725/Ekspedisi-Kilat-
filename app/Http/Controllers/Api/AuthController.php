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
        $request->validate([
            'kode_kurir' => 'required|string',
            'password' => 'required|string',
        ]);

        // Mencari akun berdasarkan kode kurir
        $kurir = User::where('kode_kurir', $request->kode_kurir)
            ->where('role', 'kurir')
            ->first();

        // Memeriksa akun dan password
        if (!$kurir || !Hash::check($request->password, $kurir->password)) {
            return response()->json([
                'message' => 'Kode kurir atau password salah.'
            ], 401);
        }

        // Memeriksa status akun
        if (!$kurir->status_aktif) {
            return response()->json([
                'message' => 'Akun kurir tidak aktif.'
            ], 403);
        }

        // Membuat token login
        $token = $kurir->createToken('token-kurir')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'wajib_ganti_password' => $kurir->wajib_ganti_password,
            'data' => [
                'id' => $kurir->id,
                'nama' => $kurir->nama,
                'kode_kurir' => $kurir->kode_kurir,
                'token' => $token,
            ]
        ], 200);
    }

    // Mengganti password kurir
    public function changePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        $kurir = $request->user();

        if (!Hash::check($request->password_lama, $kurir->password)) {
            return response()->json([
                'message' => 'Password lama tidak sesuai.'
            ], 422);
        }

        $kurir->password = $request->password_baru;
        $kurir->wajib_ganti_password = false;
        $kurir->save();

        return response()->json([
            'message' => 'Password berhasil diganti.'
        ], 200);
    }

    // Logout kurir
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.'
        ], 200);
    }

}
