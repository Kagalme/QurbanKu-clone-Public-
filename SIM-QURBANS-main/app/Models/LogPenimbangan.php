<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPenimbangan extends Model
{
    protected $table = 'log_penimbangan';

    protected $fillable = [
        'hewan_qurban_id',
        'berat_kg',
        'keterangan',
    ];

    protected $casts = [
        'berat_kg' => 'decimal:2',
    ];

    /**
     * Get the hewan qurban that owns this log.
     */
    public function hewanQurban(): BelongsTo
    {
        return $this->belongsTo(HewanQurban::class);
    }

    /**
     * Get formatted weight.
     */
    public function getBeratFormattedAttribute(): string
    {
        return number_format($this->berat_kg, 2, ',', '.') . ' kg';
    }
}
