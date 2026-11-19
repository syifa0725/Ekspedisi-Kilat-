<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
            'nama' => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'password' => 'required|string|min:6'
        ]);

        // Membuat kode kurir otomatis
        $jumlah = User::where('role', 'kurir')->count() + 1;

        do {
            $kode = 'KUR-' . str_pad($jumlah, 3, '0', STR_PAD_LEFT);
            $jumlah++;
        } while (User::where('kode_kurir', $kode)->exists());

        // Menyimpan data kurir
        $kurir = new User();

        $kurir->nama = $request->nama;
        $kurir->kode_kurir = $kode;
        $kurir->username = strtolower(str_replace('-', '', $kode));
        $kurir->nomor_telepon = $request->nomor_telepon;
        $kurir->password = Hash::make($request->password);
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
        $kurir = User::where('role', 'kurir')->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_kurir' => 'required|unique:users,kode_kurir,' . $id,
            'nomor_telepon' => 'nullable|string|max:20'
        ]);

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

        $kurir->status_aktif = !$kurir->status_aktif;
        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Status kurir berhasil diubah.');
    }

    // Reset password kurir
    public function resetPassword($id)
    {
        $kurir = User::where('role', 'kurir')->findOrFail($id);

        $kurir->password = Hash::make('Kurir123!');
        $kurir->wajib_ganti_password = true;
        $kurir->save();

        return redirect('/admin/kurir')
            ->with('success', 'Password kurir berhasil direset.');
    }
}
