<?php

namespace App\Http\Controllers;

use App\Models\Penugasan;
use App\Models\Paket;
use App\Models\User;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $paket = Paket::where(function ($query) {
                $query->where('status', 'Transit')
                    ->orWhere(function ($query) {
                        $query->where('status', 'Gagal Kirim')
                            ->where('jumlah_gagal', '<', 2);
                    });
            })
            ->whereDoesntHave('penugasan', function ($query) {
                $query->where('status_penugasan', 'Aktif');
            })
            ->get();

        $kurir = User::where('role', 'kurir')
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

        // Paket harus berstatus Transit atau Gagal Kirim
        if ($paket->status !== 'Transit' && $paket->status !== 'Gagal Kirim') {
            return back()->withInput()
                ->with('error', 'Paket harus berstatus Transit atau Gagal Kirim.');
        }

        // Paket yang sudah gagal 2 kali tidak boleh ditugaskan kembali
        if ($paket->status === 'Gagal Kirim' && $paket->jumlah_gagal >= 2) {
            return back()->withInput()
                ->with('error', 'Paket sudah gagal 2 kali. Silakan proses retur.');
        }

        // Cek penugasan aktif
        $sudahDitugaskan = Penugasan::where('paket_id', $paket->id)
            ->where('status_penugasan', 'Aktif')
            ->exists();

        if ($sudahDitugaskan) {
            return back()->withInput()
                ->with('error', 'Paket sudah memiliki penugasan aktif.');
        }

        // Cek kurir aktif
        $kurir = User::where('id', $request->kurir_id)
            ->where('role', 'kurir')
            ->where('status_aktif', true)
            ->first();

        if (!$kurir) {
            return back()->withInput()
                ->with('error', 'Kurir tidak ditemukan atau tidak aktif.');
        }

        // Maksimal 20 penugasan aktif
        $jumlahPaket = Penugasan::where('kurir_id', $kurir->id)
            ->where('status_penugasan', 'Aktif')
            ->count();

        if ($jumlahPaket >= 20) {
            return back()->withInput()
                ->with('error', 'Kurir sudah memiliki 20 paket aktif.');
        }

        // Simpan penugasan dan perubahan status
        DB::transaction(function () use ($request, $paket, $kurir) {

            Penugasan::create([
                'paket_id' => $paket->id,
                'kurir_id' => $kurir->id,
                'tanggal_penugasan' => now(),
                'status_penugasan' => 'Aktif',
            ]);

            $paket->update([
                'status' => 'Dikirim',
            ]);

            RiwayatStatus::create([
                'paket_id' => $paket->id,
                'user_id' => auth()->id(),
                'status' => 'Dikirim',
                'catatan' => 'Paket ditugaskan kepada kurir ' . $kurir->nama,
                'tanggal_waktu' => now(),
            ]);
        });

        return redirect()->route('admin.penugasan.index')
            ->with('success', 'Penugasan kurir berhasil dibuat.');
    }

    // Membatalkan penugasan
    public function destroy($id)
    {
        $penugasan = Penugasan::findOrFail($id);

        if ($penugasan->status_penugasan !== 'Aktif') {
            return back()->with('error', 'Penugasan ini sudah tidak aktif.');
        }

        // Mengubah status penugasan
        $penugasan->status_penugasan = 'Dibatalkan';
        $penugasan->save();

        // Mengembalikan status paket menjadi Transit
        $paket = Paket::findOrFail($penugasan->paket_id);
        $paket->status = 'Transit';
        $paket->save();

        // Menyimpan riwayat perubahan status
        $riwayat = new RiwayatStatus();
        $riwayat->paket_id = $paket->id;
        $riwayat->user_id = auth()->id();
        $riwayat->status = 'Transit';
        $riwayat->catatan = 'Penugasan kurir dibatalkan';
        $riwayat->tanggal_waktu = now();
        $riwayat->save();

        return back()->with('success', 'Penugasan berhasil dibatalkan.');
    }
}
