<?php

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\SAWService;
use Illuminate\Support\Collection;

test('saw service calculates weights, benefit/cost normalization, preference values, and ranking accurately', function () {
    $service = new SAWService;

    $a1 = new Alternatif(['kode_alternatif' => 'A1', 'nama_alternatif' => 'Laptop Alpha']);
    $a1->id = 1;
    $a2 = new Alternatif(['kode_alternatif' => 'A2', 'nama_alternatif' => 'Laptop Beta']);
    $a2->id = 2;
    $a3 = new Alternatif(['kode_alternatif' => 'A3', 'nama_alternatif' => 'Laptop Gamma']);
    $a3->id = 3;

    // C1: Harga (Cost, bobot 30), C2: RAM (Benefit, bobot 50), C3: Berat (Cost, bobot 20)
    // Total bobot = 100 -> w1 = 0.3, w2 = 0.5, w3 = 0.2
    $c1 = new Kriteria(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'bobot' => 30, 'atribut' => 'cost']);
    $c1->id = 1;
    $c2 = new Kriteria(['kode_kriteria' => 'C2', 'nama_kriteria' => 'RAM', 'bobot' => 50, 'atribut' => 'benefit']);
    $c2->id = 2;
    $c3 = new Kriteria(['kode_kriteria' => 'C3', 'nama_kriteria' => 'Berat', 'bobot' => 20, 'atribut' => 'cost']);
    $c3->id = 3;

    $penilaians = new Collection([
        '1_1' => new Penilaian(['alternatif_id' => 1, 'kriteria_id' => 1, 'nilai' => 10]),
        '1_2' => new Penilaian(['alternatif_id' => 1, 'kriteria_id' => 2, 'nilai' => 16]),
        '1_3' => new Penilaian(['alternatif_id' => 1, 'kriteria_id' => 3, 'nilai' => 2]),

        '2_1' => new Penilaian(['alternatif_id' => 2, 'kriteria_id' => 1, 'nilai' => 8]),
        '2_2' => new Penilaian(['alternatif_id' => 2, 'kriteria_id' => 2, 'nilai' => 8]),
        '2_3' => new Penilaian(['alternatif_id' => 2, 'kriteria_id' => 3, 'nilai' => 1.5]),

        '3_1' => new Penilaian(['alternatif_id' => 3, 'kriteria_id' => 1, 'nilai' => 12]),
        '3_2' => new Penilaian(['alternatif_id' => 3, 'kriteria_id' => 2, 'nilai' => 32]),
        '3_3' => new Penilaian(['alternatif_id' => 3, 'kriteria_id' => 3, 'nilai' => 2.5]),
    ]);

    $result = $service->compute(new Collection([$a1, $a2, $a3]), new Collection([$c1, $c2, $c3]), $penilaians);

    // Manual check:
    // C1 (cost, min=8): A1=8/10=0.8, A2=8/8=1.0, A3=8/12=0.666667
    // C2 (benefit, max=32): A1=16/32=0.5, A2=8/32=0.25, A3=32/32=1.0
    // C3 (cost, min=1.5): A1=1.5/2=0.75, A2=1.5/1.5=1.0, A3=1.5/2.5=0.6
    // V1 = 0.3(0.8) + 0.5(0.5) + 0.2(0.75) = 0.24 + 0.25 + 0.15 = 0.64
    // V2 = 0.3(1.0) + 0.5(0.25) + 0.2(1.0) = 0.30 + 0.125 + 0.20 = 0.625
    // V3 = 0.3(0.666667) + 0.5(1.0) + 0.2(0.6) = 0.20 + 0.50 + 0.12 = 0.82

    expect($result['ranking'][0]['kode_alternatif'])->toBe('A3')
        ->and($result['ranking'][0]['peringkat'])->toBe(1)
        ->and($result['ranking'][0]['nilai_preferensi'])->toEqualWithDelta(0.82, 1e-6)
        ->and($result['ranking'][1]['kode_alternatif'])->toBe('A1')
        ->and($result['ranking'][1]['peringkat'])->toBe(2)
        ->and($result['ranking'][1]['nilai_preferensi'])->toEqualWithDelta(0.64, 1e-6)
        ->and($result['ranking'][2]['kode_alternatif'])->toBe('A2')
        ->and($result['ranking'][2]['peringkat'])->toBe(3)
        ->and($result['ranking'][2]['nilai_preferensi'])->toEqualWithDelta(0.625, 1e-6);
});

test('saw service throws exception when total weight is zero', function () {
    $service = new SAWService;
    $a1 = new Alternatif(['kode_alternatif' => 'A1', 'nama_alternatif' => 'Alt 1']);
    $a1->id = 1;
    $c1 = new Kriteria(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Krit 1', 'bobot' => 0, 'atribut' => 'benefit']);
    $c1->id = 1;

    $service->compute(new Collection([$a1]), new Collection([$c1]), new Collection);
})->throws(InvalidArgumentException::class, 'Total bobot kriteria harus lebih besar dari 0.');

test('saw service handles zero max/min safely without division by zero', function () {
    $service = new SAWService;
    $a1 = new Alternatif(['kode_alternatif' => 'A1', 'nama_alternatif' => 'Alt 1']);
    $a1->id = 1;
    $c1 = new Kriteria(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Krit 1', 'bobot' => 10, 'atribut' => 'benefit']);
    $c1->id = 1;
    $c2 = new Kriteria(['kode_kriteria' => 'C2', 'nama_kriteria' => 'Krit 2', 'bobot' => 10, 'atribut' => 'cost']);
    $c2->id = 2;

    $penilaians = new Collection([
        '1_1' => new Penilaian(['alternatif_id' => 1, 'kriteria_id' => 1, 'nilai' => 0]),
        '1_2' => new Penilaian(['alternatif_id' => 1, 'kriteria_id' => 2, 'nilai' => 0]),
    ]);

    $result = $service->compute(new Collection([$a1]), new Collection([$c1, $c2]), $penilaians);
    expect($result['ranking'][0]['nilai_preferensi'])->toEqualWithDelta(0.5, 1e-6);
});
