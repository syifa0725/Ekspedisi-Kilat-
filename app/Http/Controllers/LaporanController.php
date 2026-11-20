<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\User;
use App\Models\Penugasan;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        // Filter periode berdasarkan tanggal masuk paket
        $query = Paket::query();

        if ($tanggalAwal) {
            $query->whereDate('tanggal_masuk', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir) {
            $query->whereDate('tanggal_masuk', '<=', $tanggalAkhir);
        }

        // Jumlah paket berdasarkan status saat ini
        $laporanStatus = (clone $query)
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        // Laporan pengiriman dan pendapatan per zona
        $laporanZona = (clone $query)
            ->select(
                'zona',
                DB::raw('COUNT(*) as jumlah_paket'),
                DB::raw('SUM(ongkir) as total_ongkir'),
                DB::raw('SUM(biaya_cod) as total_biaya_cod'),
                DB::raw('SUM(ongkir + biaya_cod) as total_pendapatan')
            )
            ->groupBy('zona')
            ->orderBy('zona')
            ->get();

        // Total keseluruhan
        $totalPaket = (clone $query)->count();

        $totalPendapatan = (clone $query)
            ->selectRaw('COALESCE(SUM(ongkir + biaya_cod), 0) as total')
            ->value('total');

        // Rekap COD semua periode sampai hari ini
        // Ambil penugasan selesai terbaru untuk setiap paket
        $penugasanCod = Penugasan::with(['paket.setoranCod'])
            ->where('status_penugasan', 'Selesai')
            ->whereHas('paket', function ($q) {
                $q->where('status', 'Terkirim')
                    ->where('nilai_cod', '>', 0);
            })
            ->orderByDesc('tanggal_penugasan')
            ->get()
            ->unique('paket_id')
            ->groupBy('kurir_id');

        $laporanCod = User::where('role', 'kurir')
            ->get()
            ->map(function ($kurir) use ($penugasanCod) {

                $paketCod = $penugasanCod->get($kurir->id, collect());

                return [
                    'nama_kurir' => $kurir->nama,
                    'jumlah_paket_cod' => $paketCod->count(),

                    'sudah_disetor' => $paketCod
                        ->filter(fn ($penugasan) => $penugasan->paket->setoranCod)
                        ->sum(fn ($penugasan) => $penugasan->paket->setoranCod->jumlah_setoran),

                    'belum_disetor' => $paketCod
                        ->filter(fn ($penugasan) => !$penugasan->paket->setoranCod)
                        ->sum(fn ($penugasan) => $penugasan->paket->nilai_cod),
                ];
            });

        return view('manajer.laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'laporanStatus',
            'laporanZona',
            'totalPaket',
            'totalPendapatan',
            'laporanCod'
        ));
    }
}
