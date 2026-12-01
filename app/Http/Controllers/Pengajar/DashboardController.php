<?php

namespace App\Http\Controllers\Pengajar;

use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use App\Models\JawabanSiswa;
use App\Models\Kuis;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $pengajar = Auth::guard('pengajar')->user();

        $esaiMenunggu = JawabanSiswa::whereHas('soal', fn ($q) => $q
            ->where('jenis_soal', 'Esai')
            ->whereHas('kuis', fn ($k) => $k->where('id_pengajar', $pengajar->id_pengajar)))
            ->whereNull('skor_didapat')
            ->count();

        return view('pengajar.dashboard', [
            'stats' => [
                'materi' => Materi::where('id_pengajar', $pengajar->id_pengajar)->count(),
                'kuis' => Kuis::where('id_pengajar', $pengajar->id_pengajar)->count(),
                'esai' => $esaiMenunggu,
                'peserta' => HasilKuis::whereHas('kuis', fn ($q) => $q
                    ->where('id_pengajar', $pengajar->id_pengajar))->count(),
            ],
            'kuisTerbaru' => Kuis::where('id_pengajar', $pengajar->id_pengajar)
                ->withCount('soal')->latest()->limit(5)->get(),
        ]);
    }

    public function hasil()
    {
        $pengajar = Auth::guard('pengajar')->user();

        return view('pengajar.hasil.index', [
            'hasil' => HasilKuis::with(['siswa', 'kuis'])
                ->whereHas('kuis', fn ($q) => $q->where('id_pengajar', $pengajar->id_pengajar))
                ->latest()
                ->paginate(20),
        ]);
    }
}
