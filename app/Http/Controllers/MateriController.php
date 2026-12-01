<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'kategori' => ['sometimes', 'nullable', Rule::in(array_keys(Kuis::KATEGORI))],
        ]);

        return view('materi.index', [
            'materi' => Materi::query()
                ->when($filters['kategori'] ?? null, fn ($query, string $kategori) => $query->where('kategori', $kategori))
                ->latest()
                ->paginate(9)
                ->withQueryString(),
            'kategori' => Kuis::KATEGORI,
            'filters' => $filters,
        ]);
    }

    public function show(Materi $materi): View
    {
        return view('materi.show', [
            'materi' => $materi->load('pengajar'),
            'kuisTerkait' => Kuis::where('kategori', $materi->kategori)
                ->withCount('soal')
                ->limit(3)
                ->get(),
            'materiLain' => Materi::where('kategori', $materi->kategori)
                ->whereKeyNot($materi->id_materi)
                ->limit(3)
                ->get(),
        ]);
    }
}
