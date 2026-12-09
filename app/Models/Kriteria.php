<?php

namespace App\Models;

use Database\Factories\KriteriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    /** @use HasFactory<KriteriaFactory> */
    use HasFactory;

    protected $table = 'kriteria';

    protected $fillable = [
        'user_id',
        'kode_kriteria',
        'nama_kriteria',
        'bobot',
        'atribut',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'kriteria_id');
    }
}
