<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HewanQurban extends Model
{
    protected $table = 'hewan_qurbans';

    protected $fillable = [
        'jenis',
        'nama',
        'berat',
        'harga',
        'gambar',
        'warna',
        'usia',
        'kesehatan',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'harga' => 'decimal:2',
    ];

    /**
     * Get all penimbangan logs for this hewan.
     */
    public function logPenimbangan(): HasMany
    {
        return $this->hasMany(LogPenimbangan::class);
    }

    /**
     * Get total berat bersih (sum of all penimbangan logs).
     */
    public function getTotalBeratBersihAttribute(): float
    {
        return (float) $this->logPenimbangan()->sum('berat_kg');
    }

    /**
     * Get formatted total berat bersih.
     */
    public function getTotalBeratBersihFormattedAttribute(): string
    {
        return number_format($this->total_berat_bersih, 2, ',', '.') . ' kg';
    }

    /**
     * Get formatted price in Rupiah.
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Get formatted weight.
     */
    public function getBeratFormattedAttribute(): string
    {
        return number_format($this->berat, 1, ',', '.') . ' kg';
    }
}
