<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SetoranCod;
use App\Models\Paket;
use Illuminate\Support\Facades\DB;

class SetoranCodController extends Controller
{
    public function index()
    {
        $setoran = SetoranCod::with(['paket', 'admin'])
            ->latest()
            ->get();

        $paketCod = Paket::where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->whereDoesntHave('setoranCod')
            ->get();

        return view('admin.setoran_cod.index', compact('setoran', 'paketCod'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket,id',
        ]);

        $paket = Paket::where('id', $request->paket_id)
            ->where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->firstOrFail();

        $sudahDisetor = SetoranCod::where('paket_id', $paket->id)->exists();

        if ($sudahDisetor) {
            return back()->with('error', 'Paket ini sudah disetorkan.');
        }

        DB::transaction(function () use ($paket) {
            SetoranCod::create([
                'paket_id' => $paket->id,
                'admin_id' => auth()->id(),
                'jumlah_setoran' => $paket->nilai_cod,
                'tanggal_setoran' => now(),
            ]);
        });

        return redirect()->route('admin.setoran-cod.index')
            ->with('success', 'Setoran COD berhasil dicatat.');
    }
}
