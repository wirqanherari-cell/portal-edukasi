<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk sebagai {{ ucfirst($role) }} — Portal Edukasi</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎓</text></svg>">
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-200/50 dark:bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-fuchsia-200/50 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-lg shadow-lg shadow-indigo-500/25">🎓</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">Portal<span class="text-indigo-600 dark:text-indigo-400">Edukasi</span></span>
                </a>
                @include('partials.theme-toggle')
            </div>

            <div class="grid flex-1 items-center gap-12 py-12 lg:grid-cols-2 lg:gap-20">
                <div class="hidden lg:block">
                    <span class="inline-flex items-center gap-2 rounded-full border border-indigo-200 dark:border-indigo-500/40 bg-indigo-50 dark:bg-indigo-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-indigo-700 dark:text-indigo-300">
                        Area Akses Peran
                    </span>
                    <h1 class="mt-6 text-5xl font-black leading-tight tracking-tight text-slate-900 dark:text-slate-100">
                        Masuk sesuai<br>
                        <span class="bg-gradient-to-r from-indigo-600 to-fuchsia-600 bg-clip-text text-transparent">peran kamu.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-8 text-slate-600 dark:text-slate-400">
                        Admin mengawasi seluruh aktivitas, pengajar mengelola materi dan kuis, sedangkan siswa memantau progres belajarnya sendiri.
                    </p>

                    <div class="mt-10 grid gap-3">
                        @foreach ([
                            ['icon' => '🛡️', 'label' => 'Admin', 'desc' => 'Pantau pengajar, siswa, kuis, dan seluruh hasil.'],
                            ['icon' => '✍️', 'label' => 'Pengajar', 'desc' => 'Buat materi, kuis, soal, dan koreksi jawaban esai.'],
                            ['icon' => '🎒', 'label' => 'Siswa', 'desc' => 'Lihat kuis, riwayat nilai, dan nama terisi otomatis.'],
                        ] as $item)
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
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-2xl">
                                {{ $role === 'admin' ? '🛡️' : ($role === 'pengajar' ? '✍️' : '🎒') }}
                            </span>
                            <div>
                                <h2 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100">Masuk</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Sebagai {{ ucfirst($role) }}</p>
                            </div>
                        </div>

                        <nav class="mt-7 grid grid-cols-3 gap-1 rounded-xl bg-slate-100 dark:bg-slate-800 p-1" aria-label="Pilih peran">
                            @foreach ($roles as $r)
                                <a href="{{ route('login.form', $r) }}"
                                   class="rounded-lg px-2 py-2 text-center text-xs font-bold transition {{ $r === $role ? 'bg-white dark:bg-slate-900 text-indigo-700 dark:text-indigo-300 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200' }}">
                                    {{ ucfirst($r) }}
                                </a>
                            @endforeach
                        </nav>

                        @if ($errors->any())
                            <div class="mt-6 rounded-xl border border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.attempt', $role) }}" class="mt-6 space-y-5">
                            @csrf
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                       autocomplete="username" required autofocus
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30"
                                       placeholder="nama@portal.test">
                            </div>
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700 dark:text-slate-300">Password</label>
                                <input id="password" type="password" name="password"
                                       autocomplete="current-password" required
                                       class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 dark:focus:ring-indigo-500/30"
                                       placeholder="••••••••">
                            </div>
                            <button type="submit"
                                    class="w-full rounded-xl bg-slate-900 dark:bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition hover:bg-indigo-600 dark:hover:bg-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-500/40">
                                Masuk ke Dashboard
                            </button>
                        </form>

                        <div class="mt-7 rounded-xl border border-dashed border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-950 px-4 py-3 text-xs leading-6 text-slate-600 dark:text-slate-400">
                            <p class="font-bold text-slate-700 dark:text-slate-300">Akun demo (password: <code class="rounded bg-white dark:bg-slate-900 px-1">password</code>)</p>
                            <p class="mt-1">
                                @foreach ([
                                    'admin' => 'admin@portal.test',
                                    'pengajar' => 'budi@portal.test',
                                    'siswa' => 'andi@portal.test',
                                ] as $r => $email)
                                    <span class="{{ $r === $role ? 'font-bold text-indigo-700 dark:text-indigo-300' : '' }}">{{ ucfirst($r) }}: {{ $email }}</span>@if (! $loop->last)<br>@endif
                                @endforeach
                            </p>
                        </div>

                        <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                            Ingin mencoba kuis tanpa akun?
                            <a href="{{ route('kuis.index') }}" class="font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Jelajahi kuis</a>
                        </p>

                        @if ($role !== 'admin')
                            <p class="mt-2 text-center text-xs text-slate-500 dark:text-slate-400">
                                Belum punya akun?
                                <a href="{{ route('register.form', $role) }}" class="font-bold text-indigo-600 dark:text-indigo-400 hover:underline">Daftar sekarang</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
