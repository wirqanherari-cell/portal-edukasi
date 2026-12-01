@extends('layouts.app')

@section('title', 'Dashboard Pengajar — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Panel Pengajar</p>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Halo, {{ Auth::guard('pengajar')->user()->nama }} 👋</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Kelola materi, kuis, dan koreksi jawaban siswa dari sini.</p>
    </div>

    @include('partials.role-nav', ['role' => 'pengajar'])

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Materi', 'value' => $stats['materi'], 'icon' => '📚', 'route' => 'pengajar.materi.index'],
            ['label' => 'Kuis', 'value' => $stats['kuis'], 'icon' => '📝', 'route' => 'pengajar.kuis.index'],
            ['label' => 'Esai Perlu Koreksi', 'value' => $stats['esai'], 'icon' => '✅', 'route' => 'pengajar.koreksi.index'],
            ['label' => 'Peserta', 'value' => $stats['peserta'], 'icon' => '🎒', 'route' => 'pengajar.koreksi.index'],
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
            <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Kuis Terbaru Anda</h2>
            <a href="{{ route('pengajar.kuis.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat semua →</a>
        </div>

        @forelse ($kuisTerbaru as $k)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 py-4 last:border-0">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 dark:bg-slate-800 text-lg">{{ $k->icon }}</span>
                    <div>
                        <p class="font-bold text-slate-900 dark:text-slate-100">{{ $k->judul_kuis }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $k->kategori }} · {{ $k->soal()->count() }} soal</p>
                    </div>
                </div>
                <a href="{{ route('pengajar.kuis.show', $k) }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Kelola soal →</a>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada kuis. Buat kuis pertama Anda.</p>
        @endforelse
    </section>
</div>
@endsection
