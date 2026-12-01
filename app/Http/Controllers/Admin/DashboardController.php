<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Pengajar;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'pengajar' => Pengajar::count(),
                'siswa' => Siswa::count(),
                'kuis' => Kuis::count(),
                'selesai' => HasilKuis::where('status', HasilKuis::STATUS_SELESAI)->count(),
            ],
            'kuisTerbaru' => Kuis::with('pengajar')->latest()->limit(5)->get(),
        ]);
    }

    public function semuaKuis()
    {
        return view('admin.kuis.index', [
            'kuis' => Kuis::with('pengajar')
                ->withCount('soal')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function semuaHasil()
    {
        return view('admin.hasil.index', [
            'hasil' => HasilKuis::with(['siswa', 'kuis.pengajar'])
                ->latest()
                ->paginate(20),
        ]);
    }
}
