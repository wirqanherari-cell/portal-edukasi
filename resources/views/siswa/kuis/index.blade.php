@extends('layouts.app')

@section('title', 'Daftar Kuis — Portal Edukasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">Daftar Kuis</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Nama peserta akan terisi otomatis saat kamu mengerjakan kuis.</p>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'siswa'])</div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($kuis as $k)
            @php $status = $statusSiswa[$k->id_kuis] ?? null; @endphp
            <div class="flex flex-col rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm transition hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-2xl">{{ $k->icon }}</span>
                    @if ($status)
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $status === App\Models\HasilKuis::STATUS_SELESAI ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300' }}">{{ $status }}</span>
                    @endif
                </div>
                <h2 class="mt-4 font-black text-slate-900 dark:text-slate-100">{{ $k->judul_kuis }}</h2>
                <p class="mt-2 line-clamp-2 flex-1 text-sm leading-7 text-slate-600 dark:text-slate-400">{{ $k->deskripsi }}</p>
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ $k->kategori }} · {{ $k->soal_count }} soal · {{ $k->durasi_menit }} menit</p>

                <div class="mt-5 flex gap-2">
                    @if ($status === App\Models\HasilKuis::STATUS_SELESAI)
                        <a href="{{ route('siswa.kuis.hasil', $k) }}" class="flex-1 rounded-xl bg-slate-900 dark:bg-indigo-600 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-indigo-600 dark:hover:bg-indigo-500">Lihat Hasil</a>
                    @else
                        <a href="{{ route('siswa.kuis.mulai', $k) }}" class="flex-1 rounded-xl bg-slate-900 dark:bg-indigo-600 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-indigo-600 dark:hover:bg-indigo-500">
                            {{ $status ? 'Lanjutkan' : 'Mulai Kuis' }}
                        </a>
                    @endif
                    <a href="{{ route('kuis.show', $k) }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Detail</a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-16 text-center text-slate-500 dark:text-slate-400">Belum ada kuis tersedia.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $kuis->links() }}</div>
</div>
@endsection
