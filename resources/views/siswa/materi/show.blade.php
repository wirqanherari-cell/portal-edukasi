@extends('layouts.app')

@section('title', $materi->judul.' — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('siswa.materi.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">← Kembali ke materi</a>

    <article class="mt-6 rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-7 shadow-sm sm:p-10">
        <div class="flex items-center gap-4">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-3xl">{{ $materi->icon }}</span>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">{{ $materi->kategori }}</p>
                <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $materi->judul }}</h1>
            </div>
        </div>
        <p class="mt-5 text-sm text-slate-500 dark:text-slate-400">Oleh {{ $materi->pengajar->nama ?? 'Portal Edukasi' }} · ± {{ $materi->durasi_baca }} menit baca</p>

        <div class="materi-content mt-8 text-sm leading-8 text-slate-700 dark:text-slate-300">{!! $materi->isi !!}</div>
    </article>
</div>
@endsection
