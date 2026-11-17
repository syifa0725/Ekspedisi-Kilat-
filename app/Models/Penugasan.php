<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    protected $table = 'penugasan';

    protected $fillable = [
        'paket_id',
        'kurir_id',
        'tanggal_penugasan',
        'status_penugasan'
    ];

    // Relasi ke tabel paket
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    // Relasi ke tabel users sebagai kurir
    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }
}
