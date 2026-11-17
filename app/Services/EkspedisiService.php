<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EkspedisiService
{
    // Mencari zona berdasarkan kota tujuan
    public function getZona($kota)
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => config('services.ekspedisi.api_key')
            ])
            ->timeout(10)
            ->get(
                config('services.ekspedisi.url') . '/wilayah',
                [
                    'kota' => $kota
                ]
            );

            if ($response->successful()) {
                return $response->json();
            }

            return null;

        } catch (\Exception $e) {
            return null;
        }
    }
}
