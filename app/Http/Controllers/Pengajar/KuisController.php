<?php

namespace App\Http\Controllers\Pengajar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajar\KuisRequest;
use App\Models\Kuis;
use Illuminate\Support\Facades\Auth;

class KuisController extends Controller
{
    public function index()
    {
        return view('pengajar.kuis.index', [
            'kuis' => Kuis::where('id_pengajar', Auth::guard('pengajar')->id())
                ->withCount(['soal', 'hasilKuis'])
                ->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('pengajar.kuis.form', ['kuis' => new Kuis]);
    }

    public function store(KuisRequest $request)
    {
        Kuis::create($request->validated() + [
            'id_pengajar' => Auth::guard('pengajar')->id(),
        ]);

        return redirect()->route('pengajar.kuis.index')
            ->with('success', 'Kuis berhasil dibuat. Tambahkan soal sekarang.');
    }

    public function show(Kuis $kuis)
    {
        $this->authorizeOwner($kuis);

        return view('pengajar.kuis.show', [
            'kuis' => $kuis->load('soal.opsiJawaban'),
        ]);
    }

    public function edit(Kuis $kuis)
    {
        $this->authorizeOwner($kuis);

        return view('pengajar.kuis.form', compact('kuis'));
    }

    public function update(KuisRequest $request, Kuis $kuis)
    {
        $this->authorizeOwner($kuis);
        $kuis->update($request->validated());

        return redirect()->route('pengajar.kuis.index')
            ->with('success', 'Kuis diperbarui.');
    }

    public function destroy(Kuis $kuis)
    {
        $this->authorizeOwner($kuis);
        $kuis->delete();

        return back()->with('success', 'Kuis dihapus beserta soal & hasil terkait.');
    }

    private function authorizeOwner(Kuis $kuis): void
    {
        abort_unless($kuis->id_pengajar === Auth::guard('pengajar')->id(), 403);
    }
}
