@extends('layouts.app')

@section('title', 'Koreksi Esai — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Koreksi Esai</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Nilai jawaban esai siswa dan berikan catatan pembahasan.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <h2 class="mb-4 text-lg font-black text-slate-900 dark:text-slate-100">Menunggu Koreksi ({{ $menunggu->total() }})</h2>
    <div class="space-y-4">
        @forelse ($menunggu as $jawaban)
            <div class="rounded-2xl border border-amber-200 dark:border-amber-500/40 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-black text-slate-900 dark:text-slate-100">{{ $jawaban->siswa->nama ?? $jawaban->hasil->nama_peserta ?? 'Peserta' }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $jawaban->soal->kuis->judul_kuis ?? '—' }} · Bobot {{ $jawaban->soal->bobot_nilai ?? 0 }}</p>
                    </div>
                    <span class="rounded-full bg-amber-50 dark:bg-amber-500/10 px-3 py-1 text-xs font-bold text-amber-700 dark:text-amber-300">Belum dinilai</span>
                </div>
                <p class="mt-4 rounded-xl bg-slate-50 dark:bg-slate-950 p-4 text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $jawaban->jawaban_open ?: 'Tidak ada jawaban teks.' }}</p>

                <form method="POST" action="{{ route('pengajar.koreksi.update', $jawaban) }}" class="mt-4 grid gap-3 sm:grid-cols-[140px_1fr_auto] sm:items-end">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-slate-400">Skor</label>
                        <input type="number" name="skor_didapat" min="0" step="0.5" value="{{ $jawaban->soal->bobot_nilai }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-3 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-600 dark:text-slate-400">Catatan</label>
                        <input type="text" name="catatan_pengajar" maxlength="1000" class="w-full rounded-xl border border-slate-300 dark:border-slate-600 px-3 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30" placeholder="Bahasan singkat untuk siswa">
                    </div>
                    <button type="submit" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Simpan</button>
                </form>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-12 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada esai yang menunggu koreksi.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $menunggu->links() }}</div>

    @if ($selesai->isNotEmpty())
        <h2 class="mb-4 mt-12 text-lg font-black text-slate-900 dark:text-slate-100">Koreksi Terakhir</h2>
        <div class="space-y-3">
            @foreach ($selesai as $jawaban)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <div>
                        <p class="font-bold text-slate-900 dark:text-slate-100">{{ $jawaban->siswa->nama ?? $jawaban->hasil->nama_peserta ?? 'Peserta' }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $jawaban->soal->kuis->judul_kuis ?? '—' }}</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 dark:bg-emerald-500/10 px-3 py-1 text-xs font-bold text-emerald-700 dark:text-emerald-300">Skor {{ $jawaban->skor_didapat }}</span>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
