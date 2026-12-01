@php
    $sudahLoginSiswa = Auth::guard('siswa')->check();
    $info = $kuis->infoKategori();
    $warnaKategori = [
        'indigo' => 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-300 ring-indigo-100 dark:ring-indigo-500/30',
        'emerald' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 ring-emerald-100',
        'amber' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300 ring-amber-100',
        'rose' => 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300 ring-rose-100',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-100',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-100',
    ][$info['warna']] ?? 'bg-slate-50 dark:bg-slate-950 text-slate-700 dark:text-slate-300 ring-slate-100';

    $warnaTingkat = [
        'Dasar' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
        'Menengah' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300',
        'Lanjutan' => 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300',
    ][$kuis->tingkat] ?? 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300';
@endphp

<article class="group flex h-full flex-col rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-xl hover:shadow-indigo-500/10">
    <div class="flex items-start justify-between gap-4">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 text-2xl ring-1 ring-slate-200/70">{{ $kuis->icon ?: $info['icon'] }}</span>
        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $warnaTingkat }}">{{ $kuis->tingkat }}</span>
    </div>

    <div class="mt-5">
        <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 {{ $warnaKategori }}">{{ $kuis->kategori }}</span>
        <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 dark:text-slate-100 transition-colors group-hover:text-indigo-700 dark:group-hover:text-indigo-300">
            <a href="{{ route('kuis.show', $kuis) }}">{{ $kuis->judul_kuis }}</a>
        </h3>
        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ $kuis->deskripsi }}</p>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-medium text-slate-500 dark:text-slate-400">
        <span class="inline-flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2-12H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z"/></svg>
            {{ $kuis->soal_count ?? $kuis->soal()->count() }} soal
        </span>
        <span class="inline-flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
            {{ $kuis->durasi_menit }} menit
        </span>
        @if (isset($kuis->hasil_kuis_count))
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 0 0-3-3.87M9 20H4v-2a4 4 0 0 1 3-3.87m6-1.13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                {{ $kuis->hasil_kuis_count }} peserta
            </span>
        @endif
    </div>

    <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
        <a href="{{ route('kuis.show', $kuis) }}" class="text-sm font-bold text-slate-600 dark:text-slate-400 transition hover:text-indigo-600 dark:hover:text-indigo-400">Lihat detail</a>
        <a href="{{ route('kuis.play', $kuis) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 dark:bg-indigo-500 px-3.5 py-2 text-xs font-bold text-white shadow-sm shadow-indigo-500/25 transition hover:bg-indigo-700">
            {{ $sudahLoginSiswa ? 'Mulai Kuis' : 'Login & Mulai Kuis' }}
            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
        </a>
    </div>
</article>
