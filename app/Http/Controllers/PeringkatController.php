<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeringkatController extends Controller
{
    public function index(Request $request): View
    {
        $idKuis = $request->integer('kuis') ?: null;

        $peringkat = HasilKuis::with('kuis')
            ->where('status', HasilKuis::STATUS_SELESAI)
            ->when($idKuis, fn ($query) => $query->where('id_kuis', $idKuis))
            ->orderByDesc('total_nilai')
            ->orderBy('selesai_at')
            ->limit(50)
            ->get();

        return view('peringkat.index', [
            'peringkat' => $peringkat,
            'daftarKuis' => Kuis::orderBy('judul_kuis')->get(['id_kuis', 'judul_kuis']),
            'idKuis' => $idKuis,
        ]);
    }
}
