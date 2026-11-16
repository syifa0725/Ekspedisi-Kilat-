<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Tarif;
use App\Models\RiwayatStatus;
use App\Services\EkspedisiService;
use App\Services\TarifService;

class PaketController extends Controller
{
    // Menampilkan semua data paket
    public function index()
    {
        $paket = Paket::all();

        return response()->json($paket);
    }

    // Menyimpan paket baru
    public function store(
        Request $request,
        EkspedisiService $ekspedisiService,
        TarifService $tarifService
    ) {
        // Validasi data paket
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

        // Mengambil zona berdasarkan kota tujuan
        $hasilZona = $ekspedisiService->getZona(
            $request->kota_tujuan
        );

        // Mengecek hasil API
        if (!$hasilZona || !isset($hasilZona['zona'])) {
            return response()->json([
                'pesan' => 'Zona tujuan tidak ditemukan'
            ], 422);
        }

        $zona = $hasilZona['zona'];

        // Menghitung ongkir paket
        $hasilTarif = $tarifService->hitungOngkir(
            $zona,
            $request->berat,
            $request->jenis_layanan
        );

        // Mengecek ketersediaan tarif
        if (!$hasilTarif) {
            return response()->json([
                'pesan' => 'Tarif untuk zona ini belum tersedia'
            ], 422);
        }

        $beratTagihan = $hasilTarif['berat_tagihan'];
        $ongkir = $hasilTarif['ongkir'];

        // Membuat nomor resi otomatis
        $nomorResi = 'PKE-' . now()->format('ymd') . '-' . str_pad(
            Paket::whereDate('tanggal_masuk', today())->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        // Menentukan nilai COD
        $nilaiCod = $request->nilai_cod ?? 0;

        // Menghitung biaya COD
        $biayaCod = 0;

        if ($nilaiCod > 0) {
            $biayaCod = max(2000, $nilaiCod * 0.02);
        }

        // Menentukan metode pembayaran
        $metodePembayaran = $request->metode_pembayaran ?? 'Tunai';

        // Menyimpan data paket ke database
        $paket = Paket::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tarif_id' => Tarif::where('zona', $zona)
                ->where('status_aktif', true)
                ->value('id'),
            'nomor_resi' => $nomorResi,
            'nama_penerima' => $request->nama_penerima,
            'telepon_penerima' => $request->telepon_penerima,
            'alamat_penerima' => $request->alamat_penerima,
            'kota_tujuan' => $request->kota_tujuan,
            'zona' => $zona,
            'berat' => $request->berat,
            'berat_tagihan' => $beratTagihan,
            'jenis_layanan' => $request->jenis_layanan,
            'ongkir' => $ongkir,
            'nilai_cod' => $nilaiCod,
            'biaya_cod' => $biayaCod,
            'metode_pembayaran' => $metodePembayaran,
            'status' => 'Diterima',
            'tanggal_masuk' => now(),
        ]);

        // Menyimpan riwayat status pertama
        RiwayatStatus::create([
            'paket_id' => $paket->id,
            'user_id' => 1,
            'status' => 'Diterima',
            'catatan' => 'Paket baru diterima',
            'tanggal_waktu' => now(),
        ]);

        // Mengirim respons setelah paket berhasil dibuat
        return response()->json([
            'pesan' => 'Paket berhasil dibuat',
            'data' => $paket
        ], 201);
    }
}
