<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Tarif;
use App\Models\RiwayatStatus;
use App\Models\Pelanggan;
use App\Services\EkspedisiService;
use App\Services\TarifService;

class PaketController extends Controller
{
    // Menampilkan semua data paket melalui API
    public function index()
    {
        $paket = Paket::all();

        return response()->json($paket);
    }

    // Menyimpan paket baru melalui API
    public function store(
        Request $request,
        EkspedisiService $ekspedisiService,
        TarifService $tarifService
    ) {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'nama_penerima' => 'required',
            'telepon_penerima' => 'required',
            'alamat_penerima' => 'required',
            'kota_tujuan' => 'required',
            'berat' => 'required|numeric|min:0.1',
            'jenis_layanan' => 'required|in:Reguler,Express',
            'nilai_cod' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'nullable|string',
        ]);

        $hasilZona = $ekspedisiService->getZona($request->kota_tujuan);

        if (!$hasilZona || !isset($hasilZona['zona'])) {
            return response()->json([
                'pesan' => 'Zona tujuan tidak ditemukan'
            ], 422);
        }

        $zona = $hasilZona['zona'];

        $hasilTarif = $tarifService->hitungOngkir(
            $zona,
            $request->berat,
            $request->jenis_layanan
        );

        if (!$hasilTarif) {
            return response()->json([
                'pesan' => 'Tarif untuk zona ini belum tersedia'
            ], 422);
        }

        $nilaiCod = $request->nilai_cod ?? 0;
        $biayaCod = $nilaiCod > 0
            ? max(2000, $nilaiCod * 0.02)
            : 0;

        $tarif = Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();

        if (!$tarif) {
            return response()->json([
                'pesan' => 'Tarif untuk zona ini belum tersedia'
            ], 422);
        }

        $nomorResi = 'PKE-' . now()->format('ymd') . '-' . str_pad(
            Paket::whereDate('tanggal_masuk', today())->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        $paket = Paket::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tarif_id' => $tarif->id,
            'nomor_resi' => $nomorResi,
            'nama_penerima' => $request->nama_penerima,
            'telepon_penerima' => $request->telepon_penerima,
            'alamat_penerima' => $request->alamat_penerima,
            'kota_tujuan' => $request->kota_tujuan,
            'zona' => $zona,
            'berat' => $request->berat,
            'berat_tagihan' => $hasilTarif['berat_tagihan'],
            'jenis_layanan' => $request->jenis_layanan,
            'ongkir' => $hasilTarif['ongkir'],
            'nilai_cod' => $nilaiCod,
            'biaya_cod' => $biayaCod,
            'metode_pembayaran' => $request->metode_pembayaran ?? 'Tunai',
            'status' => 'Diterima',
            'tanggal_masuk' => now(),
        ]);

        RiwayatStatus::create([
            'paket_id' => $paket->id,
            'user_id' => auth()->id(),
            'status' => 'Diterima',
            'catatan' => 'Paket baru diterima',
            'tanggal_waktu' => now(),
        ]);

        return response()->json([
            'pesan' => 'Paket berhasil dibuat',
            'data' => $paket
        ], 201);
    }

    // Menampilkan halaman daftar paket untuk Admin
    public function halamanIndex()
    {
        $paket = Paket::with('pelanggan')
            ->latest()
            ->get();

        return view('admin.paket.index', compact('paket'));
    }

    // Menampilkan detail paket untuk Admin
    public function halamanDetail($id)
    {
        $paket = Paket::with(['pelanggan', 'riwayatStatus'])
            ->findOrFail($id);

        return view('admin.paket.detail', compact('paket'));
    }

    // Menampilkan halaman form edit paket
    public function halamanEdit($id)
    {
        $paket = Paket::findOrFail($id);
        $pelanggan = Pelanggan::all();

        return view('admin.paket.edit', compact('paket', 'pelanggan'));
    }

    // Memperbarui data paket
    public function update(
        Request $request,
        $id,
        EkspedisiService $ekspedisiService,
        TarifService $tarifService
    ) {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'nama_penerima' => 'required',
            'telepon_penerima' => 'required',
            'alamat_penerima' => 'required',
            'kota_tujuan' => 'required',
            'berat' => 'required|numeric|min:0.1',
            'jenis_layanan' => 'required|in:Reguler,Express',
            'nilai_cod' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,Transfer',
        ]);

        $paket = Paket::findOrFail($id);

        $hasilZona = $ekspedisiService->getZona($request->kota_tujuan);

        if (!$hasilZona || !isset($hasilZona['zona'])) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Zona tujuan tidak ditemukan.']);
        }

        $zona = $hasilZona['zona'];

        $hasilTarif = $tarifService->hitungOngkir(
            $zona,
            $request->berat,
            $request->jenis_layanan
        );

        if (!$hasilTarif) {
            return back()->withInput()
                ->withErrors(['berat' => 'Tarif untuk zona ini belum tersedia.']);
        }

        $tarif = Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();

        if (!$tarif) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Tarif zona tujuan belum tersedia.']);
        }

        $nilaiCod = $request->nilai_cod ?? 0;
        $biayaCod = $nilaiCod > 0
            ? max(2000, $nilaiCod * 0.02)
            : 0;

        $paket->update([
            'pelanggan_id' => $request->pelanggan_id,
            'tarif_id' => $tarif->id,
            'nama_penerima' => $request->nama_penerima,
            'telepon_penerima' => $request->telepon_penerima,
            'alamat_penerima' => $request->alamat_penerima,
            'kota_tujuan' => $request->kota_tujuan,
            'zona' => $zona,
            'berat' => $request->berat,
            'berat_tagihan' => $hasilTarif['berat_tagihan'],
            'jenis_layanan' => $request->jenis_layanan,
            'ongkir' => $hasilTarif['ongkir'],
            'nilai_cod' => $nilaiCod,
            'biaya_cod' => $biayaCod,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    // Menampilkan halaman form tambah paket
    public function halamanCreate()
    {
        $pelanggan = Pelanggan::all();

        return view('admin.paket.create', compact('pelanggan'));
    }

    // Menyimpan paket baru dari halaman Admin
    public function simpanPaket(
        Request $request,
        EkspedisiService $ekspedisiService,
        TarifService $tarifService
    ) {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'nama_penerima' => 'required',
            'telepon_penerima' => 'required',
            'alamat_penerima' => 'required',
            'kota_tujuan' => 'required',
            'berat' => 'required|numeric|min:0.1',
            'jenis_layanan' => 'required|in:Reguler,Express',
            'nilai_cod' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,Transfer',
        ]);

        $hasilZona = $ekspedisiService->getZona($request->kota_tujuan);

        if (!$hasilZona || !isset($hasilZona['zona'])) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Zona tujuan tidak ditemukan.']);
        }

        $zona = $hasilZona['zona'];

        $hasilTarif = $tarifService->hitungOngkir(
            $zona,
            $request->berat,
            $request->jenis_layanan
        );

        if (!$hasilTarif) {
            return back()->withInput()
                ->withErrors(['berat' => 'Tarif untuk zona ini belum tersedia.']);
        }

        $tarif = Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();

        if (!$tarif) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Tarif zona tujuan belum tersedia.']);
        }

        $nomorResi = 'PKE-' . now()->format('ymd') . '-' . str_pad(
            Paket::whereDate('tanggal_masuk', today())->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        $nilaiCod = $request->nilai_cod ?? 0;
        $biayaCod = $nilaiCod > 0
            ? max(2000, $nilaiCod * 0.02)
            : 0;

        $paket = Paket::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tarif_id' => $tarif->id,
            'nomor_resi' => $nomorResi,
            'nama_penerima' => $request->nama_penerima,
            'telepon_penerima' => $request->telepon_penerima,
            'alamat_penerima' => $request->alamat_penerima,
            'kota_tujuan' => $request->kota_tujuan,
            'zona' => $zona,
            'berat' => $request->berat,
            'berat_tagihan' => $hasilTarif['berat_tagihan'],
            'jenis_layanan' => $request->jenis_layanan,
            'ongkir' => $hasilTarif['ongkir'],
            'nilai_cod' => $nilaiCod,
            'biaya_cod' => $biayaCod,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'Diterima',
            'tanggal_masuk' => now(),
        ]);

        RiwayatStatus::create([
            'paket_id' => $paket->id,
            'user_id' => auth()->id(),
            'status' => 'Diterima',
            'catatan' => 'Paket baru diterima',
            'tanggal_waktu' => now(),
        ]);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    // Mengubah status paket menjadi Transit
    public function ubahStatusTransit($id)
    {
        $paket = Paket::findOrFail($id);

        if ($paket->status !== 'Diterima') {
            return back()->with('error', 'Hanya paket berstatus Diterima yang dapat diubah menjadi Transit.');
        }

        DB::transaction(function () use ($paket) {
            $paket->update(['status' => 'Transit']);

            RiwayatStatus::create([
                'paket_id' => $paket->id,
                'user_id' => auth()->id(),
                'status' => 'Transit',
                'catatan' => 'Paket masuk ke proses transit',
                'tanggal_waktu' => now(),
            ]);
        });

        return back()->with('success', 'Status paket berhasil diubah menjadi Transit.');
    }

    // Menghapus data paket
    public function destroy($id)
    {
        $paket = Paket::findOrFail($id);

        // Cek apakah paket sudah memiliki penugasan
        $adaPenugasan = \App\Models\Penugasan::where(
            'paket_id',
            $paket->id
        )->exists();

        if ($adaPenugasan) {
            return redirect()
                ->route('admin.paket.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah memiliki riwayat penugasan kurir.');
        }

        DB::transaction(function () use ($paket) {
            RiwayatStatus::where('paket_id', $paket->id)->delete();
            $paket->delete();
        });

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
