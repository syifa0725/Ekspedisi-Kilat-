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
            'metode_pembayaran' => 'required|in:Tunai,Transfer'
        ]);

        // Mencari zona tujuan
        $hasilZona = $ekspedisiService->getZona($request->kota_tujuan);

        if (!$hasilZona || !isset($hasilZona['zona'])) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Zona tujuan tidak ditemukan.']);
        }

        $zona = $hasilZona['zona'];

        // Menghitung ongkir
        $hasilTarif = $tarifService->hitungOngkir(
            $zona,
            $request->berat,
            $request->jenis_layanan
        );

        if (!$hasilTarif) {
            return back()->withInput()
                ->withErrors(['berat' => 'Tarif untuk zona ini belum tersedia.']);
        }

        // Mencari tarif zona
        $tarif = Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();

        if (!$tarif) {
            return back()->withInput()
                ->withErrors(['kota_tujuan' => 'Tarif zona tujuan belum tersedia.']);
        }

        // Menghitung nomor resi
        $jumlah = Paket::whereDate('tanggal_masuk', today())->count() + 1;

        if ($jumlah < 10) {
            $nomor = '000' . $jumlah;
        } elseif ($jumlah < 100) {
            $nomor = '00' . $jumlah;
        } elseif ($jumlah < 1000) {
            $nomor = '0' . $jumlah;
        } else {
            $nomor = $jumlah;
        }

        $nomorResi = 'PKE-' . now()->format('ymd') . '-' . $nomor;

        // Menghitung biaya COD
        $nilaiCod = $request->nilai_cod;

        if ($nilaiCod == null) {
            $nilaiCod = 0;
        }

        $biayaCod = 0;

        if ($nilaiCod > 0) {
            $biayaCod = $nilaiCod * 0.02;

            if ($biayaCod < 2000) {
                $biayaCod = 2000;
            }
        }

        // Membuat data paket
        $paket = new Paket();

        $paket->pelanggan_id = $request->pelanggan_id;
        $paket->tarif_id = $tarif->id;
        $paket->nomor_resi = $nomorResi;
        $paket->nama_penerima = $request->nama_penerima;
        $paket->telepon_penerima = $request->telepon_penerima;
        $paket->alamat_penerima = $request->alamat_penerima;
        $paket->kota_tujuan = $request->kota_tujuan;
        $paket->zona = $zona;
        $paket->berat = $request->berat;
        $paket->berat_tagihan = $hasilTarif['berat_tagihan'];
        $paket->jenis_layanan = $request->jenis_layanan;
        $paket->ongkir = $hasilTarif['ongkir'];
        $paket->nilai_cod = $nilaiCod;
        $paket->biaya_cod = $biayaCod;
        $paket->metode_pembayaran = $request->metode_pembayaran;
        $paket->status = 'Diterima';
        $paket->tanggal_masuk = now();

        $paket->save();

        // Menyimpan riwayat status
        $riwayat = new RiwayatStatus();

        $riwayat->paket_id = $paket->id;
        $riwayat->user_id = auth()->id();
        $riwayat->status = 'Diterima';
        $riwayat->catatan = 'Paket baru diterima';
        $riwayat->tanggal_waktu = now();

        $riwayat->save();

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }
        // Menampilkan halaman tambah paket
    public function halamanCreate()
    {
        $pelanggan = Pelanggan::all();

        return view('admin.paket.create', [
            'pelanggan' => $pelanggan
        ]);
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


    // Menampilkan halaman cek resi publik
    public function halamanCekResi()
    {
        return view('public.cek-resi');
    }

    // Mencari paket berdasarkan nomor resi
    public function cekResi(Request $request)
    {
        $request->validate([
            'nomor_resi' => 'required|string'
        ]);

        $paket = Paket::where(
            'nomor_resi',
            $request->nomor_resi
        )->first();

        if (!$paket) {
            return back()
                ->withInput()
                ->with('error', 'Nomor resi tidak ditemukan.');
        }

        // Menyamarkan nomor telepon di server
        $telepon = $paket->telepon_penerima;

        $teleponDisamarkan = substr($telepon, 0, 7) . '****';

        // Mengambil riwayat status tanpa data petugas
        $riwayat = RiwayatStatus::where('paket_id', $paket->id)
            ->orderBy('tanggal_waktu', 'asc')
            ->get(['status', 'catatan', 'tanggal_waktu']);

        return view('public.cek-resi', [
            'hasil' => [
                'nomor_resi' => $paket->nomor_resi,
                'telepon' => $teleponDisamarkan,
                'status' => $paket->status,
                'riwayat' => $riwayat
            ]
        ]);
    }

}
