<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailHasilPerhitungan extends Model
{
    protected $table = 'detail_hasil_perhitungan';

    protected $fillable = [
        'hasil_perhitungan_id',
        'alternatif_id',
        'kode_alternatif',
        'nama_alternatif',
        'nilai_preferensi',
        'peringkat',
        'detail_normalisasi',
    ];

    protected function casts(): array
    {
        return [
            'nilai_preferensi' => 'float',
            'peringkat' => 'integer',
            'detail_normalisasi' => 'array',
        ];
    }

    public function hasilPerhitungan(): BelongsTo
    {
        return $this->belongsTo(HasilPerhitungan::class, 'hasil_perhitungan_id');
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}
