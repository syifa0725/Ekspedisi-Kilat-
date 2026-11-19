<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Retur;

class ReturController extends Controller
{
    // Menampilkan daftar paket yang bisa diretur
    public function index()
    {
        $paket = Paket::where('status', 'Gagal Kirim')
            ->where('jumlah_gagal', '>=', 2)
            ->get();

        return view('admin.retur.index', compact('paket'));
    }
    // Memproses paket retur
    public function store(Request $request, $id)
    {
        $request->validate([
        'alasan' => 'required|string'
        ]);
        $paket = Paket::findOrFail($id);

        if ($paket->status !== 'Gagal Kirim' || $paket->jumlah_gagal < 2) {
            return back()->with('error', 'Paket belum memenuhi syarat retur.');
        }

        Retur::create([
            'paket_id' => $paket->id,
            'admin_id' => auth()->id(),
            'alasan' => $request->alasan,
            'tanggal_retur' => now()
        ]);

        $paket->update([
            'status' => 'Retur'
        ]);

        return back()->with('success', 'Paket berhasil diproses retur.');
    }
}
