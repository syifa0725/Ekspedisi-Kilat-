<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\RiwayatStatus;
use App\Models\Penugasan;
use Illuminate\Support\Facades\DB;

class RiwayatStatusController extends Controller
{
    // Menampilkan seluruh riwayat pengiriman
    public function index()
    {
        $riwayat = RiwayatStatus::with(['paket', 'user'])
            ->latest('tanggal_waktu')
            ->get();

        return view('admin.riwayat.index', compact('riwayat'));
    }

    // Memperbarui status paket
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Dikirim,Terkirim,Gagal Kirim',
            'catatan' => 'required_if:status,Gagal Kirim|nullable|string',
        ]);

        DB::transaction(function () use ($request, $id) {
            $paket = Paket::findOrFail($id);

            $paket->update([
                'status' => $request->status,
            ]);

            // Menyelesaikan penugasan kurir jika pengiriman berakhir
            if (in_array($request->status, ['Terkirim', 'Gagal Kirim'])) {
                Penugasan::where('paket_id', $paket->id)
                    ->where('status_penugasan', 'Aktif')
                    ->update([
                        'status_penugasan' => 'Selesai',
                    ]);
            }

            RiwayatStatus::create([
                'paket_id' => $paket->id,
                'user_id' => auth()->id(),
                'status' => $request->status,
                'catatan' => $request->catatan,
                'tanggal_waktu' => now(),
            ]);
        });

        return back()->with('success', 'Status paket berhasil diperbarui.');
    }
}
