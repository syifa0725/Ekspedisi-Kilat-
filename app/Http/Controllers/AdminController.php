<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;

class AdminController extends Controller
{
    // Menampilkan dashboard Admin
    public function index()
    {
        // Menghitung jumlah seluruh paket
        $jumlahPaket = Paket::count();

        // Menghitung jumlah pelanggan
        $jumlahPelanggan = Pelanggan::count();

        // Menghitung jumlah kurir aktif
        $jumlahKurir = User::where('role', 'kurir')
            ->where('status_aktif', true)
            ->count();

        // Mengirim data ke halaman dashboard
        return view('admin.dashboard', compact(
            'jumlahPaket',
            'jumlahPelanggan',
            'jumlahKurir'
        ));
    }
}
