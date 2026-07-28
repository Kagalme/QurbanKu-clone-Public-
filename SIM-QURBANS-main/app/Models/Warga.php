<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'wargas';

    protected $fillable = [
        'nama',
        'nomor_hp',
        'rt',
        'rw',
        'alamat',
        'status_distribusi',
    ];
}
