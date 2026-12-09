<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AlternatifController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;
        $search = $request->string('search')->trim()->toString();

        $alternatifs = Alternatif::query()
            ->where('user_id', $userId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_alternatif', 'like', "%{$search}%")
                        ->orWhere('nama_alternatif', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_alternatif')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Alternatif/Index', [
            'alternatifs' => $alternatifs,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'kode_alternatif' => [
                'required',
                'string',
                'max:30',
                Rule::unique('alternatif', 'kode_alternatif')->where('user_id', $userId),
            ],
            'nama_alternatif' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        Alternatif::create([
            ...$validated,
            'user_id' => $userId,
        ]);

        return back()->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function update(Request $request, Alternatif $alternatif): RedirectResponse
    {
        Gate::authorize('update', $alternatif);

        $userId = $request->user()->id;

        $validated = $request->validate([
            'kode_alternatif' => [
                'required',
                'string',
                'max:30',
                Rule::unique('alternatif', 'kode_alternatif')
                    ->where('user_id', $userId)
                    ->ignore($alternatif->id),
            ],
            'nama_alternatif' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $alternatif->update($validated);

        return back()->with('success', 'Alternatif berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif): RedirectResponse
    {
        Gate::authorize('delete', $alternatif);

        $alternatif->delete();

        return back()->with('success', 'Alternatif berhasil dihapus.');
    }
}
