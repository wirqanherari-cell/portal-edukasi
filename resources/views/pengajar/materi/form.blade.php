@extends('layouts.app')

@section('title', $materi->exists ? 'Edit Materi' : 'Tambah Materi')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $materi->exists ? 'Edit Materi' : 'Tambah Materi Baru' }}</h1>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <form method="POST" action="{{ $materi->exists ? route('pengajar.materi.update', $materi) : route('pengajar.materi.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm sm:p-8">
        @csrf
        @if ($materi->exists) @method('PUT') @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">{{ $errors->first() }}</div>
        @endif

        <div>
            <label for="judul" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Judul Materi</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
        </div>

        <div>
            <label for="deskripsi" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="2" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="kategori" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Kategori</label>
                <select id="kategori" name="kategori" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    @foreach (array_keys(App\Models\Kuis::KATEGORI) as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $materi->kategori) === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="durasi_baca" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Durasi Baca</label>
                <input id="durasi_baca" type="number" name="durasi_baca" min="1" max="120" value="{{ old('durasi_baca', $materi->durasi_baca ?? 5) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
            </div>
            <div>
                <label for="icon" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Ikon (emoji)</label>
                <input id="icon" type="text" name="icon" value="{{ old('icon', $materi->icon ?? '📚') }}" maxlength="20" class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
            </div>
        </div>

        <div>
            <label for="isi" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Isi Materi (HTML)</label>
            <textarea id="isi" name="isi" rows="12" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 font-mono text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">{{ old('isi', $materi->isi) }}</textarea>
        </div>

        <div>
            <label for="file_materi" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">File Pendukung (opsional)</label>
            <input id="file_materi" type="file" name="file_materi" accept=".pdf,.doc,.docx,.ppt,.pptx" class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
        </div>

        <div class="flex gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
            <button type="submit" class="rounded-xl bg-slate-900 dark:bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-600 dark:hover:bg-indigo-500">Simpan Materi</button>
            <a href="{{ route('pengajar.materi.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-5 py-3 text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Batal</a>
        </div>
    </form>
</div>
@endsection
