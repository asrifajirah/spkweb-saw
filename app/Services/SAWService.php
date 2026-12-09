<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\DetailHasilPerhitungan;
use App\Models\HasilPerhitungan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SAWService
{
    /**
     * Hitung seluruh tahapan SAW untuk user tertentu tanpa menyimpan ke database.
     *
     * @return array<string, mixed>
     */
    public function calculateForUser(int $userId): array
    {
        $alternatifs = Alternatif::query()
            ->where('user_id', $userId)
            ->orderBy('kode_alternatif')
            ->get();

        $kriterias = Kriteria::query()
            ->where('user_id', $userId)
            ->orderBy('kode_kriteria')
            ->get();

        if ($alternatifs->isEmpty()) {
            throw new InvalidArgumentException('Minimal harus ada 1 data alternatif untuk melakukan perhitungan.');
        }

        if ($kriterias->isEmpty()) {
            throw new InvalidArgumentException('Minimal harus ada 1 data kriteria untuk melakukan perhitungan.');
        }

        $penilaians = Penilaian::query()
            ->where('user_id', $userId)
            ->get()
            ->keyBy(fn (Penilaian $p): string => "{$p->alternatif_id}_{$p->kriteria_id}");

        return $this->compute($alternatifs, $kriterias, $penilaians);
    }

    /**
     * Hitung dan simpan hasil perhitungan SAW ke database.
     */
    public function calculateAndStore(int $userId): HasilPerhitungan
    {
        $result = $this->calculateForUser($userId);

        return DB::transaction(function () use ($userId, $result): HasilPerhitungan {
            $hasil = HasilPerhitungan::create([
                'user_id' => $userId,
                'tanggal_perhitungan' => now(),
                'total_alternatif' => count($result['alternatifs']),
                'total_kriteria' => count($result['kriterias']),
                'snapshot_data' => $result,
            ]);

            foreach ($result['ranking'] as $row) {
                DetailHasilPerhitungan::create([
                    'hasil_perhitungan_id' => $hasil->id,
                    'alternatif_id' => $row['alternatif_id'],
                    'kode_alternatif' => $row['kode_alternatif'],
                    'nama_alternatif' => $row['nama_alternatif'],
                    'nilai_preferensi' => $row['nilai_preferensi'],
                    'peringkat' => $row['peringkat'],
                    'detail_normalisasi' => $row['rincian'],
                ]);
            }

            return $hasil->load('details');
        });
    }

    /**
     * Inti algoritma Simple Additive Weighting (SAW).
     *
     * @param  Collection<int, Alternatif>  $alternatifs
     * @param  Collection<int, Kriteria>  $kriterias
     * @param  Collection<string, Penilaian>  $penilaians
     * @return array<string, mixed>
     */
    public function compute(Collection $alternatifs, Collection $kriterias, Collection $penilaians): array
    {
        // 1. Normalisasi Bobot: wj = Wj / ΣWj
        $totalBobot = (float) $kriterias->sum('bobot');
        if ($totalBobot <= 0.0) {
            throw new InvalidArgumentException('Total bobot kriteria harus lebih besar dari 0.');
        }

        $kriteriaData = [];
        foreach ($kriterias as $k) {
            $kriteriaData[] = [
                'id' => $k->id,
                'kode_kriteria' => $k->kode_kriteria,
                'nama_kriteria' => $k->nama_kriteria,
                'bobot_awal' => (float) $k->bobot,
                'bobot_normalisasi' => (float) $k->bobot / $totalBobot,
                'atribut' => $k->atribut,
            ];
        }

        // 2. Matriks Keputusan X = [xij] & Validasi kelengkapan
        $matriksKeputusan = [];
        $missing = [];
        foreach ($alternatifs as $alt) {
            $row = [];
            foreach ($kriterias as $k) {
                $key = "{$alt->id}_{$k->id}";
                $penilaian = $penilaians->get($key);
                if ($penilaian === null || $penilaian->nilai === null) {
                    $missing[] = "{$alt->kode_alternatif} ({$k->kode_kriteria})";
                } else {
                    $row[$k->id] = (float) $penilaian->nilai;
                }
            }
            $matriksKeputusan[$alt->id] = $row;
        }

        if ($missing !== []) {
            $sample = implode(', ', array_slice($missing, 0, 5));
            throw new InvalidArgumentException("Penilaian belum lengkap pada: {$sample}.");
        }

        // 3. Nilai Max & Min per kriteria
        $minMax = [];
        foreach ($kriterias as $k) {
            $values = array_map(fn (Alternatif $alt): float => $matriksKeputusan[$alt->id][$k->id], $alternatifs->all());
            $minMax[$k->id] = [
                'max' => max($values),
                'min' => min($values),
            ];
        }

        // 4. Normalisasi Matriks R = [rij]
        // Benefit: rij = xij / max(xij)
        // Cost:    rij = min(xij) / xij
        $matriksNormalisasi = [];
        foreach ($alternatifs as $alt) {
            $row = [];
            foreach ($kriterias as $k) {
                $xij = $matriksKeputusan[$alt->id][$k->id];
                $max = $minMax[$k->id]['max'];
                $min = $minMax[$k->id]['min'];

                if ($k->atribut === 'benefit') {
                    $rij = $max > 0.0 ? $xij / $max : 0.0;
                } else {
                    if ($xij <= 0.0) {
                        $rij = $min <= 0.0 ? 1.0 : 0.0;
                    } else {
                        $rij = $min / $xij;
                    }
                }

                $row[$k->id] = $rij;
            }
            $matriksNormalisasi[$alt->id] = $row;
        }

        // 5. Perhitungan Nilai Preferensi Vi = Σ(wj * rij)
        $preferensi = [];
        foreach ($alternatifs as $alt) {
            $totalVi = 0.0;
            $rincian = [];

            foreach ($kriteriaData as $k) {
                $kId = $k['id'];
                $rij = $matriksNormalisasi[$alt->id][$kId];
                $wj = $k['bobot_normalisasi'];
                $terbobot = $wj * $rij;
                $totalVi += $terbobot;

                $rincian[] = [
                    'kriteria_id' => $kId,
                    'kode_kriteria' => $k['kode_kriteria'],
                    'nama_kriteria' => $k['nama_kriteria'],
                    'atribut' => $k['atribut'],
                    'nilai_asli' => $matriksKeputusan[$alt->id][$kId],
                    'rij' => $rij,
                    'wj' => $wj,
                    'terbobot' => $terbobot,
                ];
            }

            $preferensi[] = [
                'alternatif_id' => $alt->id,
                'kode_alternatif' => $alt->kode_alternatif,
                'nama_alternatif' => $alt->nama_alternatif,
                'keterangan' => $alt->keterangan,
                'nilai_preferensi' => $totalVi,
                'rincian' => $rincian,
            ];
        }

        // 6. Perangkingan (urutkan dari terbesar ke terkecil, tie-handling konsisten)
        usort($preferensi, function (array $a, array $b): int {
            $diff = $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            if ($diff !== 0) {
                return $diff;
            }

            return $a['kode_alternatif'] <=> $b['kode_alternatif'];
        });

        $currentRank = 1;
        $prevScore = null;
        foreach ($preferensi as $index => &$item) {
            if ($prevScore !== null && abs($item['nilai_preferensi'] - $prevScore) > 1e-9) {
                $currentRank = $index + 1;
            }
            $item['peringkat'] = $currentRank;
            $prevScore = $item['nilai_preferensi'];
        }
        unset($item);

        return [
            'kriterias' => $kriteriaData,
            'alternatifs' => $alternatifs->map(fn (Alternatif $a): array => [
                'id' => $a->id,
                'kode_alternatif' => $a->kode_alternatif,
                'nama_alternatif' => $a->nama_alternatif,
                'keterangan' => $a->keterangan,
            ])->values()->all(),
            'total_bobot_awal' => $totalBobot,
            'matriks_keputusan' => $matriksKeputusan,
            'min_max' => $minMax,
            'matriks_normalisasi' => $matriksNormalisasi,
            'ranking' => $preferensi,
        ];
    }
}
