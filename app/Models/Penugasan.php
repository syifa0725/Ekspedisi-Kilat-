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
}
