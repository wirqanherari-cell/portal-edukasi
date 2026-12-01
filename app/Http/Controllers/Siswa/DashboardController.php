<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $siswa = Auth::guard('siswa')->user();

        $hasil = HasilKuis::with('kuis')
            ->where('id_siswa', $siswa->id_siswa)
            ->latest()
            ->limit(5)
            ->get();

        return view('siswa.dashboard', [
            'jumlahMateri' => Materi::count(),
            'jumlahKuis' => Kuis::count(),
            'selesai' => HasilKuis::where('id_siswa', $siswa->id_siswa)
                ->where('status', HasilKuis::STATUS_SELESAI)->count(),
            'hasil' => $hasil,
        ]);
    }

    public function materi()
    {
        return view('siswa.materi.index', [
            'materi' => Materi::with('pengajar')->latest()->paginate(12),
        ]);
    }

    public function showMateri(Materi $materi)
    {
        return view('siswa.materi.show', compact('materi'));
    }

    public function kuis()
    {
        $siswa = Auth::guard('siswa')->user();

        $diambil = HasilKuis::where('id_siswa', $siswa->id_siswa)
            ->pluck('status', 'id_kuis');

        return view('siswa.kuis.index', [
            'kuis' => Kuis::with('pengajar')
                ->withCount('soal')
                ->latest()
                ->paginate(12),
            'statusSiswa' => $diambil,
        ]);
    }

    public function mulaiKuis(Kuis $kuis): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('kuis.play', $kuis);
    }

    public function hasilKuis(Kuis $kuis): \Illuminate\Http\RedirectResponse
    {
        $hasil = HasilKuis::where('id_kuis', $kuis->id_kuis)
            ->where('id_siswa', Auth::guard('siswa')->id())
            ->latest()
            ->firstOrFail();

        return redirect()->route('kuis.hasil', [$kuis, $hasil]);
    }

    public function riwayat()
    {
        $siswa = Auth::guard('siswa')->user();

        return view('siswa.riwayat.index', [
            'hasil' => HasilKuis::with('kuis.pengajar')
                ->where('id_siswa', $siswa->id_siswa)
                ->latest()
                ->paginate(15),
        ]);
    }
}
