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
}
