@extends('Layouts.app')

@section('title', 'Hasil Kuis — ' . $kuis->judul_kuis)

@section('content')
    @php
        $nilai = (float) $hasil->total_nilai;
        $lingkaran = 2 * pi() * 70;
        $terisi = $lingkaran * ($nilai / 100);
        $durasi = (int) ceil(($hasil->created_at?->diffInSeconds($hasil->selesai_at ?? now()) ?? 0) / 60);

        $predikat = match (true) {
            $nilai >= 90 => ['Luar biasa!', 'Pemahamanmu sangat solid. Pertahankan!', 'text-emerald-600 dark:text-emerald-400', 'bg-emerald-50 dark:bg-emerald-500/10'],
            $nilai >= 70 => ['Bagus!', 'Kamu sudah paham sebagian besar materinya.', 'text-indigo-600 dark:text-indigo-400', 'bg-indigo-50 dark:bg-indigo-500/10'],
            $nilai >= 50 => ['Cukup baik', 'Masih ada beberapa hal yang bisa dipertajam.', 'text-amber-600', 'bg-amber-50 dark:bg-amber-500/10'],
            default => ['Terus berlatih', 'Baca materinya lagi, lalu coba kuisnya sekali lagi.', 'text-rose-600 dark:text-rose-400', 'bg-rose-50 dark:bg-rose-500/10'],
        };
    @endphp

    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
            <span>/</span>
            <a href="{{ route('kuis.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Kuis</a>
            <span>/</span>
            <span>Hasil</span>
        </nav>

        <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
            <div class="relative bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-10 text-center sm:px-10">
                <div class="pointer-events-none absolute -left-16 -top-16 h-56 w-56 rounded-full border-[30px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -right-10 h-56 w-56 rounded-full border-[30px] border-white/10"></div>
                <div class="relative">
                    <div class="mx-auto grid h-40 w-40 place-items-center rounded-full bg-white/10 dark:bg-slate-900/10 ring-8 ring-white/10">
                        <div class="relative grid h-32 w-32 place-items-center rounded-full bg-white dark:bg-slate-900">
                            <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 160 160">
                                <circle cx="80" cy="80" r="70" fill="none" stroke="#eef2ff" stroke-width="10"/>
                                <circle cx="80" cy="80" r="70" fill="none" stroke="#4f46e5" stroke-width="10" stroke-linecap="round"
                                        stroke-dasharray="{{ $lingkaran }}" stroke-dashoffset="{{ $lingkaran - $terisi }}"/>
                            </svg>
                            <div>
                                <p class="text-4xl font-bold text-slate-900 dark:text-slate-100">{{ $nilai }}</p>
                                <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-500">Nilai</p>
                            </div>
                        </div>
                    </div>

                    <p class="mt-6 text-2xl font-bold text-white">{{ $predikat[0] }}</p>
                    <p class="mt-2 text-sm text-indigo-100">{{ $predikat[1] }}</p>
                    <p class="mt-5 text-xs font-semibold text-indigo-200">{{ $kuis->judul_kuis }} · {{ $hasil->nama_peserta }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 divide-x divide-slate-100 border-b border-slate-100 dark:border-slate-800 sm:grid-cols-4">
                @foreach ([
                    ['label' => 'Jawaban benar', 'nilai' => $hasil->benar_count, 'icon' => '✅', 'warna' => 'text-emerald-600 dark:text-emerald-400'],
                    ['label' => 'Jawaban salah', 'nilai' => $hasil->salah_count, 'icon' => '❌', 'warna' => 'text-rose-600 dark:text-rose-400'],
                    ['label' => 'Poin didapat', 'nilai' => number_format($hasil->total_nilai / 100 * $totalBobot, 0) . '/' . number_format($totalBobot, 0), 'icon' => '⭐', 'warna' => 'text-amber-600'],
                    ['label' => 'Durasi', 'nilai' => $durasi . ' mnt', 'icon' => '⏱', 'warna' => 'text-indigo-600 dark:text-indigo-400'],
                ] as $stat)
                    <div class="px-4 py-6 text-center">
                        <p class="text-xl">{{ $stat['icon'] }}</p>
                        <p class="mt-2 text-xl font-bold {{ $stat['warna'] }}">{{ $stat['nilai'] }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 px-6 py-7">
                <a href="{{ route('kuis.play', $kuis) }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">🔁 Ulangi kuis</a>
                <a href="{{ route('kuis.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-5 py-3 text-sm font-bold text-slate-700 dark:text-slate-300 transition hover:border-indigo-300 dark:hover:border-indigo-500/60 hover:text-indigo-700 dark:hover:text-indigo-300">Coba kuis lain</a>
                <a href="{{ route('peringkat.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-5 py-3 text-sm font-bold text-slate-700 dark:text-slate-300 transition hover:border-indigo-300 dark:hover:border-indigo-500/60 hover:text-indigo-700 dark:hover:text-indigo-300">Lihat peringkat</a>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Pembahasan jawaban</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Tinjau kembali setiap soal supaya makin paham.</p>

            <div class="mt-6 space-y-4">
                @foreach ($hasil->jawaban as $index => $jawaban)
                    @php
                        $soal = $jawaban->soal;
                        $kunci = $soal?->opsiJawaban->firstWhere('is_benar', true);
                    @endphp
                    <article class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6">
                        <div class="flex items-start gap-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-sm font-bold {{ $jawaban->is_benar ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300' }}">{{ $index + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $jawaban->is_benar ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300' }}">{{ $jawaban->is_benar ? '✓ Benar' : '✕ Salah' }}</span>
                                    <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">+{{ number_format((float) $jawaban->skor_didapat, 0) }} poin</span>
                                </div>
                                <h3 class="mt-3 text-sm font-bold leading-7 text-slate-900 dark:text-slate-100 sm:text-base">{{ $soal?->pertanyaan }}</h3>

                                <div class="mt-4 grid gap-2 sm:grid-cols-2">
                                    <div class="rounded-xl bg-slate-50 dark:bg-slate-950 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-500">Jawabanmu</p>
                                        <p class="mt-1 text-sm font-semibold {{ $jawaban->is_benar ? 'text-emerald-700 dark:text-emerald-300' : 'text-rose-600 dark:text-rose-400' }}">{{ $jawaban->opsi?->teks_opsi ?? 'Tidak dijawab' }}</p>
                                    </div>
                                    <div class="rounded-xl bg-emerald-50/60 dark:bg-emerald-500/10 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">Jawaban benar</p>
                                        <p class="mt-1 text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ $kunci?->teks_opsi ?? '-' }}</p>
                                    </div>
                                </div>

                                @if ($soal?->penjelasan)
                                    <div class="mt-4 rounded-xl border-l-4 border-indigo-400 bg-indigo-50/70 dark:bg-indigo-500/10 px-4 py-3 text-sm leading-7 text-indigo-900 dark:text-indigo-100">
                                        <strong class="font-bold">Pembahasan:</strong> {{ $soal->penjelasan }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
