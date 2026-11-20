<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarif';

    protected $fillable = [
        'zona',
        'nama_zona',
        'tarif_per_kg',
        'status_aktif'
    ];

    public function paket()
    {
        return $this->hasMany(Paket::class, 'tarif_id');
    }
}
