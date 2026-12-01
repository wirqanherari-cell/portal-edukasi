<?php

namespace App\Http\Controllers\Pengajar;

use App\Http\Controllers\Controller;
use App\Models\JawabanSiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KoreksiController extends Controller
{
    public function index(): View
    {
        $idPengajar = Auth::guard('pengajar')->id();

        $menunggu = JawabanSiswa::whereNull('skor_didapat')
            ->whereHas('soal', fn ($q) => $q->where('jenis_soal', 'Esai')
                ->whereHas('kuis', fn ($k) => $k->where('id_pengajar', $idPengajar)))
            ->with(['soal.kuis', 'hasil', 'siswa'])
            ->latest()
            ->paginate(15);

        $selesai = JawabanSiswa::whereNotNull('skor_didapat')
            ->whereHas('soal', fn ($q) => $q->where('jenis_soal', 'Esai')
                ->whereHas('kuis', fn ($k) => $k->where('id_pengajar', $idPengajar)))
            ->with(['soal.kuis', 'hasil', 'siswa'])
            ->latest()
            ->limit(10)
            ->get();

        return view('pengajar.koreksi.index', compact('menunggu', 'selesai'));
    }

    public function update(Request $request, JawabanSiswa $jawaban): RedirectResponse
    {
        $this->authorizeOwner($jawaban);

        $data = $request->validate([
            'skor_didapat' => ['required', 'numeric', 'min:0'],
            'catatan_pengajar' => ['nullable', 'string', 'max:1000'],
        ]);

        $jawaban->update($data);

        return back()->with('success', 'Koreksi berhasil disimpan.');
    }

    private function authorizeOwner(JawabanSiswa $jawaban): void
    {
        abort_unless(
            $jawaban->soal->kuis->id_pengajar === Auth::guard('pengajar')->id(),
            403,
            'Anda bukan pengajar kuis ini.'
        );
    }
}
