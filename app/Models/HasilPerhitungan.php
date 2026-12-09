<?php

namespace App\Models;

use Database\Factories\HasilPerhitunganFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilPerhitungan extends Model
{
    /** @use HasFactory<HasilPerhitunganFactory> */
    use HasFactory;

    protected $table = 'hasil_perhitungan';

    protected $fillable = [
        'user_id',
        'tanggal_perhitungan',
        'total_alternatif',
        'total_kriteria',
        'snapshot_data',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perhitungan' => 'datetime',
            'snapshot_data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailHasilPerhitungan::class, 'hasil_perhitungan_id')->orderBy('peringkat');
    }
}
