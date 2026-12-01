@extends('layouts.app')

@section('title', 'Dashboard Siswa — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Panel Siswa</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Semangat belajar, {{ Auth::guard('siswa')->user()->nama }}! 🎒</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Pantau progres dan lanjutkan kuis yang belum selesai.</p>
    </div>

    @include('partials.role-nav', ['role' => 'siswa'])

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['label' => 'Materi Tersedia', 'value' => $jumlahMateri, 'icon' => '📚', 'route' => 'siswa.materi.index'],
            ['label' => 'Kuis Tersedia', 'value' => $jumlahKuis, 'icon' => '📝', 'route' => 'siswa.kuis.index'],
            ['label' => 'Kuis Selesai', 'value' => $selesai, 'icon' => '🏆', 'route' => 'siswa.riwayat.index'],
        ] as $item)
            <a href="{{ route($item['route']) }}" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $item['label'] }}</p>
                        <p class="mt-2 text-3xl font-black text-slate-900 dark:text-slate-100">{{ $item['value'] }}</p>
                    </div>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-xl">{{ $item['icon'] }}</span>
                </div>
            </a>
        @endforeach
    </div>

    <section class="mt-10 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Aktivitas Terakhir</h2>
            <a href="{{ route('siswa.riwayat.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat riwayat →</a>
        </div>

        @forelse ($hasil as $h)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 py-4 last:border-0">
                <div>
                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $h->kuis->judul_kuis ?? 'Kuis' }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $h->selesai_at?->format('d M Y H:i') ?? 'Baru saja' }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-lg font-black {{ $h->total_nilai >= 75 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-900 dark:text-slate-100' }}">{{ $h->total_nilai }}</span>
                    <a href="{{ route('kuis.hasil', [$h->id_kuis, $h->id_hasil]) }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat pembahasan</a>
                </div>
            </div>
        @empty
            <div class="py-10 text-center">
                <p class="text-4xl">🚀</p>
                <p class="mt-3 font-bold text-slate-700 dark:text-slate-300">Belum ada aktivitas</p>
                <a href="{{ route('siswa.kuis.index') }}" class="mt-3 inline-block text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Mulai kuis pertama →</a>
            </div>
        @endforelse
    </section>
</div>
@endsection
