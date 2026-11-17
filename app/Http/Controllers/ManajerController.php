<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\SetoranCod;

class ManajerController extends Controller
{
    public function index()
    {
        // Menghitung seluruh paket
        $jumlahPaket = Paket::count();

        // Menghitung paket berdasarkan status
        $paketDikirim = Paket::where('status', 'Dikirim')->count();
        $paketTerkirim = Paket::where('status', 'Terkirim')->count();
        $paketGagal = Paket::where('status', 'Gagal Kirim')->count();

        // Menghitung total setoran COD
        $totalSetoranCod = SetoranCod::sum('jumlah_setoran');

        return view('manajer.dashboard', compact(
            'jumlahPaket',
            'paketDikirim',
            'paketTerkirim',
            'paketGagal',
            'totalSetoranCod'
        ));
    }
}
