@extends('layouts.app')

@section('title', 'Dashboard Admin — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Panel Administrator</p>
            <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Halo, {{ Auth::guard('admin')->user()->nama }} 👋</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Pantau seluruh aktivitas belajar di Portal Edukasi.</p>
        </div>
        <a href="{{ route('register.admin.form') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 dark:bg-indigo-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-700">
            <span class="text-base leading-none">＋</span>
            Tambah Admin
        </a>
    </div>

    @include('partials.role-nav', ['role' => 'admin'])

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Pengajar', 'value' => $stats['pengajar'], 'icon' => '✍️', 'warna' => 'indigo'],
            ['label' => 'Siswa', 'value' => $stats['siswa'], 'icon' => '🎒', 'warna' => 'emerald'],
            ['label' => 'Kuis', 'value' => $stats['kuis'], 'icon' => '📝', 'warna' => 'amber'],
            ['label' => 'Kuis Selesai', 'value' => $stats['selesai'], 'icon' => '🏆', 'warna' => 'rose'],
        ] as $item)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $item['label'] }}</p>
                        <p class="mt-2 text-3xl font-black text-slate-900 dark:text-slate-100">{{ $item['value'] }}</p>
                    </div>
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-{{ $item['warna'] }}-50 text-xl">{{ $item['icon'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <section class="mt-10 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-black text-slate-900 dark:text-slate-100">Kuis Terbaru</h2>
            <a href="{{ route('admin.kuis.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat semua →</a>
        </div>

        @forelse ($kuisTerbaru as $k)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 py-4 last:border-0">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 dark:bg-slate-800 text-lg">{{ $k->icon }}</span>
                    <div>
                        <p class="font-bold text-slate-900 dark:text-slate-100">{{ $k->judul_kuis }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $k->pengajar->nama ?? '—' }} · {{ $k->kategori }}</p>
                    </div>
                </div>
                <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">{{ $k->soal()->count() }} soal</span>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada kuis.</p>
        @endforelse
    </section>
</div>
@endsection
