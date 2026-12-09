<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Perhitungan SAW</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #18181b; line-height: 1.45; }
        .header { border-bottom: 2px solid #18181b; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 16px; font-weight: bold; margin: 0 0 4px 0; }
        .meta { font-size: 10px; color: #52525b; margin: 0; }
        h2 { font-size: 12px; margin: 16px 0 6px 0; border-left: 3px solid #0f766e; padding-left: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d4d4d8; padding: 6px 8px; text-align: left; }
        th { background-color: #f4f4f5; font-weight: bold; }
        .num { text-align: right; }
        .center { text-align: center; }
        .rank-1 { background-color: #f0fdfa; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Laporan Hasil Perhitungan SPK — Metode Simple Additive Weighting (SAW)</p>
        <p class="meta">
            Pengguna: {{ $hasil->user->name ?? '-' }} ({{ $hasil->user->username ?? '-' }}) |
            Tanggal: {{ $hasil->tanggal_perhitungan->format('d/m/Y H:i') }} |
            Alternatif: {{ $hasil->total_alternatif }} |
            Kriteria: {{ $hasil->total_kriteria }}
        </p>
    </div>

    <h2>1. Hasil Perangkingan Akhir</h2>
    <table>
        <thead>
            <tr>
                <th class="center" width="10%">Peringkat</th>
                <th width="18%">Kode</th>
                <th>Nama Alternatif</th>
                <th class="num" width="22%">Nilai Preferensi (Vi)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hasil->details as $detail)
                <tr class="{{ $detail->peringkat === 1 ? 'rank-1' : '' }}">
                    <td class="center">{{ $detail->peringkat }}</td>
                    <td>{{ $detail->kode_alternatif }}</td>
                    <td>{{ $detail->nama_alternatif }}</td>
                    <td class="num">{{ number_format((float) $detail->nilai_preferensi, 6) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (!empty($snapshot['kriterias']))
        <h2>2. Kriteria & Normalisasi Bobot</h2>
        <table>
            <thead>
                <tr>
                    <th width="15%">Kode</th>
                    <th>Nama Kriteria</th>
                    <th class="center" width="15%">Atribut</th>
                    <th class="num" width="18%">Bobot Awal</th>
                    <th class="num" width="20%">Bobot Normalisasi (wj)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($snapshot['kriterias'] as $k)
                    <tr>
                        <td>{{ $k['kode_kriteria'] }}</td>
                        <td>{{ $k['nama_kriteria'] }}</td>
                        <td class="center">{{ strtoupper($k['atribut']) }}</td>
                        <td class="num">{{ number_format((float) $k['bobot_awal'], 4) }}</td>
                        <td class="num">{{ number_format((float) $k['bobot_normalisasi'], 6) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
