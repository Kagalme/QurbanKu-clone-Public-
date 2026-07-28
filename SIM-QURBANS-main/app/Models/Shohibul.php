<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shohibul extends Model
{
    protected $table = 'shohibuls';

    protected $fillable = [
        'nama',
        'nomor',
        'alamat',
        'status_pembayaran',
        'status_distribusi',
        'bukti_penerimaan',
    ];

    /**
     * Get the formatted status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'belum_bayar' => 'Belum Bayar',
            'dp' => 'DP',
            'lunas' => 'Lunas',
            default => $this->status_pembayaran,
        };
    }
}
