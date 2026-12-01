@extends('layouts.app')

@section('title', $kuis->exists ? 'Edit Kuis' : 'Buat Kuis')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $kuis->exists ? 'Edit Kuis' : 'Buat Kuis Baru' }}</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Isi informasi dasar kuis, lalu tambahkan soal setelahnya.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <form method="POST" action="{{ $kuis->exists ? route('pengajar.kuis.update', $kuis) : route('pengajar.kuis.store') }}" class="space-y-5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm sm:p-8">
        @csrf
        @if ($kuis->exists) @method('PUT') @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label for="judul_kuis" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Judul Kuis</label>
            <input id="judul_kuis" type="text" name="judul_kuis" value="{{ old('judul_kuis', $kuis->judul_kuis) }}" required
                   class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
        </div>

        <div>
            <label for="deskripsi" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">{{ old('deskripsi', $kuis->deskripsi) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="kategori" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Kategori</label>
                <select id="kategori" name="kategori" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    @foreach (array_keys(App\Models\Kuis::KATEGORI) as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $kuis->kategori) === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tingkat" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Tingkat</label>
                <select id="tingkat" name="tingkat" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    @foreach (App\Models\Kuis::TINGKAT as $tingkat)
                        <option value="{{ $tingkat }}" @selected(old('tingkat', $kuis->tingkat ?? 'Dasar') === $tingkat)>{{ $tingkat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="durasi_menit" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Durasi (menit)</label>
                <input id="durasi_menit" type="number" name="durasi_menit" min="1" max="180" value="{{ old('durasi_menit', $kuis->durasi_menit ?? 15) }}" required
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
            </div>
            <div>
                <label for="icon" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Ikon (emoji)</label>
                <input id="icon" type="text" name="icon" value="{{ old('icon', $kuis->icon ?? '📝') }}" maxlength="20"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
            </div>
        </div>

        <div class="flex gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
            <button type="submit" class="rounded-xl bg-slate-900 dark:bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-600 dark:hover:bg-indigo-500">Simpan Kuis</button>
            <a href="{{ route('pengajar.kuis.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-5 py-3 text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Batal</a>
        </div>
    </form>
</div>
@endsection
