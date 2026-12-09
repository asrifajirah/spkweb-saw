<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class KriteriaController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $kriterias = Kriteria::query()
            ->where('user_id', $userId)
            ->orderBy('kode_kriteria')
            ->get();

        $totalBobot = (float) $kriterias->sum('bobot');

        $kriteriasData = $kriterias->map(function (Kriteria $k) use ($totalBobot): array {
            return [
                'id' => $k->id,
                'kode_kriteria' => $k->kode_kriteria,
                'nama_kriteria' => $k->nama_kriteria,
                'bobot' => (float) $k->bobot,
                'bobot_normalisasi' => $totalBobot > 0 ? round((float) $k->bobot / $totalBobot, 6) : 0.0,
                'atribut' => $k->atribut,
            ];
        });

        return Inertia::render('Kriteria/Index', [
            'kriterias' => $kriteriasData,
            'totalBobotAwal' => $totalBobot,
            'totalBobotNormalisasi' => $totalBobot > 0 ? 1.0 : 0.0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'kode_kriteria' => [
                'required',
                'string',
                'max:30',
                Rule::unique('kriteria', 'kode_kriteria')->where('user_id', $userId),
            ],
            'nama_kriteria' => ['required', 'string', 'max:150'],
            'bobot' => ['required', 'numeric', 'min:0'],
            'atribut' => ['required', Rule::in(['benefit', 'cost'])],
        ]);

        Kriteria::create([
            ...$validated,
            'user_id' => $userId,
        ]);

        return back()->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, Kriteria $kriteria): RedirectResponse
    {
        Gate::authorize('update', $kriteria);

        $userId = $request->user()->id;

        $validated = $request->validate([
            'kode_kriteria' => [
                'required',
                'string',
                'max:30',
                Rule::unique('kriteria', 'kode_kriteria')
                    ->where('user_id', $userId)
                    ->ignore($kriteria->id),
            ],
            'nama_kriteria' => ['required', 'string', 'max:150'],
            'bobot' => ['required', 'numeric', 'min:0'],
            'atribut' => ['required', Rule::in(['benefit', 'cost'])],
        ]);

        $kriteria->update($validated);

        return back()->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria): RedirectResponse
    {
        Gate::authorize('delete', $kriteria);

        $kriteria->delete();

        return back()->with('success', 'Kriteria berhasil dihapus.');
    }
}
