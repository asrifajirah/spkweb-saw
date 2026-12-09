<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PenilaianController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $alternatifs = Alternatif::where('user_id', $userId)
            ->orderBy('kode_alternatif')
            ->get(['id', 'kode_alternatif', 'nama_alternatif']);

        $kriterias = Kriteria::where('user_id', $userId)
            ->orderBy('kode_kriteria')
            ->get(['id', 'kode_kriteria', 'nama_kriteria', 'atribut', 'bobot']);

        $penilaians = Penilaian::where('user_id', $userId)
            ->get(['id', 'alternatif_id', 'kriteria_id', 'nilai']);

        $matrix = [];
        foreach ($penilaians as $p) {
            $matrix[$p->alternatif_id][$p->kriteria_id] = (float) $p->nilai;
        }

        $totalExpected = $alternatifs->count() * $kriterias->count();
        $isComplete = $totalExpected > 0 && $penilaians->count() >= $totalExpected;

        return Inertia::render('Penilaian/Index', [
            'alternatifs' => $alternatifs,
            'kriterias' => $kriterias,
            'matrix' => $matrix,
            'isComplete' => $isComplete,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'alternatif_id' => [
                'required',
                Rule::exists('alternatif', 'id')->where('user_id', $userId),
            ],
            'nilai' => ['required', 'array'],
            'nilai.*' => ['required', 'numeric', 'min:0'],
        ]);

        $validKriteriaIds = Kriteria::where('user_id', $userId)->pluck('id')->all();

        DB::transaction(function () use ($userId, $validated, $validKriteriaIds): void {
            foreach ($validated['nilai'] as $kriteriaId => $nilai) {
                if (! in_array((int) $kriteriaId, $validKriteriaIds, true)) {
                    continue;
                }

                Penilaian::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'alternatif_id' => (int) $validated['alternatif_id'],
                        'kriteria_id' => (int) $kriteriaId,
                    ],
                    [
                        'nilai' => (float) $nilai,
                    ]
                );
            }
        });

        return back()->with('success', 'Penilaian alternatif berhasil disimpan.');
    }

    public function destroyByAlternatif(Request $request, Alternatif $alternatif): RedirectResponse
    {
        if ($alternatif->user_id !== $request->user()->id) {
            abort(403);
        }

        Penilaian::where('user_id', $request->user()->id)
            ->where('alternatif_id', $alternatif->id)
            ->delete();

        return back()->with('success', 'Penilaian alternatif berhasil dihapus.');
    }
}
