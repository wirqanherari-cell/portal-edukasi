<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Soal;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'totalKuis' => Kuis::count(),
            'totalSoal' => Soal::count(),
            'totalMateri' => Materi::count(),
            'totalPeserta' => HasilKuis::distinct()->count('nama_peserta'),
            'kategori' => Kuis::KATEGORI,
            'kuisPopuler' => Kuis::withCount('soal')
                ->withCount('hasilKuis')
                ->latest()
                ->limit(6)
                ->get(),
            'materiTerbaru' => Materi::latest()->limit(3)->get(),
            'peringkat' => HasilKuis::with('kuis')
                ->where('status', HasilKuis::STATUS_SELESAI)
                ->orderByDesc('total_nilai')
                ->orderBy('selesai_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
