<?php

namespace App\Http\Controllers\Pengajar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajar\MateriRequest;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $pengajar = Auth::guard('pengajar')->user();

        return view('pengajar.materi.index', [
            'materi' => Materi::where('id_pengajar', $pengajar->id_pengajar)
                ->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('pengajar.materi.form', ['materi' => new Materi]);
    }

    public function store(MateriRequest $request)
    {
        $data = $request->validated();
        $data['id_pengajar'] = Auth::guard('pengajar')->id();

        if ($request->hasFile('file_materi')) {
            $data['file_materi'] = $request->file('file_materi')
                ->store('materi', 'public');
        }

        Materi::create($data);

        return redirect()->route('pengajar.materi.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Materi $materi)
    {
        $this->authorizeOwner($materi);

        return view('pengajar.materi.form', compact('materi'));
    }

    public function update(MateriRequest $request, Materi $materi)
    {
        $this->authorizeOwner($materi);
        $data = $request->validated();

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi) {
                Storage::disk('public')->delete($materi->file_materi);
            }
            $data['file_materi'] = $request->file('file_materi')
                ->store('materi', 'public');
        }

        $materi->update($data);

        return redirect()->route('pengajar.materi.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $this->authorizeOwner($materi);

        if ($materi->file_materi) {
            Storage::disk('public')->delete($materi->file_materi);
        }
        $materi->delete();

        return back()->with('success', 'Materi dihapus.');
    }

    private function authorizeOwner(Materi $materi): void
    {
        abort_unless(
            $materi->id_pengajar === Auth::guard('pengajar')->id(),
            403,
            'Anda bukan pemilik materi ini.'
        );
    }
}
