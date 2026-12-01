@extends('Layouts.app')

@section('title', 'Daftar Kuis — Portal Edukasi')

@section('content')
    <section class="border-b border-slate-200 dark:border-slate-700 bg-gradient-to-b from-indigo-50/70 to-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a>
                <span>/</span>
                <span class="text-slate-700 dark:text-slate-300">Kuis</span>
            </nav>
            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Jelajahi <span class="text-indigo-600 dark:text-indigo-400">Kuis</span></h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600 dark:text-slate-400 sm:text-base">Temukan kuis yang sesuai dengan minatmu. Setiap kuis punya pembahasan, jadi kamu tahu bukan hanya jawabannya, tapi juga alasannya.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('kuis.index') }}" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-4 shadow-sm sm:p-5">
            <div class="grid gap-3 md:grid-cols-[1fr_200px_160px_auto]">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul kuis..."
                           class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-indigo-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                </div>
                <select name="kategori" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $nama => $info)
                        <option value="{{ $nama }}" @selected(($filters['kategori'] ?? '') === $nama)>{{ $nama }}</option>
                    @endforeach
                </select>
                <select name="tingkat" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    <option value="">Semua tingkat</option>
                    @foreach ($tingkat as $level)
                        <option value="{{ $level }}" @selected(($filters['tingkat'] ?? '') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">Filter</button>
            </div>
        </form>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                Menampilkan <strong class="text-slate-900 dark:text-slate-100">{{ $kuis->total() }}</strong> kuis
                @if ($filters['kategori'] ?? null)
                    pada kategori <strong class="text-indigo-600 dark:text-indigo-400">{{ $filters['kategori'] }}</strong>
                @endif
            </p>
            @if (($filters['q'] ?? null) || ($filters['kategori'] ?? null) || ($filters['tingkat'] ?? null))
                <a href="{{ route('kuis.index') }}" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400">✕ Hapus filter</a>
            @endif
        </div>

        @forelse ($kuis as $item)
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @include('partials.kuis-card', ['kuis' => $item])
            </div>

            <div class="mt-10">{{ $kuis->links() }}</div>
        @empty
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-6 py-16 text-center">
                <p class="text-4xl">🔍</p>
                <h2 class="mt-4 text-lg font-bold text-slate-900 dark:text-slate-100">Kuis tidak ditemukan</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Coba kata kunci lain atau hapus filter yang sedang aktif.</p>
                <a href="{{ route('kuis.index') }}" class="mt-6 inline-flex rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Lihat semua kuis</a>
            </div>
        @endforelse
    </section>
@endsection
