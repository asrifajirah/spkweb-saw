<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilPerhitungan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $totalAlternatif = Alternatif::where('user_id', $userId)->count();
        $totalKriteria = Kriteria::where('user_id', $userId)->count();
        $totalPenilaian = Penilaian::where('user_id', $userId)->count();
        $totalPerhitungan = HasilPerhitungan::where('user_id', $userId)->count();

        $latestCalculation = HasilPerhitungan::where('user_id', $userId)
            ->with('details')
            ->latest('tanggal_perhitungan')
            ->first();

        $recentCalculations = HasilPerhitungan::where('user_id', $userId)
            ->latest('tanggal_perhitungan')
            ->take(5)
            ->get(['id', 'tanggal_perhitungan', 'total_alternatif', 'total_kriteria']);

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_alternatif' => $totalAlternatif,
                'total_kriteria' => $totalKriteria,
                'total_penilaian' => $totalPenilaian,
                'total_perhitungan' => $totalPerhitungan,
            ],
            'latestCalculation' => $latestCalculation,
            'recentCalculations' => $recentCalculations,
        ]);
    }
}
