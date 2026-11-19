<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retur extends Model
{
    protected $table = 'retur';

    protected $fillable = [
        'paket_id',
        'admin_id',
        'alasan',
        'tanggal_retur'
    ];
}