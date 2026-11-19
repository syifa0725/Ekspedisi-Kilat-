<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class KurirController extends Controller
{
    // Menampilkan data kurir
    public function index()
    {
        $kurir = User::where('role', 'kurir')->get();

        return view('admin.kurir.index', compact('kurir'));
    }

    // Menampilkan form tambah kurir
    public function create()
    {
        return view('admin.kurir.create');
    }

    // Menyimpan data kurir
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_telepon' => 'nullable',
            'password' => 'required|min:6'
        ]);

        // Menghitung jumlah kurir
        $jumlah = User::where('role', 'kurir')->count() + 1;

        // Membuat kode kurir
        if ($jumlah < 10) {
            $kode = 'KUR-00' . $jumlah;
        } elseif ($jumlah < 100) {
            $kode = 'KUR-0' . $jumlah;
        } else {
            $kode = 'KUR-' . $jumlah;
        }

        // Menyimpan data kurir
        $kurir = new User();

        $kurir->nama = $request->nama;
        $kurir->kode_kurir = $kode;
        $kurir->nomor_telepon = $request->nomor_telepon;
        $kurir->password = $request->password;
        $kurir->role = 'kurir';
        $kurir->status_aktif = true;
        $kurir->wajib_ganti_password = true;

        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Kurir berhasil ditambahkan.');
    }

    // Menampilkan form edit kurir
    public function edit($id)
    {
        $kurir = User::where('role', 'kurir')->findOrFail($id);

        return view('admin.kurir.edit', compact('kurir'));
    }

    // Mengubah data kurir
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kode_kurir' => 'required|unique:users,kode_kurir,' . $id,
            'nomor_telepon' => 'nullable'
        ]);

        $kurir = User::where('role', 'kurir')->findOrFail($id);

        $kurir->nama = $request->nama;
        $kurir->kode_kurir = $request->kode_kurir;
        $kurir->nomor_telepon = $request->nomor_telepon;

        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Data kurir berhasil diubah.');
    }

    // Mengaktifkan atau menonaktifkan kurir
    public function toggleStatus($id)
    {
        $kurir = User::where('role', 'kurir')->findOrFail($id);

        if ($kurir->status_aktif == true) {
            $kurir->status_aktif = false;
        } else {
            $kurir->status_aktif = true;
        }

        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Status kurir berhasil diubah.');
    }

    // Reset password kurir
    public function resetPassword($id)
    {
        $kurir = User::where('role', 'kurir')->findOrFail($id);

        $kurir->password = 'Kurir123!';
        $kurir->wajib_ganti_password = true;

        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Password kurir berhasil direset.');
    }
}
