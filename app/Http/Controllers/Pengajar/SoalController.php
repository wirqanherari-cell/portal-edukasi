<?php

namespace App\Http\Controllers\Pengajar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajar\OpsiRequest;
use App\Http\Requests\Pengajar\SoalRequest;
use App\Models\Kuis;
use App\Models\OpsiJawaban;
use App\Models\Soal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SoalController extends Controller
{
    public function create(Kuis $kuis)
    {
        $this->authorizeOwner($kuis);

        return view('pengajar.soal.form', ['kuis' => $kuis, 'soal' => new Soal]);
    }

    public function store(SoalRequest $request, Kuis $kuis)
    {
        $this->authorizeOwner($kuis);

        DB::transaction(function () use ($request, $kuis) {
            $soal = $kuis->soal()->create($request->validated());

            // Jika PG: simpan minimal 2 opsi dengan tepat 1 benar
            if ($soal->jenis_soal === 'PG' && $request->filled('opsi')) {
                foreach ($request->input('opsi') as $i => $opsi) {
                    $soal->opsiJawaban()->create([
                        'teks_opsi' => $opsi['teks'],
                        'is_benar' => (int) $request->input('benar') === $i,
                    ]);
                }
            }
        });

        return redirect()->route('pengajar.kuis.show', $kuis)
            ->with('success', 'Soal ditambahkan.');
    }

    public function edit(Soal $soal)
    {
        $this->authorizeOwner($soal->kuis);

        return view('pengajar.soal.form', [
            'kuis' => $soal->kuis,
            'soal' => $soal->load('opsiJawaban'),
        ]);
    }

    public function update(SoalRequest $request, Soal $soal)
    {
        $this->authorizeOwner($soal->kuis);

        DB::transaction(function () use ($request, $soal) {
            $soal->update($request->validated());

            if ($soal->jenis_soal === 'PG' && $request->filled('opsi')) {
                $soal->opsiJawaban()->delete();
                foreach ($request->input('opsi') as $i => $opsi) {
                    $soal->opsiJawaban()->create([
                        'teks_opsi' => $opsi['teks'],
                        'is_benar' => (int) $request->input('benar') === $i,
                    ]);
                }
            }
        });

        return redirect()->route('pengajar.kuis.show', $soal->id_kuis)
            ->with('success', 'Soal diperbarui.');
    }

    public function destroy(Soal $soal)
    {
        $this->authorizeOwner($soal->kuis);
        $idKuis = $soal->id_kuis;
        $soal->delete();

        return redirect()->route('pengajar.kuis.show', $idKuis)
            ->with('success', 'Soal dihapus.');
    }

    public function storeOpsi(OpsiRequest $request, Soal $soal)
    {
        $this->authorizeOwner($soal->kuis);
        $soal->opsiJawaban()->create($request->validated());

        return back()->with('success', 'Opsi ditambahkan.');
    }

    public function destroyOpsi(OpsiJawaban $opsi)
    {
        $this->authorizeOwner($opsi->soal->kuis);
        $opsi->delete();

        return back()->with('success', 'Opsi dihapus.');
    }

    private function authorizeOwner(Kuis $kuis): void
    {
        abort_unless($kuis->id_pengajar === Auth::guard('pengajar')->id(), 403);
    }
}
