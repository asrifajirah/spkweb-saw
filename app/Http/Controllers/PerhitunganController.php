<?php

namespace App\Http\Controllers;

use App\Models\HasilPerhitungan;
use App\Services\SAWService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class PerhitunganController extends Controller
{
    public function __construct(public SAWService $sawService) {}

    public function index(Request $request): Response
    {
        $userId = $request->user()->id;
        $preview = null;
        $error = null;

        try {
            $preview = $this->sawService->calculateForUser($userId);
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }

        $riwayat = HasilPerhitungan::where('user_id', $userId)
            ->latest('tanggal_perhitungan')
            ->take(10)
            ->get(['id', 'tanggal_perhitungan', 'total_alternatif', 'total_kriteria']);

        return Inertia::render('Perhitungan/Index', [
            'preview' => $preview,
            'calculationError' => $error,
            'riwayat' => $riwayat,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $hasil = $this->sawService->calculateAndStore($request->user()->id);

            return redirect()
                ->route('perhitungan.show', $hasil->id)
                ->with('success', 'Perhitungan SAW berhasil dijalankan dan disimpan.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function ranking(Request $request): Response
    {
        $userId = $request->user()->id;
        $search = $request->string('search')->trim()->toString();

        $latest = HasilPerhitungan::where('user_id', $userId)
            ->with(['details' => function ($query) use ($search) {
                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('kode_alternatif', 'like', "%{$search}%")
                            ->orWhere('nama_alternatif', 'like', "%{$search}%");
                    });
                }
            }])
            ->latest('tanggal_perhitungan')
            ->first();

        return Inertia::render('Perangkingan/Index', [
            'hasil' => $latest,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function show(Request $request, HasilPerhitungan $hasilPerhitungan): Response
    {
        Gate::authorize('view', $hasilPerhitungan);

        $hasilPerhitungan->load('details');

        return Inertia::render('Perhitungan/Show', [
            'hasil' => $hasilPerhitungan,
        ]);
    }
}
