@extends('layouts.app')

@section('title', 'Materi Belajar — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Materi Belajar</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Baca materi ringkas sebelum mengerjakan kuis.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'siswa'])</div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($materi as $m)
            <a href="{{ route('siswa.materi.show', $m) }}" class="group rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-2xl">{{ $m->icon }}</span>
                    <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">{{ $m->durasi_baca }} menit</span>
                </div>
                <h2 class="mt-4 font-black text-slate-900 dark:text-slate-100 group-hover:text-indigo-700 dark:group-hover:text-indigo-300">{{ $m->judul }}</h2>
                <p class="mt-2 line-clamp-3 text-sm leading-7 text-slate-600 dark:text-slate-400">{{ $m->deskripsi }}</p>
                <p class="mt-4 text-xs font-bold text-indigo-600 dark:text-indigo-400">Baca materi →</p>
            </a>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-16 text-center text-slate-500 dark:text-slate-400">Belum ada materi.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $materi->links() }}</div>
</div>
@endsection
