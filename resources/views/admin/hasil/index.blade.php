@extends('layouts.app')

@section('title', 'Hasil Peserta — Admin Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Hasil Peserta</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Seluruh hasil pengerjaan kuis dari siswa yang login.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'admin'])</div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-4">Peserta</th>
                    <th class="px-5 py-4">Kuis</th>
                    <th class="px-5 py-4 text-right">Nilai</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Selesai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($hasil as $h)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/60">
                        <td class="px-5 py-4 font-bold text-slate-900 dark:text-slate-100">{{ $h->nama_peserta }}</td>
                        <td class="px-5 py-4 text-slate-600 dark:text-slate-400">{{ $h->kuis->judul_kuis ?? '—' }}</td>
                        <td class="px-5 py-4 text-right font-black {{ $h->total_nilai >= 75 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-900 dark:text-slate-100' }}">{{ $h->total_nilai }}</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">{{ $h->status }}</span></td>
                        <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400">{{ $h->selesai_at?->format('d M Y H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada hasil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $hasil->links() }}</div>
</div>
@endsection
