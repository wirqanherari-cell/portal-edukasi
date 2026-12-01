@extends('Layouts.app')

@section('title', 'Portal Edukasi — Belajar Jadi Lebih Seru')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-violet-50/60 dark:from-slate-950 dark:via-slate-950 dark:to-indigo-950/50">
        <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-indigo-200/40 dark:bg-indigo-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-20 top-20 h-96 w-96 rounded-full bg-fuchsia-200/40 dark:bg-fuchsia-500/20 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-28">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-200 dark:border-indigo-500/40 bg-white/80 dark:bg-slate-900/80 px-3.5 py-1.5 text-xs font-bold text-indigo-700 dark:text-indigo-300 shadow-sm">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    Belajar interaktif untuk semua usia
                </span>

                <h1 class="mt-6 text-4xl font-bold leading-[1.15] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl">
                    Belajar jadi<br>
                    <span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 dark:from-indigo-300 dark:via-violet-300 dark:to-fuchsia-300 bg-clip-text text-transparent">lebih seru</span>
                    dengan kuis.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 dark:text-slate-400 sm:text-lg">
                    Baca materinya, uji pemahamanmu lewat kuis interaktif, dan lihat seberapa jauh kamu melangkah. Tanpa bosan, tanpa tekanan — cukup satu soal demi satu soal.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('kuis.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 dark:bg-indigo-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/25 transition hover:-translate-y-0.5 hover:bg-indigo-700 dark:hover:bg-indigo-400">
                        Jelajahi Kuis
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('materi.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-6 py-3.5 text-sm font-bold text-slate-700 dark:text-slate-300 transition hover:border-indigo-300 dark:hover:border-indigo-500/60 hover:text-indigo-700 dark:hover:text-indigo-300">
                        Baca Materi
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <span class="inline-flex items-center gap-2"><span class="text-emerald-500">✓</span> Gratis selamanya</span>
                    <span class="inline-flex items-center gap-2"><span class="text-emerald-500">✓</span> Pembahasan setiap soal</span>
                    <span class="inline-flex items-center gap-2"><span class="text-emerald-500">✓</span> Bisa diulang kapan saja</span>
                </div>
            </div>

            {{-- Hero preview card --}}
            <div class="relative mx-auto w-full max-w-lg">
                <div class="absolute -inset-6 rounded-[2.5rem] bg-gradient-to-tr from-indigo-200/60 via-violet-100/40 to-transparent dark:from-indigo-500/25 dark:via-fuchsia-500/15 blur-2xl"></div>

                <div class="relative rounded-3xl border border-white dark:border-slate-700/80 bg-white/95 dark:bg-slate-900/95 p-6 shadow-2xl shadow-indigo-900/10 backdrop-blur sm:p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-500 dark:text-slate-400">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-base">🧮</span>
                            Operasi Bilangan Bulat
                        </div>
                        <span class="rounded-full bg-amber-50 dark:bg-amber-500/10 px-2.5 py-1 text-[11px] font-bold text-amber-700 dark:text-amber-300">Soal 3 dari 5</span>
                    </div>

                    <div class="mt-6 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                        <div class="h-full w-3/5 rounded-full bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                    </div>

                    <p class="mt-6 text-lg font-bold leading-snug text-slate-900 dark:text-slate-100">FPB dari 24 dan 36 adalah …</p>

                    <div class="mt-5 space-y-2.5">
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400">A. 6</div>
                        <div class="flex items-center justify-between rounded-xl border border-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-4 py-3 text-sm font-bold text-emerald-800 dark:text-emerald-200">
                            B. 12
                            <span class="grid h-5 w-5 place-items-center rounded-full bg-emerald-500 text-[11px] text-white">✓</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400">C. 8</div>
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400">D. 18</div>
                    </div>

                    <div class="mt-5 rounded-xl bg-indigo-50/80 dark:bg-indigo-500/10 px-4 py-3 text-xs leading-6 text-indigo-900 dark:text-indigo-100">
                        <strong class="font-bold">Pembahasan:</strong> Faktor persekutuan terbesar dari 24 dan 36 adalah 12.
                    </div>
                </div>

                <div class="animate-float absolute -right-4 -top-6 rounded-2xl border border-white dark:border-slate-700/80 bg-white dark:bg-slate-900 px-4 py-3 shadow-xl shadow-slate-900/10 sm:-right-8">
                    <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Skor kamu</p>
                    <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400">85 <span class="text-sm">🎉</span></p>
                </div>

                <div class="animate-float absolute -bottom-6 -left-4 rounded-2xl border border-white dark:border-slate-700/80 bg-white dark:bg-slate-900 px-4 py-3 shadow-xl shadow-slate-900/10 [animation-delay:1.5s] sm:-left-8">
                    <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Streak belajar</p>
                    <p class="text-xl font-bold text-orange-500 dark:text-orange-400">7 hari 🔥</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-y border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-y-8 px-4 py-10 sm:px-6 md:grid-cols-4 lg:px-8">
            @foreach ([
                ['nilai' => $totalKuis, 'label' => 'Kuis tersedia', 'icon' => '📝'],
                ['nilai' => $totalSoal, 'label' => 'Soal menarik', 'icon' => '💡'],
                ['nilai' => $totalMateri, 'label' => 'Materi belajar', 'icon' => '📖'],
                ['nilai' => $totalPeserta, 'label' => 'Peserta aktif', 'icon' => '🙌'],
            ] as $stat)
                <div class="text-center">
                    <p class="text-2xl">{{ $stat['icon'] }}</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $stat['nilai'] }}+</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kategori --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Jelajahi topik</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Pilih yang ingin kamu kuasai</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 dark:text-slate-400">Setiap kategori berisi materi ringkas dan kuis yang dirancang supaya kamu paham, bukan sekadar hafal.</p>
            </div>
            <a href="{{ route('kuis.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200">
                Semua kuis
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($kategori as $nama => $info)
                <a href="{{ route('kuis.index', ['kategori' => $nama]) }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 transition hover:-translate-y-0.5 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-lg hover:shadow-indigo-500/10">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-slate-50 dark:bg-slate-950 text-2xl ring-1 ring-slate-100 transition group-hover:scale-110">{{ $info['icon'] }}</span>
                    <span class="min-w-0">
                        <span class="block text-sm font-bold text-slate-900 dark:text-slate-100">{{ $nama }}</span>
                        <span class="mt-0.5 block truncate text-xs text-slate-500 dark:text-slate-400">{{ $info['deskripsi'] }}</span>
                    </span>
                    <svg class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Kuis pilihan --}}
    <section class="bg-white/70 dark:bg-slate-900/70 py-4">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Pilihan terbaru</span>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Kuis yang siap dicoba</h2>
                </div>
                <a href="{{ route('kuis.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200">
                    Lihat semua kuis
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($kuisPopuler as $kuis)
                    @include('partials.kuis-card', ['kuis' => $kuis])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara kerja --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Cara kerja</span>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Tiga langkah untuk makin paham</h2>
        </div>

        <div class="relative mt-12 grid gap-8 md:grid-cols-3">
            <div class="absolute left-0 right-0 top-6 hidden h-px bg-gradient-to-r from-transparent via-indigo-200 to-transparent md:block"></div>
            @foreach ([
                ['nomor' => '01', 'icon' => '📖', 'judul' => 'Baca materinya', 'deskripsi' => 'Mulai dari rangkuman materi yang singkat, padat, dan mudah dicerna.'],
                ['nomor' => '02', 'icon' => '🧠', 'judul' => 'Kerjakan kuisnya', 'deskripsi' => 'Jawab soal satu per satu. Setiap jawaban langsung dapat pembahasan.'],
                ['nomor' => '03', 'icon' => '🏆', 'judul' => 'Lihat progresmu', 'deskripsi' => 'Cek skor, ulang kuis yang perlu dipertajam, dan naik peringkat.'],
            ] as $langkah)
                <div class="relative text-center">
                    <div class="relative mx-auto grid h-14 w-14 place-items-center rounded-2xl border-4 border-slate-50 bg-white dark:bg-slate-900 text-2xl shadow-lg shadow-slate-200">{{ $langkah['icon'] }}</div>
                    <p class="mt-4 text-[11px] font-bold tracking-[0.2em] text-indigo-500">{{ $langkah['nomor'] }}</p>
                    <h3 class="mt-1 text-lg font-bold text-slate-900 dark:text-slate-100">{{ $langkah['judul'] }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-sm leading-7 text-slate-600 dark:text-slate-400">{{ $langkah['deskripsi'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Materi + peringkat --}}
    <section class="bg-white dark:bg-slate-900 py-4">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="lg:col-span-2">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Belajar dulu</span>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">Materi pilihan</h2>
                    </div>
                    <a href="{{ route('materi.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200">Semua materi →</a>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    @foreach ($materiTerbaru as $materi)
                        <a href="{{ route('materi.show', $materi) }}" class="group rounded-2xl border border-slate-200 dark:border-slate-700 p-5 transition hover:-translate-y-0.5 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-lg">
                            <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-xl">{{ $materi->icon }}</span>
                            <span class="mt-4 block text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ $materi->kategori }}</span>
                            <span class="mt-1 block text-sm font-bold leading-snug text-slate-900 dark:text-slate-100 group-hover:text-indigo-700 dark:group-hover:text-indigo-300">{{ $materi->judul }}</span>
                            <span class="mt-3 block text-xs text-slate-500 dark:text-slate-400">⏱ {{ $materi->durasi_baca }} menit baca</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Papan skor</span>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">Peringkat teratas</h2>
                    </div>
                    <a href="{{ route('peringkat.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200">Lihat →</a>
                </div>

                <div class="mt-8 space-y-3">
                    @foreach ($peringkat as $index => $item)
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-bold {{ ['bg-amber-100 text-amber-700 dark:text-amber-300', 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300', 'bg-orange-100 text-orange-700'][$index] ?? 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">{{ $index + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $item->nama_peserta }}</p>
                                <p class="truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $item->kuis?->judul_kuis }}</p>
                            </div>
                            <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($item->total_nilai, 0) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 px-8 py-14 text-center shadow-2xl shadow-indigo-500/25 sm:px-16">
            <div class="pointer-events-none absolute -left-16 -top-16 h-64 w-64 rounded-full border-[30px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-10 h-72 w-72 rounded-full border-[40px] border-white/10"></div>
            <div class="relative">
                <p class="text-4xl">🚀</p>
                <h2 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">Siap menguji pemahamanmu?</h2>
                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-indigo-100">Pilih kuis favoritmu, jawab dengan santai, dan temukan sesuatu yang baru dari setiap pembahasan.</p>
                <a href="{{ route('kuis.index') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-white dark:bg-slate-900 px-6 py-3.5 text-sm font-bold text-indigo-700 dark:text-indigo-300 shadow-lg transition hover:-translate-y-0.5">
                    Mulai sekarang
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>
@endsection
