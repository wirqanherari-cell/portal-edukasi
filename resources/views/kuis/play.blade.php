@extends('Layouts.app')

@section('fullscreen', true)

@section('title', 'Mengerjakan: ' . $kuis->judul_kuis)

@section('content')
    @php
        $soalData = $kuis->soal->map(fn ($soal) => [
            'id' => $soal->id_soal,
            'pertanyaan' => $soal->pertanyaan,
            'bobot' => (float) $soal->bobot_nilai,
            'penjelasan' => $soal->penjelasan,
            'opsi' => $soal->opsiJawaban->map(fn ($opsi) => [
                'id' => $opsi->id_opsi,
                'teks' => $opsi->teks_opsi,
                'benar' => (bool) $opsi->is_benar,
            ])->values(),
        ])->values();
    @endphp

    <div class="flex min-h-screen flex-col bg-slate-50 dark:bg-slate-950" id="quiz-app" data-submit-url="{{ route('kuis.submit', $kuis) }}" data-deadline="{{ $deadline }}">
        <header class="border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('kuis.show', $kuis) }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-base">🎓</span>
                    <span class="truncate text-sm font-bold text-slate-900 dark:text-slate-100 sm:text-base">Portal<span class="text-indigo-600 dark:text-indigo-400">Edukasi</span></span>
                </a>
                <div class="flex items-center gap-3">
                    <span class="hidden rounded-full bg-indigo-50 dark:bg-indigo-500/10 px-3 py-1.5 text-xs font-bold text-indigo-700 dark:text-indigo-300 sm:inline">{{ $kuis->kategori }}</span>
                    <a href="{{ route('kuis.show', $kuis) }}" class="rounded-lg border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 transition hover:border-rose-200 dark:hover:border-rose-500/40 hover:text-rose-600 dark:hover:text-rose-400">Keluar</a>
                </div>
            </div>
            <div class="h-1 w-full bg-slate-100 dark:bg-slate-800">
                <div id="progress-bar" class="h-full w-0 bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-300"></div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600 dark:text-indigo-400">Sedang mengerjakan</p>
                    <h1 class="mt-1 text-xl font-bold text-slate-900 dark:text-slate-100 sm:text-2xl">{{ $kuis->judul_kuis }}</h1>
                </div>
                <div class="flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 shadow-sm">
                    <span class="text-lg">⏳</span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-500">Sisa waktu</p>
                        <p id="timer" class="font-mono text-lg font-bold leading-tight text-slate-900 dark:text-slate-100">--:--</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1fr_300px]">
                {{-- Question card --}}
                <section class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <span id="question-counter" class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-300">Soal 1</span>
                        <span id="question-points" class="text-xs font-semibold text-slate-500 dark:text-slate-400">20 poin</span>
                    </div>

                    <h2 id="question-text" class="mt-6 text-xl font-bold leading-relaxed text-slate-900 dark:text-slate-100 sm:text-2xl"></h2>

                    <div id="options" class="mt-7 space-y-3"></div>

                    <div id="feedback" class="mt-6 hidden rounded-xl border px-4 py-4 text-sm leading-7"></div>

                    <div class="mt-8 flex items-center justify-between gap-3 border-t border-slate-100 dark:border-slate-800 pt-6">
                        <button type="button" id="prev-button" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-400 transition hover:bg-slate-50 dark:hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-40">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m15 5-7 7 7 7"/></svg>
                            Sebelumnya
                        </button>
                        <button type="button" id="next-button" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 dark:bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-600 dark:hover:bg-indigo-500">
                            Berikutnya
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                        </button>
                        <button type="button" id="submit-last" class="hidden rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">Kumpulkan Jawaban</button>
                    </div>
                </section>

                {{-- Sidebar --}}
                <aside class="space-y-5">
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5">
                        <label for="nama-peserta" class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Nama peserta</label>
                        <input id="nama-peserta" type="text" maxlength="60" value="{{ $namaPeserta }}" readonly
                               class="mt-2 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-200 outline-none">
                        <p class="mt-2 text-[11px] leading-5 text-slate-500 dark:text-slate-400">Nama diambil dari akun siswa yang login dan tampil di halaman hasil serta peringkat.</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">Navigasi soal</h3>
                            <span id="answered-count" class="rounded-full bg-indigo-50 dark:bg-indigo-500/10 px-2 py-1 text-[11px] font-bold text-indigo-700 dark:text-indigo-300">0/{{ $soalData->count() }}</span>
                        </div>
                        <div id="question-palette" class="mt-4 grid grid-cols-5 gap-2"></div>
                        <div class="mt-5 flex items-center gap-4 text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-indigo-600 dark:bg-indigo-500"></span> Terjawab</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900"></span> Belum</span>
                        </div>
                    </div>

                    <button type="button" id="submit-side" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                        Kumpulkan Jawaban
                    </button>
                    <p id="submit-error" class="hidden text-center text-xs font-semibold text-rose-600 dark:text-rose-400"></p>
                </aside>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const app = document.getElementById('quiz-app');
        if (!app) return;

        const soal = @json($soalData);
        const jawaban = {};
        let current = 0;
        let terkirim = false;

        const deadline = Number(app.dataset.deadline) * 1000;
        const submitUrl = app.dataset.submitUrl;
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const el = {
            counter: document.getElementById('question-counter'),
            points: document.getElementById('question-points'),
            text: document.getElementById('question-text'),
            options: document.getElementById('options'),
            feedback: document.getElementById('feedback'),
            bar: document.getElementById('progress-bar'),
            prev: document.getElementById('prev-button'),
            next: document.getElementById('next-button'),
            submitLast: document.getElementById('submit-last'),
            submitSide: document.getElementById('submit-side'),
            palette: document.getElementById('question-palette'),
            answered: document.getElementById('answered-count'),
            timer: document.getElementById('timer'),
            nama: document.getElementById('nama-peserta'),
            error: document.getElementById('submit-error'),
        };

        const huruf = ['A', 'B', 'C', 'D', 'E'];
        const jumlahTerjawab = () => Object.keys(jawaban).length;

        function render() {
            const item = soal[current];
            el.counter.textContent = `Soal ${current + 1} dari ${soal.length}`;
            el.points.textContent = `${item.bobot} poin`;
            el.text.textContent = item.pertanyaan;
            el.bar.style.width = `${((current + 1) / soal.length) * 100}%`;

            el.options.innerHTML = item.opsi.map((opsi, index) => {
                const dipilih = jawaban[item.id] === opsi.id;
                const sudah = jawaban[item.id] !== undefined;
                const kelas = dipilih && opsi.benar
                    ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-900 dark:text-emerald-200'
                    : dipilih && !opsi.benar
                        ? 'border-rose-500 bg-rose-50 dark:bg-rose-500/10 text-rose-900 dark:text-rose-200'
                        : sudah && opsi.benar
                            ? 'border-emerald-300 bg-emerald-50/60 dark:bg-emerald-500/10 text-emerald-800 dark:text-emerald-200'
                            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-indigo-300 hover:bg-indigo-50/50 dark:hover:bg-indigo-500/10';

                return `<button type="button" data-id-opsi="${opsi.id}" class="flex w-full items-center gap-4 rounded-xl border-2 px-4 py-3.5 text-left text-sm font-semibold transition ${kelas}">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg ${dipilih ? 'bg-indigo-600 dark:bg-indigo-500 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'}">${huruf[index]}</span>
                    <span class="flex-1">${opsi.teks}</span>
                    ${dipilih && opsi.benar ? '<span class="text-emerald-600">✓</span>' : ''}
                    ${dipilih && !opsi.benar ? '<span class="text-rose-600">✕</span>' : ''}
                </button>`;
            }).join('');

            el.options.querySelectorAll('[data-id-opsi]').forEach(button => {
                button.addEventListener('click', () => pilih(Number(button.dataset.idOpsi)));
            });

            if (jawaban[item.id] !== undefined) {
                const benar = item.opsi.find(opsi => opsi.id === jawaban[item.id])?.benar;
                const kunci = item.opsi.find(opsi => opsi.benar);
                el.feedback.className = `mt-6 rounded-xl border px-4 py-4 text-sm leading-7 ${benar ? 'border-emerald-200 dark:border-emerald-500/40 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-900 dark:text-emerald-200' : 'border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 text-rose-900 dark:text-rose-200'}`;
                el.feedback.innerHTML = `<p class="font-bold">${benar ? '✓ Benar! Kerja bagus.' : `✕ Belum tepat. Jawaban yang benar: ${kunci ? kunci.teks : '-'}`}</p>${item.penjelasan ? `<p class="mt-1.5">${item.penjelasan}</p>` : ''}`;
            } else {
                el.feedback.className = 'hidden';
                el.feedback.innerHTML = '';
            }

            el.prev.disabled = current === 0;
            el.next.classList.toggle('hidden', current === soal.length - 1);
            el.submitLast.classList.toggle('hidden', current !== soal.length - 1);

            renderPalette();
        }

        function renderPalette() {
            el.answered.textContent = `${jumlahTerjawab()}/${soal.length}`;
            el.palette.innerHTML = soal.map((item, index) => {
                const sudah = jawaban[item.id] !== undefined;
                const aktif = index === current;
                const kelas = aktif
                    ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-600 dark:bg-indigo-500 text-white'
                    : sudah
                        ? 'border-indigo-200 dark:border-indigo-500/40 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-300'
                        : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-500 dark:text-slate-400';

                return `<button type="button" data-index="${index}" class="h-9 rounded-lg border text-xs font-bold transition ${kelas}">${index + 1}</button>`;
            }).join('');

            el.palette.querySelectorAll('[data-index]').forEach(button => {
                button.addEventListener('click', () => {
                    current = Number(button.dataset.index);
                    render();
                });
            });
        }

        function pilih(idOpsi) {
            jawaban[soal[current].id] = idOpsi;
            render();
        }

        async function kumpulkan(otomatis = false) {
            if (terkirim) return;

            if (!el.nama.value.trim()) {
                el.nama.focus();
                el.error.textContent = 'Nama peserta wajib diisi.';
                el.error.classList.remove('hidden');
                return;
            }

            if (!otomatis && jumlahTerjawab() < soal.length && !confirm('Masih ada soal yang belum dijawab. Tetap kumpulkan sekarang?')) {
                return;
            }

            terkirim = true;
            el.submitSide.textContent = 'Mengirim...';
            el.submitSide.disabled = true;
            el.submitLast.disabled = true;

            try {
                const response = await fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ nama: el.nama.value.trim(), answers: jawaban }),
                });

                const data = await response.json();

                if (!response.ok || !data.redirect) {
                    throw new Error(data.message || 'Gagal mengirim jawaban.');
                }

                window.location.href = data.redirect;
            } catch (error) {
                terkirim = false;
                el.submitSide.textContent = 'Kumpulkan Jawaban';
                el.submitSide.disabled = false;
                el.submitLast.disabled = false;
                el.error.textContent = error.message;
                el.error.classList.remove('hidden');
            }
        }

        el.prev.addEventListener('click', () => {
            if (current > 0) { current--; render(); }
        });

        el.next.addEventListener('click', () => {
            if (current < soal.length - 1) { current++; render(); }
        });

        el.submitLast.addEventListener('click', () => kumpulkan());
        el.submitSide.addEventListener('click', () => kumpulkan());

        setInterval(() => {
            const sisa = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
            const menit = String(Math.floor(sisa / 60)).padStart(2, '0');
            const detik = String(sisa % 60).padStart(2, '0');
            el.timer.textContent = `${menit}:${detik}`;
            el.timer.classList.toggle('text-rose-600 dark:text-rose-400', sisa <= 60);
            if (sisa === 0) kumpulkan(true);
        }, 1000);

        render();
    })();
</script>
@endpush
