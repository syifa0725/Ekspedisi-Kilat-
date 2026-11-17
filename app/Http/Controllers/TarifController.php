<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    // Menampilkan semua tarif
    public function index()
    {
        $tarif = Tarif::all();

        return view('tarif.index', compact('tarif'));
    }

    // Menyimpan tarif baru
    public function store(Request $request)
    {
        $request->validate([
            'zona' => 'required',
            'tarif_per_kg' => 'required|numeric|min:0',
        ]);

        Tarif::create([
            'zona' => $request->zona,
            'tarif_per_kg' => $request->tarif_per_kg,
            'status_aktif' => true,
        ]);

        return redirect()->back()->with('success', 'Tarif berhasil ditambahkan.');
    }

    // Mengubah tarif
    public function update(Request $request, $id)
    {
        $request->validate([
            'zona' => 'required',
            'tarif_per_kg' => 'required|numeric|min:0',
        ]);

        $tarif = Tarif::findOrFail($id);

        $tarif->update([
            'zona' => $request->zona,
            'tarif_per_kg' => $request->tarif_per_kg,
        ]);

        return redirect()->back()->with('success', 'Tarif berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan tarif
    public function toggleStatus($id)
    {
        $tarif = Tarif::findOrFail($id);

        $tarif->status_aktif = !$tarif->status_aktif;
        $tarif->save();

        return redirect()->back()->with('success', 'Status tarif berhasil diubah.');
    }
}