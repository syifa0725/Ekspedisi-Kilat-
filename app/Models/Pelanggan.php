<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table ='pelanggan';
    protected $fillable =[
        'Nama',
        'Nomor_Telepon',
        'Alamat'
    ];
    public function paket()
{
    return $this->hasMany(Paket::class, 'pelanggan_id');
}
}
