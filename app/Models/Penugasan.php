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
        public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }
}
