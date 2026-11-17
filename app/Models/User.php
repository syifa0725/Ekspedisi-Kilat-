<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'kode_kurir',
        'nomor_telepon',
        'role',
        'status_aktif',
        'wajib_ganti_password'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status_aktif' => 'boolean',
            'wajib_ganti_password' => 'boolean',
        ];
    }
        public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'kurir_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'user_id');
    }

    public function setoranCod()
    {
        return $this->hasMany(SetoranCod::class, 'admin_id');
    }
}