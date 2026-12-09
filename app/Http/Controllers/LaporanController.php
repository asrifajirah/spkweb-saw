<?php

namespace App\Http\Controllers;

use App\Models\HasilPerhitungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class LaporanController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $riwayat = HasilPerhitungan::where('user_id', $userId)
            ->with('details')
            ->latest('tanggal_perhitungan')
            ->paginate(10);

        return Inertia::render('Laporan/Index', [
            'riwayat' => $riwayat,
        ]);
    }

    public function exportPdf(Request $request, HasilPerhitungan $hasilPerhitungan): HttpResponse
    {
        Gate::authorize('view', $hasilPerhitungan);

        $hasilPerhitungan->load('details', 'user');

        $pdf = Pdf::loadView('laporan.pdf', [
            'hasil' => $hasilPerhitungan,
            'snapshot' => $hasilPerhitungan->snapshot_data ?? [],
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-saw-'.$hasilPerhitungan->id.'.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request, HasilPerhitungan $hasilPerhitungan): BinaryFileResponse
    {
        Gate::authorize('view', $hasilPerhitungan);

        $hasilPerhitungan->load('details');
        $snapshot = $hasilPerhitungan->snapshot_data ?? [];

        $tempPath = storage_path('app/private/laporan-saw-'.$hasilPerhitungan->id.'-'.uniqid().'.xlsx');
        if (! is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }

        $writer = new Writer;
        $writer->openToFile($tempPath);

        $writer->addRow(Row::fromValues(['LAPORAN HASIL PERHITUNGAN SPK METODE SAW']));
        $writer->addRow(Row::fromValues(['Tanggal Perhitungan', $hasilPerhitungan->tanggal_perhitungan->format('d/m/Y H:i')]));
        $writer->addRow(Row::fromValues(['Total Alternatif', $hasilPerhitungan->total_alternatif]));
        $writer->addRow(Row::fromValues(['Total Kriteria', $hasilPerhitungan->total_kriteria]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(Row::fromValues(['HASIL PERANGKINGAN']));
        $writer->addRow(Row::fromValues(['Peringkat', 'Kode Alternatif', 'Nama Alternatif', 'Nilai Preferensi']));

        foreach ($hasilPerhitungan->details as $detail) {
            $writer->addRow(Row::fromValues([
                $detail->peringkat,
                $detail->kode_alternatif,
                $detail->nama_alternatif,
                round((float) $detail->nilai_preferensi, 6),
            ]));
        }

        if (! empty($snapshot['kriterias'])) {
            $writer->addRow(Row::fromValues([]));
            $writer->addRow(Row::fromValues(['DATA KRITERIA & BOBOT']));
            $writer->addRow(Row::fromValues(['Kode', 'Nama Kriteria', 'Atribut', 'Bobot Awal', 'Bobot Normalisasi']));
            foreach ($snapshot['kriterias'] as $k) {
                $writer->addRow(Row::fromValues([
                    $k['kode_kriteria'],
                    $k['nama_kriteria'],
                    strtoupper($k['atribut']),
                    $k['bobot_awal'],
                    round((float) $k['bobot_normalisasi'], 6),
                ]));
            }
        }

        $writer->close();

        return response()->download($tempPath, 'laporan-saw-'.$hasilPerhitungan->id.'.xlsx')->deleteFileAfterSend(true);
    }
}
