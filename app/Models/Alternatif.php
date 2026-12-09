<?php

namespace App\Models;

use Database\Factories\AlternatifFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    /** @use HasFactory<AlternatifFactory> */
    use HasFactory;

    protected $table = 'alternatif';

    protected $fillable = [
        'user_id',
        'kode_alternatif',
        'nama_alternatif',
        'keterangan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'alternatif_id');
    }
}
