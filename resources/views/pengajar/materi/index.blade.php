@extends('layouts.app')

@section('title', 'Materi Saya — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Materi Saya</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Tulis dan perbarui materi belajar peserta.</p>
        </div>
        <a href="{{ route('pengajar.materi.create') }}" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-700">+ Tambah Materi</a>
    </div>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr><th class="px-5 py-4">Materi</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4 text-right">Durasi</th><th class="px-5 py-4 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($materi as $m)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/60">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-slate-100 dark:bg-slate-800">{{ $m->icon }}</span>
                                <div>
                                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $m->judul }}</p>
                                    <a href="{{ route('materi.show', $m) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat di portal →</a>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600 dark:text-slate-400">{{ $m->kategori }}</td>
                        <td class="px-5 py-4 text-right text-slate-600 dark:text-slate-400">{{ $m->durasi_baca }} menit</td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('pengajar.materi.edit', $m) }}" class="rounded-lg border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Edit</a>
                                <form method="POST" action="{{ route('pengajar.materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 dark:border-rose-500/40 px-3 py-2 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada materi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $materi->links() }}</div>
</div>
@endsection
