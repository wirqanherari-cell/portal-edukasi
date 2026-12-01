@extends('Layouts.app')

@section('title', $materi->judul . ' — Portal Edukasi')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
            <span>/</span>
            <a href="{{ route('materi.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Materi</a>
            <span>/</span>
            <span class="text-slate-700 dark:text-slate-300">{{ $materi->judul }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_300px]">
            <article class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                <div class="relative bg-gradient-to-br from-slate-900 via-indigo-900 to-violet-900 px-7 py-10 sm:px-10">
                    <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border-[30px] border-white/5"></div>
                    <div class="relative">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-white/10 dark:bg-slate-900/10 text-2xl ring-1 ring-white/20">{{ $materi->icon }}</span>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <span class="rounded-full bg-white/10 dark:bg-slate-900/10 px-3 py-1 text-xs font-bold text-indigo-100">{{ $materi->kategori }}</span>
                            <span class="text-xs font-semibold text-indigo-200">⏱ {{ $materi->durasi_baca }} menit baca</span>
                        </div>
                        <h1 class="mt-4 text-3xl font-bold leading-tight text-white sm:text-4xl">{{ $materi->judul }}</h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-indigo-100/90">{{ $materi->deskripsi }}</p>
                    </div>
                </div>

                <div class="materi-content px-7 py-8 text-sm sm:px-10 sm:text-base">
                    {!! $materi->isi !!}
                </div>

                <div class="border-t border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/70 px-7 py-5 sm:px-10">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Materi ini disusun oleh <strong class="text-slate-700 dark:text-slate-300">{{ $materi->pengajar?->nama ?? 'Tim Portal Edukasi' }}</strong>.</p>
                </div>
            </article>

            <aside class="space-y-5">
                @if ($kuisTerkait->isNotEmpty())
                    <div class="rounded-2xl border border-indigo-200 dark:border-indigo-500/40 bg-gradient-to-br from-indigo-50 to-violet-50 p-6">
                        <span class="text-2xl">🧠</span>
                        <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-slate-100">Uji pemahamanmu</h2>
                        <p class="mt-2 text-xs leading-6 text-slate-600 dark:text-slate-400">Setelah membaca materi ini, coba kerjakan kuis berikut.</p>
                        <div class="mt-4 space-y-3">
                            @foreach ($kuisTerkait as $kuis)
                                <a href="{{ route('kuis.show', $kuis) }}" class="block rounded-xl border border-white bg-white/80 dark:bg-slate-900/80 p-3 transition hover:border-indigo-300 dark:hover:border-indigo-500/60 hover:bg-white dark:hover:bg-slate-800">
                                    <p class="text-sm font-bold leading-snug text-slate-900 dark:text-slate-100">{{ $kuis->judul_kuis }}</p>
                                    <p class="mt-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400">{{ $kuis->soal_count }} soal · {{ $kuis->durasi_menit }} menit</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($materiLain->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Materi lainnya</h2>
                        <div class="mt-4 space-y-3">
                            @foreach ($materiLain as $lain)
                                <a href="{{ route('materi.show', $lain) }}" class="group flex items-start gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-50 dark:bg-slate-950 text-lg">{{ $lain->icon }}</span>
                                    <span>
                                        <span class="block text-sm font-semibold leading-snug text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">{{ $lain->judul }}</span>
                                        <span class="mt-0.5 block text-[11px] text-slate-500 dark:text-slate-400">{{ $lain->durasi_baca }} menit baca</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <a href="{{ route('materi.index') }}" class="block rounded-xl border border-slate-200 dark:border-slate-700 py-3 text-center text-sm font-bold text-slate-600 dark:text-slate-400 transition hover:border-indigo-300 dark:hover:border-indigo-500/60 hover:text-indigo-700 dark:hover:text-indigo-300">← Semua materi</a>
            </aside>
        </div>
    </section>
@endsection
