<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $fillable = [
        'paket_id',
        'user_id',
        'status',
        'catatan',
        'tanggal_waktu'
    ];
        public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
