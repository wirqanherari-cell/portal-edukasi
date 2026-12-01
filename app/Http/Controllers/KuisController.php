<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KuisController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'kategori' => ['sometimes', 'nullable', Rule::in(array_keys(Kuis::KATEGORI))],
            'tingkat' => ['sometimes', 'nullable', Rule::in(Kuis::TINGKAT)],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);

        $kuis = Kuis::query()
            ->withCount('soal')
            ->withCount('hasilKuis')
            ->when($filters['kategori'] ?? null, fn ($query, string $kategori) => $query->where('kategori', $kategori))
            ->when($filters['tingkat'] ?? null, fn ($query, string $tingkat) => $query->where('tingkat', $tingkat))
            ->when($filters['q'] ?? null, fn ($query, string $q) => $query->where(function ($query) use ($q) {
                $query->where('judul_kuis', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('kuis.index', [
            'kuis' => $kuis,
            'kategori' => Kuis::KATEGORI,
            'tingkat' => Kuis::TINGKAT,
            'filters' => $filters,
        ]);
    }

    public function show(Kuis $kuis): View
    {
        return view('kuis.show', [
            'kuis' => $kuis->load('pengajar'),
            'terkait' => Kuis::where('kategori', $kuis->kategori)
                ->whereKeyNot($kuis->id_kuis)
                ->withCount('soal')
                ->limit(3)
                ->get(),
            'peringkat' => HasilKuis::where('id_kuis', $kuis->id_kuis)
                ->where('status', HasilKuis::STATUS_SELESAI)
                ->orderByDesc('total_nilai')
                ->limit(3)
                ->get(),
        ]);
    }

    public function play(Kuis $kuis): RedirectResponse|View
    {
        if ($kuis->soal()->doesntExist()) {
            return redirect()->route('kuis.show', $kuis)->with('error', 'Kuis ini belum memiliki soal.');
        }

        $siswa = Auth::guard('siswa')->user();
        $sessionKey = "kuis.mulai.{$siswa->id_siswa}.{$kuis->id_kuis}";
        $mulai = session()->get($sessionKey);

        if (! $mulai) {
            $mulai = now()->timestamp;
            session()->put($sessionKey, $mulai);
        }

        return view('kuis.play', [
            'kuis' => $kuis->load('soal.opsiJawaban'),
            'deadline' => now()->createFromTimestamp($mulai)->addMinutes($kuis->durasi_menit)->timestamp,
            'namaPeserta' => Auth::guard('siswa')->user()->nama,
        ]);
    }

    public function submit(Kuis $kuis, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'answers' => ['sometimes', 'array'],
            'answers.*' => ['sometimes', 'nullable', 'integer', 'exists:opsi_jawaban,id_opsi'],
        ]);

        $siswa = Auth::guard('siswa')->user();

        $soalList = $kuis->soal()->with('opsiJawaban')->get();
        $soalIds = $soalList->pluck('id_soal');

        $jawabanValid = collect($validated['answers'] ?? [])
            ->filter(fn ($idOpsi, $idSoal) => $soalIds->contains((int) $idSoal));

        $totalSkor = 0;
        $totalBobot = 0;
        $benar = 0;
        $salah = 0;
        $jawabanData = [];

        foreach ($soalList as $soal) {
            $totalBobot += (float) $soal->bobot_nilai;

            $idOpsi = $jawabanValid->get($soal->id_soal);
            $opsi = $soal->opsiJawaban->firstWhere('id_opsi', $idOpsi);
            $isBenar = (bool) $opsi?->is_benar;
            $skor = $isBenar ? (float) $soal->bobot_nilai : 0;

            $totalSkor += $skor;
            $isBenar ? $benar++ : $salah++;

            $jawabanData[] = [
                'id_siswa' => $siswa->id_siswa,
                'id_soal' => $soal->id_soal,
                'id_opsi' => $opsi?->id_opsi,
                'is_benar' => $isBenar,
                'skor_didapat' => $skor,
            ];
        }

        $nilai = $totalBobot > 0 ? round($totalSkor / $totalBobot * 100, 2) : 0;

        $hasil = HasilKuis::create([
            'id_siswa' => $siswa->id_siswa,
            'id_kuis' => $kuis->id_kuis,
            'nama_peserta' => $siswa->nama,
            'total_nilai' => $nilai,
            'benar_count' => $benar,
            'salah_count' => $salah,
            'status' => HasilKuis::STATUS_SELESAI,
            'selesai_at' => now(),
        ]);

        foreach ($jawabanData as $data) {
            $hasil->jawaban()->create($data);
        }

        session()->forget("kuis.mulai.{$siswa->id_siswa}.{$kuis->id_kuis}");

        return response()->json([
            'redirect' => route('kuis.hasil', [$kuis, $hasil]),
        ]);
    }

    public function hasil(Kuis $kuis, HasilKuis $hasil): View
    {
        abort_unless((int) $hasil->id_siswa === Auth::guard('siswa')->id(), 404);
        abort_unless($hasil->id_kuis === $kuis->id_kuis, 404);

        return view('kuis.hasil', [
            'kuis' => $kuis,
            'hasil' => $hasil->load('jawaban.soal.opsiJawaban'),
            'totalBobot' => $kuis->totalBobot(),
        ]);
    }
}
