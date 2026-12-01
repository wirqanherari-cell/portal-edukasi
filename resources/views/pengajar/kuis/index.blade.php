@extends('layouts.app')

@section('title', 'Kuis Saya — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Kuis Saya</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Buat dan kelola kuis beserta soalnya.</p>
        </div>
        <a href="{{ route('pengajar.kuis.create') }}" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-700">+ Buat Kuis</a>
    </div>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($kuis as $k)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm transition hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-md">
                <div class="flex items-start gap-3">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-2xl">{{ $k->icon }}</span>
                    <div class="min-w-0">
                        <h2 class="truncate font-black text-slate-900 dark:text-slate-100">{{ $k->judul_kuis }}</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $k->kategori }} · {{ $k->tingkat }} · {{ $k->durasi_menit }} menit</p>
                    </div>
                </div>
                <div class="mt-4 flex gap-4 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <span>{{ $k->soal_count }} soal</span>
                    <span>{{ $k->hasil_kuis_count }} peserta</span>
                </div>
                <div class="mt-5 flex gap-2 border-t border-slate-100 dark:border-slate-800 pt-4">
                    <a href="{{ route('pengajar.kuis.show', $k) }}" class="flex-1 rounded-lg bg-slate-900 dark:bg-indigo-600 px-3 py-2 text-center text-xs font-bold text-white hover:bg-indigo-600 dark:hover:bg-indigo-500">Kelola Soal</a>
                    <a href="{{ route('pengajar.kuis.edit', $k) }}" class="rounded-lg border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Edit</a>
                    <form method="POST" action="{{ route('pengajar.kuis.destroy', $k) }}" onsubmit="return confirm('Hapus kuis ini beserta soalnya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 dark:border-rose-500/40 px-3 py-2 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-16 text-center">
                <p class="text-4xl">📝</p>
                <p class="mt-3 font-bold text-slate-700 dark:text-slate-300">Belum ada kuis</p>
                <a href="{{ route('pengajar.kuis.create') }}" class="mt-4 inline-block text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Buat kuis pertama →</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $kuis->links() }}</div>
</div>
@endsection
