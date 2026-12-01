@extends('Layouts.app')

@section('title', 'Materi Belajar — Portal Edukasi')

@section('content')
    <section class="border-b border-slate-200 dark:border-slate-700 bg-gradient-to-b from-violet-50/70 to-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
                <span>/</span>
                <span class="text-slate-700 dark:text-slate-300">Materi</span>
            </nav>
            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Materi <span class="text-indigo-600 dark:text-indigo-400">Belajar</span></h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600 dark:text-slate-400 sm:text-base">Rangkuman yang singkat dan mudah dipahami. Baca dulu, lalu uji pemahamanmu lewat kuis yang tersedia.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('materi.index') }}" class="rounded-full px-3.5 py-2 text-xs font-bold ring-1 transition {{ ! ($filters['kategori'] ?? null) ? 'bg-indigo-600 dark:bg-indigo-500 text-white ring-indigo-600' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 ring-slate-200 hover:ring-indigo-300' }}">Semua</a>
            @foreach ($kategori as $nama => $info)
                <a href="{{ route('materi.index', ['kategori' => $nama]) }}" class="rounded-full px-3.5 py-2 text-xs font-bold ring-1 transition {{ ($filters['kategori'] ?? '') === $nama ? 'bg-indigo-600 dark:bg-indigo-500 text-white ring-indigo-600' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 ring-slate-200 hover:ring-indigo-300' }}">
                    {{ $info['icon'] }} {{ $nama }}
                </a>
            @endforeach
        </div>

        <p class="mt-6 text-sm text-slate-600 dark:text-slate-400">Ada <strong class="text-slate-900 dark:text-slate-100">{{ $materi->total() }}</strong> materi yang bisa kamu baca.</p>

        @if ($materi->isNotEmpty())
            <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($materi as $item)
                    <a href="{{ route('materi.show', $item) }}" class="group flex h-full flex-col rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-xl hover:shadow-indigo-500/10">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-2xl">{{ $item->icon }}</span>
                            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-[11px] font-bold text-slate-600 dark:text-slate-400">{{ $item->kategori }}</span>
                        </div>
                        <h2 class="mt-5 text-lg font-bold leading-snug text-slate-900 dark:text-slate-100 transition group-hover:text-indigo-700 dark:group-hover:text-indigo-300">{{ $item->judul }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm leading-7 text-slate-600 dark:text-slate-400">{{ $item->deskripsi }}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                            <span>⏱ {{ $item->durasi_baca }} menit baca</span>
                            <span class="font-bold text-indigo-600 dark:text-indigo-400 transition group-hover:translate-x-0.5">Baca →</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">{{ $materi->links() }}</div>
        @else
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-6 py-16 text-center">
                <p class="text-4xl">📚</p>
                <h2 class="mt-4 text-lg font-bold text-slate-900 dark:text-slate-100">Belum ada materi di kategori ini</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Coba kategori lain atau lihat semua materi.</p>
                <a href="{{ route('materi.index') }}" class="mt-6 inline-flex rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Semua materi</a>
            </div>
        @endif
    </section>
@endsection
