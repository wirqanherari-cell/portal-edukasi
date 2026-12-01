@extends('layouts.app')

@section('title', 'Kelola Soal — '.$kuis->judul_kuis)

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('pengajar.kuis.index') }}" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">← Kembali ke kuis</a>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-100">{{ $kuis->icon }} {{ $kuis->judul_kuis }}</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $kuis->deskripsi }}</p>
        </div>
        <a href="{{ route('pengajar.kuis.soal.create', $kuis) }}" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-700">+ Tambah Soal</a>
    </div>

    <div class="mt-8">@include('partials.role-nav', ['role' => 'pengajar'])</div>

    <div class="space-y-4">
        @forelse ($kuis->soal as $index => $soal)
            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-lg bg-indigo-50 dark:bg-indigo-500/10 px-2.5 py-1 text-xs font-black text-indigo-700 dark:text-indigo-300">Soal {{ $index + 1 }}</span>
                            <span class="rounded-lg bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">{{ $soal->jenis_soal }}</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Bobot {{ $soal->bobot_nilai }}</span>
                        </div>
                        <p class="mt-3 font-bold text-slate-900 dark:text-slate-100">{{ $soal->pertanyaan }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('pengajar.soal.edit', $soal) }}" class="rounded-lg border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">Edit</a>
                        <form method="POST" action="{{ route('pengajar.soal.destroy', $soal) }}" onsubmit="return confirm('Hapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 dark:border-rose-500/40 px-3 py-2 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10">Hapus</button>
                        </form>
                    </div>
                </div>

                @if ($soal->opsiJawaban->isNotEmpty())
                    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                        @foreach ($soal->opsiJawaban as $opsi)
                            <li class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm {{ $opsi->is_benar ? 'border-emerald-200 dark:border-emerald-500/40 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-800 dark:text-emerald-200' : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400' }}">
                                <span class="font-bold">{{ chr(65 + $loop->index) }}.</span>
                                <span>{{ $opsi->teks_opsi }}</span>
                                @if ($opsi->is_benar)<span class="ml-auto text-xs font-black">✓ Benar</span>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 py-16 text-center">
                <p class="text-4xl">❓</p>
                <p class="mt-3 font-bold text-slate-700 dark:text-slate-300">Belum ada soal</p>
                <a href="{{ route('pengajar.kuis.soal.create', $kuis) }}" class="mt-4 inline-block text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Tambah soal pertama →</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
