<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penugasan;

class TugasKurirController extends Controller
{
    // Menampilkan daftar tugas kurir yang sedang login
    public function index(Request $request)
    {
        // Mengambil ID kurir yang sedang login
        $kurirId = $request->user()->id;

        // Mengambil tugas berdasarkan ID kurir
        $tugas = Penugasan::with('paket')
            ->where('kurir_id', $kurirId)
            ->get();

        // Mengirim daftar tugas dalam bentuk JSON
        return response()->json([
            'message' => 'Daftar tugas berhasil ditampilkan.',
            'data' => $tugas
        ], 200);
    }
    // Memperbarui status paket oleh kurir
public function updateStatus(Request $request, $id)
{
    // Memeriksa data yang dikirim
    $request->validate([
        'status' => 'required|in:Terkirim,Gagal Kirim',
        'catatan' => 'required_if:status,Gagal Kirim'
    ]);

    // Mencari tugas milik kurir yang sedang login
    $tugas = Penugasan::where('kurir_id', $request->user()->id)
        ->where('paket_id', $id)
        ->first();

    // Memastikan tugas ditemukan
    if (!$tugas) {
        return response()->json([
            'message' => 'Paket tidak ditemukan dalam tugas Anda.'
        ], 404);
    }

    // Mengambil data paket
    $paket = $tugas->paket;

    // Memastikan paket sedang dalam proses pengiriman
    if (!$paket || $paket->status !== 'Dikirim') {
        return response()->json([
            'message' => 'Paket tidak dapat diperbarui.'
        ], 422);
    }

    // Memperbarui status paket
    $paket->update([
        'status' => $request->status
    ]);

    // Menyimpan riwayat perubahan status
    \App\Models\RiwayatStatus::create([
        'paket_id' => $paket->id,
        'user_id' => $request->user()->id,
        'status' => $request->status,
        'catatan' => $request->catatan,
        'tanggal_waktu' => now()
    ]);

    // Mengirim respons berhasil
    return response()->json([
        'message' => 'Status paket berhasil diperbarui.',
        'data' => $paket
    ], 200);
}
}
