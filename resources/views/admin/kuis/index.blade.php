@extends('layouts.app')

@section('title', 'Semua Kuis — Admin Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Semua Kuis</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Daftar seluruh kuis dari semua pengajar.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'admin'])</div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-4">Kuis</th>
                    <th class="px-5 py-4">Pengajar</th>
                    <th class="px-5 py-4">Kategori</th>
                    <th class="px-5 py-4 text-right">Soal</th>
                    <th class="px-5 py-4 text-right">Peserta</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($kuis as $k)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/60">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-slate-100 dark:bg-slate-800">{{ $k->icon }}</span>
                                <a href="{{ route('kuis.show', $k) }}" class="font-bold text-slate-900 dark:text-slate-100 hover:text-indigo-600 dark:hover:text-indigo-400">{{ $k->judul_kuis }}</a>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600 dark:text-slate-400">{{ $k->pengajar->nama ?? '—' }}</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-indigo-50 dark:bg-indigo-500/10 px-2.5 py-1 text-xs font-bold text-indigo-700 dark:text-indigo-300">{{ $k->kategori }}</span></td>
                        <td class="px-5 py-4 text-right font-semibold text-slate-700 dark:text-slate-300">{{ $k->soal_count }}</td>
                        <td class="px-5 py-4 text-right font-semibold text-slate-700 dark:text-slate-300">{{ $k->hasil_kuis_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada kuis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $kuis->links() }}</div>
</div>
@endsection
