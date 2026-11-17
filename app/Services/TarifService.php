<?php

namespace App\Services;

use App\Models\Tarif;

class TarifService
{
    // Mengambil tarif aktif berdasarkan zona
    public function getTarif($zona)
    {
        return Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();
    }

    // Menghitung ongkir paket
    public function hitungOngkir($zona, $berat, $jenisLayanan)
    {
        $tarif = $this->getTarif($zona);

        if (!$tarif) {
            return null;
        }

        // Membulatkan berat ke atas, minimal 1 kg
        $beratTagihan = max(1, ceil($berat));

        // Menghitung ongkir reguler
        $ongkir = $tarif->tarif_per_kg * $beratTagihan;

        // Express mendapat tambahan biaya 50%
        if ($jenisLayanan === 'Express') {
            $ongkir = $ongkir * 1.5;
        }

        return [
            'berat_tagihan' => $beratTagihan,
            'ongkir' => $ongkir
        ];
    }
}
