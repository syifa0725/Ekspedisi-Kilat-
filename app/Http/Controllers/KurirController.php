<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class KurirController extends Controller
{
    // Menampilkan semua data kurir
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
            'kode_kurir' => 'required|unique:users,kode_kurir',
            'nomor_telepon' => 'nullable',
            'password' => 'required|min:6',
        ]);

        User::create([
            'nama' => $request->nama,
            'kode_kurir' => $request->kode_kurir,
            'nomor_telepon' => $request->nomor_telepon,
            'password' => $request->password,
            'role' => 'kurir',
            'status_aktif' => true,
            'wajib_ganti_password' => true,
        ]);

        return redirect('/admin/kurir')
            ->with('success', 'Akun kurir berhasil ditambahkan.');
    }

    // Menampilkan form edit kurir
    public function edit($id)
    {
        $kurir = User::where('role', 'kurir')
            ->findOrFail($id);

        return view('admin.kurir.edit', compact('kurir'));
    }

    // Memperbarui data kurir
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kode_kurir' => 'required|unique:users,kode_kurir,' . $id,
            'nomor_telepon' => 'nullable',
        ]);

        $kurir = User::where('role', 'kurir')
            ->findOrFail($id);

        $kurir->update([
            'nama' => $request->nama,
            'kode_kurir' => $request->kode_kurir,
            'nomor_telepon' => $request->nomor_telepon,
        ]);

        return redirect('/admin/kurir')
            ->with('success', 'Data kurir berhasil diperbarui.');
    }

    // Mengubah status aktif kurir
    public function toggleStatus($id)
    {
        $kurir = User::where('role', 'kurir')
            ->findOrFail($id);

        $kurir->update([
            'status_aktif' => !$kurir->status_aktif,
        ]);

        return redirect('/admin/kurir')
            ->with('success', 'Status akun kurir berhasil diperbarui.');
    }
        // Reset password kurir
        public function resetPassword($id)
        {
            $kurir = User::where('role', 'kurir')
                ->findOrFail($id);

            $kurir->update([
                'password' => 'Kurir123!',
                'wajib_ganti_password' => true,
            ]);

            return redirect('/admin/kurir')
                ->with('success', 'Password kurir berhasil direset.');
        }
}
