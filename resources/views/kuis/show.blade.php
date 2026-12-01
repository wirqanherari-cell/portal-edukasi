@extends('Layouts.app')

@section('title', $kuis->judul_kuis . ' — Portal Edukasi')

@section('content')
    @php($sudahLoginSiswa = Auth::guard('siswa')->check())

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
            <span>/</span>
            <a href="{{ route('kuis.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Kuis</a>
            <span>/</span>
            <span class="text-slate-700 dark:text-slate-300">{{ $kuis->judul_kuis }}</span>
        </nav>

        <div class="relative mt-6 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-900 to-violet-900 px-7 py-10 shadow-xl sm:px-12 sm:py-14">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border-[40px] border-white/5"></div>
            <div class="pointer-events-none absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
            <div class="relative flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-white/10 dark:bg-slate-900/10 text-2xl ring-1 ring-white/20">{{ $kuis->icon ?: $kuis->infoKategori()['icon'] }}</span>
                        <span class="rounded-full bg-white/10 dark:bg-slate-900/10 px-3 py-1 text-xs font-bold text-indigo-100 ring-1 ring-white/15">{{ $kuis->kategori }}</span>
                        <span class="rounded-full bg-amber-400/20 px-3 py-1 text-xs font-bold text-amber-200">{{ $kuis->tingkat }}</span>
                    </div>
                    <h1 class="mt-6 text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $kuis->judul_kuis }}</h1>
                    <p class="mt-4 text-sm leading-7 text-indigo-100/90 sm:text-base">{{ $kuis->deskripsi }}</p>
                    <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-indigo-100">
                        <span>📝 {{ $kuis->soal()->count() }} soal</span>
                        <span>⏱ {{ $kuis->durasi_menit }} menit</span>
                        <span>👤 {{ $kuis->pengajar?->nama ?? 'Tim Portal Edukasi' }}</span>
                    </div>
                </div>
                <div class="shrink-0 text-center">
                    <a href="{{ route('kuis.play', $kuis) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white dark:bg-slate-900 px-7 py-4 text-sm font-bold text-indigo-700 dark:text-indigo-300 shadow-lg transition hover:-translate-y-0.5">
                        {{ $sudahLoginSiswa ? 'Mulai Kuis' : 'Login & Mulai Kuis' }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </a>
                    @unless ($sudahLoginSiswa)
                        <p class="mt-3 text-xs font-semibold text-indigo-100/80">Masuk sebagai siswa untuk mengerjakan kuis.</p>
                    @endunless
                </div>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-3">
            <div class="space-y-8 lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-7">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Tentang kuis ini</h2>
                    <p class="mt-4 text-sm leading-8 text-slate-600 dark:text-slate-400">{{ $kuis->deskripsi }}</p>
                    <p class="mt-4 text-sm leading-8 text-slate-600 dark:text-slate-400">Kuis ini terdiri dari {{ $kuis->soal()->count() }} soal pilihan ganda dengan total bobot {{ $kuis->totalBobot() }} poin. Setiap jawaban akan langsung diberi pembahasan sehingga kamu bisa belajar dari kesalahanmu.</p>

                    <div class="mt-7 grid gap-4 sm:grid-cols-3">
                        @foreach ([
                            ['icon' => '⚡', 'judul' => 'Instan', 'deskripsi' => 'Skor langsung keluar setelah selesai.'],
                            ['icon' => '💡', 'judul' => 'Ada pembahasan', 'deskripsi' => 'Pahami alasan di balik setiap jawaban.'],
                            ['icon' => '🔁', 'judul' => 'Bisa diulang', 'deskripsi' => 'Ulang kuis kapan pun kamu mau.'],
                        ] as $fitur)
                            <div class="rounded-xl bg-slate-50 dark:bg-slate-950 p-4">
                                <span class="text-xl">{{ $fitur['icon'] }}</span>
                                <p class="mt-2 text-sm font-bold text-slate-900 dark:text-slate-100">{{ $fitur['judul'] }}</p>
                                <p class="mt-1 text-xs leading-6 text-slate-600 dark:text-slate-400">{{ $fitur['deskripsi'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($terkait->isNotEmpty())
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Kuis lain di kategori ini</h2>
                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            @foreach ($terkait as $item)
                                @include('partials.kuis-card', ['kuis' => $item])
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Informasi kuis</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        @foreach ([
                            ['Kategori', $kuis->kategori],
                            ['Tingkat', $kuis->tingkat],
                            ['Jumlah soal', $kuis->soal()->count() . ' soal'],
                            ['Durasi', $kuis->durasi_menit . ' menit'],
                            ['Total poin', (string) $kuis->totalBobot()],
                        ] as [$label, $nilai])
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-3 last:border-0 last:pb-0">
                                <dt class="text-slate-500 dark:text-slate-400">{{ $label }}</dt>
                                <dd class="font-bold text-slate-900 dark:text-slate-100">{{ $nilai }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <a href="{{ route('kuis.play', $kuis) }}" class="mt-6 block rounded-xl bg-indigo-600 dark:bg-indigo-500 py-3 text-center text-sm font-bold text-white transition hover:bg-indigo-700">{{ $sudahLoginSiswa ? 'Mulai sekarang →' : 'Login & mulai →' }}</a>
                </div>

                @if ($peringkat->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Skor terbaik</h2>
                            <a href="{{ route('peringkat.index') }}" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200">Lihat semua</a>
                        </div>
                        <div class="mt-4 space-y-3">
                            @foreach ($peringkat as $index => $item)
                                <div class="flex items-center gap-3">
                                    <span class="grid h-7 w-7 place-items-center rounded-full text-[11px] font-bold {{ ['bg-amber-100 text-amber-700 dark:text-amber-300', 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300', 'bg-orange-100 text-orange-700'][$index] ?? 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">{{ $index + 1 }}</span>
                                    <span class="flex-1 truncate text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $item->nama_peserta }}</span>
                                    <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($item->total_nilai, 0) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
