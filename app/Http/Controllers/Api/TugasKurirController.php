<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Penugasan;
use App\Models\RiwayatStatus;

class TugasKurirController extends Controller
{
    // Menampilkan daftar tugas kurir
    public function index(Request $request)
    {
        $kurirId = $request->user()->id;

        $tugas = Penugasan::with('paket')
            ->where('kurir_id', $kurirId)
            ->where('status_penugasan', 'Aktif')
            ->get();

        return response()->json([
            'message' => 'Daftar tugas berhasil ditampilkan.',
            'data' => $tugas
        ], 200);
    }

    // Memperbarui status paket
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Terkirim,Gagal Kirim',
            'catatan' => 'required_if:status,Gagal Kirim|nullable|string'
        ]);

        $tugas = Penugasan::where('kurir_id', $request->user()->id)
            ->where('paket_id', $id)
            ->where('status_penugasan', 'Aktif')
            ->first();

        if (!$tugas) {
            return response()->json([
                'message' => 'Paket tidak ditemukan dalam tugas aktif Anda.'
            ], 404);
        }

        $paket = $tugas->paket;

        if (!$paket || !in_array($paket->status,['Dikirim', 'Gagal Kirim'])) {
            return response()->json([
                'message' => 'Paket tidak dapat diperbarui.'
            ], 422);
        }
        if($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2){
            return response()->json([
                'message'=> 'Paket sudah gagal 2 kali. Hubungi admin untuk proses retur.'
            ], 422);
        
        }

        DB::transaction(function () use ($request, $tugas, $paket) {
            $paket->update([
                'status' => $request->status
            ]);
            //menambah jumlah kegagalan pengiriman
            if ($request->status === 'Gagal Kirim') {
                $paket->increment('jumlah_gagal');
            }

            // Jika paket berhasil dikirim, tugas kurir selesai
            if ($request->status === 'Terkirim' || $request->status === 'Gagal Kirim') {
                $tugas->update([
                    'status_penugasan' => 'Selesai'
                ]);
            }

            RiwayatStatus::create([
                'paket_id' => $paket->id,
                'user_id' => $request->user()->id,
                'status' => $request->status,
                'catatan' => $request->catatan,
                'tanggal_waktu' => now()
            ]);
        });

        return response()->json([
            'message' => 'Status paket berhasil diperbarui.',
            'data' => $paket->fresh()
        ], 200);
    }

    // Menampilkan rekap COD milik kurir yang sedang login
    public function rekapCod(Request $request)
    {
        $kurirId = $request->user()->id;

        $paketCod = Penugasan::with(['paket.setoranCod'])
        ->where('kurir_id', $kurirId)
        ->where('status_penugasan', 'Selesai')
        ->whereHas('paket', function ($query) {
            $query->where('status', 'Terkirim')
                ->where('nilai_cod', '>', 0);
        })
        ->orderByDesc('tanggal_penugasan')
        ->get()
        ->unique('paket_id')
        ->values();

        $sudahDisetor = $paketCod->filter(function ($tugas) {
            return $tugas->paket->setoranCod !== null;
        });

        $belumDisetor = $paketCod->filter(function ($tugas) {
            return $tugas->paket->setoranCod === null;
        });

        return response()->json([
            'message' => 'Rekap COD berhasil ditampilkan.',
            'data' => [
                'jumlah_paket_cod' => $paketCod->count(),
                'total_cod' => $paketCod->sum(fn ($tugas) => $tugas->paket->nilai_cod),
                'total_sudah_disetor' => $sudahDisetor->sum(fn ($tugas) => $tugas->paket->setoranCod->jumlah_setoran),
                'total_belum_disetor' => $belumDisetor->sum(fn ($tugas) => $tugas->paket->nilai_cod),
                'paket_belum_disetor' => $belumDisetor->map(fn ($tugas) => [
                    'nomor_resi' => $tugas->paket->nomor_resi,
                    'nilai_cod' => $tugas->paket->nilai_cod,
                ])->values(),
            ]
        ], 200);
    }

}
