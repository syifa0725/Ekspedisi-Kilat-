<?php

namespace App\Services;

use App\Models\Tarif;

class TarifService
{
    public function getTarif($zona)
    {
        return Tarif::where('zona', $zona)
            ->where('status_aktif', true)
            ->first();
    }
        public function hitungOngkir($zona, $berat, $jenisLayanan)
    {
        $tarif = $this->getTarif($zona);

        if (!$tarif) {
            return null;
        }

        $beratTagihan = max(1, ceil($berat));

        $ongkir = $tarif->tarif_per_kg * $beratTagihan;

        if ($jenisLayanan == 'Express') {
            $ongkir = $ongkir + ($ongkir * 0.5);
        }

        return [
            'berat_tagihan' => $beratTagihan,
            'ongkir' => $ongkir
        ];
    }
}