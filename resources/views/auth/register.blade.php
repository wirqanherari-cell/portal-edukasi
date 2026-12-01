<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar sebagai {{ ucfirst($role) }} — Portal Edukasi</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎓</text></svg>">
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased">
    @php
        $isAdmin = $role === 'admin';
        $keunggulan = $isAdmin
            ? [
                ['icon' => '🛡️', 'label' => 'Kontrol penuh', 'desc' => 'Tambah admin lain dan pantau seluruh aktivitas portal.'],
                ['icon' => '📊', 'label' => 'Data terpusat', 'desc' => 'Lihat pengajar, siswa, kuis, dan hasil dalam satu tempat.'],
                ['icon' => '🔐', 'label' => 'Akses terbatas', 'desc' => 'Hanya admin yang sudah login yang dapat membuat admin baru.'],
            ]
            : ($role === 'pengajar'
                ? [
                    ['icon' => '✍️', 'label' => 'Buat materi', 'desc' => 'Susun materi ringkas dan kuis interaktif untuk siswa.'],
                    ['icon' => '🧩', 'label' => 'Kelola soal', 'desc' => 'Tambah pilihan ganda maupun esai lengkap dengan pembahasan.'],
                    ['icon' => '✅', 'label' => 'Koreksi mudah', 'desc' => 'Nilai jawaban esai dan berikan catatan langsung.'],
                ]
                : [
                    ['icon' => '🎒', 'label' => 'Dashboard pribadi', 'desc' => 'Pantau materi, kuis, dan riwayat nilaimu sendiri.'],
                    ['icon' => '⚡', 'label' => 'Nama otomatis', 'desc' => 'Nama peserta terisi sendiri saat mengerjakan kuis.'],
                    ['icon' => '🏆', 'label' => 'Peringkat', 'desc' => 'Bandingkan progres belajarmu dengan peserta lain.'],
                ]);
    @endphp

    <div class="relative min-h-screen overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-brand-100/70 dark:bg-brand-500/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-fuchsia-200/60 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-brand-500 via-violet-500 to-fuchsia-500 text-lg shadow-lg shadow-brand-500/25">🎓</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">Portal<span class="text-brand-600 dark:text-brand-300">Edukasi</span></span>
                </a>
                @include('partials.theme-toggle')
            </div>

            <div class="grid flex-1 items-center gap-12 py-12 lg:grid-cols-2 lg:gap-20">
                <div class="hidden lg:block">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 dark:border-brand-500/40 bg-brand-50 dark:bg-brand-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-brand-700 dark:text-brand-200">
                        {{ $isAdmin ? 'Area Administrator' : 'Mulai Perjalanan Belajar' }}
                    </span>
                    <h1 class="mt-6 text-5xl font-black leading-tight tracking-tight text-slate-900 dark:text-slate-100">
                        {{ $isAdmin ? 'Perkuat tim' : 'Belajar jadi' }}<br>
                        <span class="bg-gradient-to-r from-brand-600 to-fuchsia-600 bg-clip-text text-transparent">
                            {{ $isAdmin ? 'portal kamu.' : 'lebih menyenangkan.' }}
                        </span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-8 text-slate-600 dark:text-slate-400">
                        {{ $isAdmin
                            ? 'Buat akun administrator baru dengan aman. Setiap akun memiliki akses penuh ke seluruh data portal.'
                            : 'Daftar sekali, lalu nikmati materi ringkas, kuis interaktif, pembahasan instan, dan peringkat yang memotivasi.' }}
                    </p>

                    <div class="mt-10 grid gap-3">
                        @foreach ($keunggulan as $item)
                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/70 p-4 backdrop-blur">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 dark:bg-slate-800 text-lg">{{ $item['icon'] }}</span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $item['label'] }}</p>
                                    <p class="mt-0.5 text-xs leading-6 text-slate-600 dark:text-slate-400">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mx-auto w-full max-w-md">
                    <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-7 shadow-2xl shadow-slate-200/70 sm:p-9">
                        <div class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 dark:bg-brand-500/10 text-2xl">
                                {{ $role === 'admin' ? '🛡️' : ($role === 'pengajar' ? '✍️' : '🎒') }}
                            </span>
                            <div>
                                <h2 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100">Daftar</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Sebagai {{ ucfirst($role) }}</p>
                            </div>
                        </div>

                        <nav class="mt-7 grid gap-1 rounded-xl bg-slate-100 dark:bg-slate-800 p-1 {{ $isAdmin ? 'grid-cols-1' : 'grid-cols-2' }}" aria-label="Pilih peran">
                            @foreach ($roles as $r)
                                <span class="rounded-lg bg-white dark:bg-slate-900 px-2 py-2 text-center text-xs font-bold text-brand-700 dark:text-brand-200 shadow-sm">
                                    {{ ucfirst($r) }}
                                </span>
                            @endforeach
                        </nav>

                        @if ($isAdmin)
                            <div class="mt-4 rounded-xl border border-brand-200 dark:border-brand-500/40 bg-brand-50 dark:bg-brand-500/10 px-4 py-3 text-xs leading-6 text-brand-700 dark:text-brand-200">
                                Hanya administrator yang sudah login yang dapat membuat akun admin baru.
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-6 rounded-xl border border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ $isAdmin ? route('register.admin.attempt') : route('register.attempt', $role) }}" class="mt-6 space-y-5">
                            @csrf
                            <div>
                                <label for="nama" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Nama lengkap</label>
                                <input id="nama" type="text" name="nama" value="{{ old('nama') }}"
                                       autocomplete="name" required autofocus maxlength="255"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-brand-500 focus:ring-4 focus:ring-brand-100 dark:focus:ring-brand-500/30"
                                       placeholder="Nama kamu">
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                       autocomplete="username" required maxlength="255"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-brand-500 focus:ring-4 focus:ring-brand-100 dark:focus:ring-brand-500/30"
                                       placeholder="nama@portal.test">
                            </div>
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Password</label>
                                <input id="password" type="password" name="password"
                                       autocomplete="new-password" required minlength="8"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-brand-500 focus:ring-4 focus:ring-brand-100 dark:focus:ring-brand-500/30"
                                       placeholder="Minimal 8 karakter">
                            </div>
                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Ulangi password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                       autocomplete="new-password" required minlength="8"
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-brand-500 focus:ring-4 focus:ring-brand-100 dark:focus:ring-brand-500/30"
                                       placeholder="••••••••">
                            </div>
                            <button type="submit"
                                    class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-brand-500/25 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200 dark:focus:ring-brand-500/40">
                                {{ $isAdmin ? 'Tambah Admin' : 'Buat Akun' }}
                            </button>
                        </form>

                        <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                            @if ($isAdmin)
                                <a href="{{ route('admin.dashboard') }}" class="font-bold text-brand-600 dark:text-brand-300 hover:underline">Kembali ke dashboard admin</a>
                            @else
                                Sudah punya akun?
                                <a href="{{ route('login.form', $role) }}" class="font-bold text-brand-600 dark:text-brand-300 hover:underline">Masuk</a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
