<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    // Menampilkan semua data pelanggan
    public function index()
    {
        $pelanggan = Pelanggan::latest()->get();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    // Menampilkan form tambah pelanggan
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    // Menyimpan data pelanggan
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_telepon' => 'required',
            'alamat' => 'required',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin/pelanggan')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // Menampilkan form edit pelanggan
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    // Memperbarui data pelanggan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_telepon' => 'required',
            'alamat' => 'required',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama' => $request->nama,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin/pelanggan')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // Menghapus data pelanggan
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Memeriksa apakah pelanggan memiliki paket
        $memilikiPaket = $pelanggan->paket()->exists();

        if ($memilikiPaket) {
            return redirect('/admin/pelanggan')
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki riwayat pengiriman.');
        }

        DB::transaction(function () use ($pelanggan) {
            $pelanggan->delete();
        });

        return redirect('/admin/pelanggan')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
