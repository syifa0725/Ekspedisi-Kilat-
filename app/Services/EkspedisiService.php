<?php

namespace app\services;

use Illuminate\Support\Facades\Http;

class EkspedisiService
{
    public function getZona($kota)
    {
        $response = Http::withHeaders([
            'X-API-Key' => config('services.ekspedisi.api_key')
        ])->get(
            config('services.ekspedisi.url') . '/wilayah',
            [
                'kota' => $kota
            ]
        );

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }
}
