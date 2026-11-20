<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'pelanggan_id',
        'tarif_id',
        'nomor_resi',
        'nama_penerima',
        'telepon_penerima',
        'alamat_penerima',
        'kota_tujuan',
        'zona',
        'zona_manual',
        'berat',
        'berat_tagihan',
        'perlu_verifikasi',
        'jenis_layanan',
        'ongkir',
        'nilai_cod',
        'biaya_cod',
        'metode_pembayaran',
        'status',
        'jumlah_gagal',
        'tanggal_masuk'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function tarif()
    {
        return $this->belongsTo(Tarif::class, 'tarif_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'paket_id');
    }

    public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'paket_id');
    }

    public function setoranCod()
    {
        return $this->hasOne(SetoranCod::class, 'paket_id');
    }
}
