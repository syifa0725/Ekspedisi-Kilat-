<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetoranCod extends Model
{
     protected $table = 'setoran_cod';

    protected $fillable = [
        'paket_id',
        'admin_id',
        'jumlah_setoran',
        'tanggal_setoran'
    ];
        public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
