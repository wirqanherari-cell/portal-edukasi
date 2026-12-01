@extends('Layouts.app')

@section('title', 'Peringkat — Portal Edukasi')

@section('content')
    <section class="border-b border-slate-200 dark:border-slate-700 bg-gradient-to-b from-amber-50/70 to-white">
        <div class="mx-auto max-w-5xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <p class="text-4xl">🏆</p>
            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl">Papan <span class="text-indigo-600 dark:text-indigo-400">Peringkat</span></h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-600 dark:text-slate-400 sm:text-base">Hasil belajar mereka yang sudah lebih dulu mencoba. Siapa tahu nama kamu muncul di sini berikutnya.</p>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('peringkat.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-4">
            <div class="min-w-[220px] flex-1">
                <label for="kuis" class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Filter kuis</label>
                <select id="kuis" name="kuis" class="mt-2 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2.5 text-sm font-medium outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:focus:ring-indigo-500/30">
                    <option value="">Semua kuis</option>
                    @foreach ($daftarKuis as $kuis)
                        <option value="{{ $kuis->id_kuis }}" @selected($idKuis === $kuis->id_kuis)>{{ $kuis->judul_kuis }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Tampilkan</button>
            @if ($idKuis)
                <a href="{{ route('peringkat.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400">Hapus filter</a>
            @endif
        </form>

        @if ($peringkat->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-6 py-16 text-center">
                <p class="text-4xl">🥇</p>
                <h2 class="mt-4 text-lg font-bold text-slate-900 dark:text-slate-100">Belum ada peringkat</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Jadilah yang pertama mengerjakan kuis ini!</p>
                <a href="{{ route('kuis.index') }}" class="mt-6 inline-flex rounded-xl bg-indigo-600 dark:bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Lihat kuis</a>
            </div>
        @else
            {{-- Podium --}}
            @php $podium = $peringkat->take(3)->values(); @endphp
            <div class="mt-10 grid items-end gap-4 sm:grid-cols-3">
                @foreach ([1, 0, 2] as $posisi)
                    @if (isset($podium[$posisi]))
                        @php $item = $podium[$posisi]; @endphp
                        <div class="rounded-2xl border {{ $posisi === 0 ? 'border-amber-300 bg-gradient-to-b from-amber-50 to-white shadow-lg shadow-amber-100' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900' }} p-5 text-center {{ $posisi === 0 ? 'sm:-translate-y-4' : '' }}">
                            <p class="text-3xl">{{ ['🥇', '🥈', '🥉'][$posisi] }}</p>
                            <p class="mt-3 truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $item->nama_peserta }}</p>
                            <p class="mt-1 truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $item->kuis?->judul_kuis }}</p>
                            <p class="mt-3 text-2xl font-bold {{ $posisi === 0 ? 'text-amber-600' : 'text-indigo-600 dark:text-indigo-400' }}">{{ number_format($item->total_nilai, 0) }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-500">Poin</p>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Daftar --}}
            <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                <div class="hidden grid-cols-[60px_1fr_1fr_100px] gap-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 px-6 py-3 text-[11px] font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400 sm:grid">
                    <span>#</span><span>Peserta</span><span>Kuis</span><span class="text-right">Nilai</span>
                </div>
                @foreach ($peringkat as $index => $item)
                    <div class="grid grid-cols-[44px_1fr_auto] items-center gap-3 border-b border-slate-100 dark:border-slate-800 px-4 py-4 last:border-0 sm:grid-cols-[60px_1fr_1fr_100px] sm:gap-4 sm:px-6">
                        <span class="grid h-8 w-8 place-items-center rounded-full text-xs font-bold {{ $index < 3 ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">{{ $index + 1 }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $item->nama_peserta }}</p>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500 sm:hidden">{{ $item->kuis?->judul_kuis }}</p>
                        </div>
                        <p class="hidden truncate text-sm text-slate-600 dark:text-slate-400 sm:block">{{ $item->kuis?->judul_kuis }}</p>
                        <p class="text-right text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($item->total_nilai, 0) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
