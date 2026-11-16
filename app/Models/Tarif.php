<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarif';

    protected $fillable = [
        'zona',
        'tarif_per_kg',
        'status_aktif'
    ];
}
