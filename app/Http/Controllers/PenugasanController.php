<?php

namespace App\Http\Controllers;

use App\Models\Penugasan;
use App\Models\Paket;
use App\Models\User;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    // Menampilkan daftar penugasan
    public function index()
    {
        $penugasan = Penugasan::with(['paket', 'kurir'])
            ->latest()
            ->get();

        return view('admin.penugasan.index', compact('penugasan'));
    }

    // Menampilkan form tambah penugasan
    public function create()
    {
        $paket = Paket::whereDoesntHave('penugasan', function ($query) {
            $query->where('status_penugasan', 'Aktif');
        })
        ->where('status', 'Diterima')
        ->get();

        $kurir = User::where('role', 'Kurir')
            ->where('status_aktif', true)
            ->get();

        return view('admin.penugasan.create', compact('paket', 'kurir'));
    }

    // Menyimpan penugasan
    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket,id',
            'kurir_id' => 'required|exists:users,id',
        ]);

        $paket = Paket::findOrFail($request->paket_id);

        // Pastikan paket belum memiliki penugasan aktif
        $sudahDitugaskan = Penugasan::where('paket_id', $paket->id)
            ->where('status_penugasan', 'Aktif')
            ->exists();

        if ($sudahDitugaskan) {
            return back()
                ->withInput()
                ->with('error', 'Paket sudah memiliki penugasan aktif.');
        }

        // Pastikan kurir aktif dan benar-benar memiliki role Kurir
        $kurir = User::where('id', $request->kurir_id)
            ->where('role', 'Kurir')
            ->where('status_aktif', true)
            ->first();

        if (!$kurir) {
            return back()
                ->withInput()
                ->with('error', 'Kurir tidak ditemukan atau tidak aktif.');
        }

        Penugasan::create([
            'paket_id' => $request->paket_id,
            'kurir_id' => $request->kurir_id,
            'tanggal_penugasan' => now(),
            'status_penugasan' => 'Aktif',
        ]);

        return redirect('/admin/penugasan')
            ->with('success', 'Penugasan kurir berhasil dibuat.');
    }

    // Membatalkan penugasan
    public function destroy($id)
    {
        $penugasan = Penugasan::findOrFail($id);

        if ($penugasan->status_penugasan !== 'Aktif') {
            return back()->with('error', 'Penugasan ini sudah tidak aktif.');
        }

        $penugasan->update([
            'status_penugasan' => 'Dibatalkan',
        ]);

        return back()->with('success', 'Penugasan berhasil dibatalkan.');
    }
}
