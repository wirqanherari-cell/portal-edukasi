<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Edukasi — belajar jadi lebih seru dengan kuis interaktif, materi ringkas, dan peringkat yang memotivasi.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Edukasi — Belajar Jadi Lebih Seru')</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎓</text></svg>">
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased selection:bg-indigo-200 dark:selection:bg-indigo-500/30 selection:text-indigo-900 dark:selection:text-indigo-100">
    @hasSection('fullscreen')
        @yield('content')
    @else
        <header class="sticky top-0 z-50 border-b border-slate-200/80 dark:border-slate-700/80 bg-white/85 dark:bg-slate-900/85 backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-lg shadow-lg shadow-indigo-500/25 transition-transform group-hover:scale-105">🎓</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">Portal<span class="text-indigo-600 dark:text-indigo-400">Edukasi</span></span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Beranda', 'pattern' => 'home'],
                        ['route' => 'materi.index', 'label' => 'Materi', 'pattern' => 'materi.*'],
                        ['route' => 'kuis.index', 'label' => 'Kuis', 'pattern' => 'kuis.*'],
                        ['route' => 'peringkat.index', 'label' => 'Peringkat', 'pattern' => 'peringkat.*'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}"
                           class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors {{ request()->routeIs($item['pattern']) ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-3">
                    @include('partials.theme-toggle')

                    @php
                        $activeRole = collect(['admin', 'pengajar', 'siswa'])
                            ->first(fn (string $r) => Auth::guard($r)->check());
                        $activeUser = $activeRole ? Auth::guard($activeRole)->user() : null;
                    @endphp

                    @if ($activeRole)
                        <a href="{{ route($activeRole.'.dashboard') }}" class="hidden items-center gap-2 rounded-xl border border-indigo-200 dark:border-indigo-500/40 bg-indigo-50 dark:bg-indigo-500/10 px-3.5 py-2 text-sm font-bold text-indigo-700 dark:text-indigo-300 transition hover:bg-indigo-100 dark:hover:bg-indigo-500/20 sm:inline-flex">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-indigo-600 dark:bg-indigo-500 text-[10px] font-black text-white">{{ mb_substr($activeUser->nama, 0, 1) }}</span>
                            <span class="max-w-28 truncate">{{ $activeUser->nama }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout', $activeRole) }}" class="hidden sm:block">
                            @csrf
                            <button type="submit" class="rounded-xl border border-slate-200 dark:border-slate-700 px-3.5 py-2 text-sm font-semibold text-slate-600 dark:text-slate-400 transition hover:border-rose-200 dark:hover:border-rose-500/40 hover:bg-rose-50 dark:hover:bg-rose-500/10 hover:text-rose-600 dark:hover:text-rose-400">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('kuis.index') }}" class="hidden rounded-xl bg-slate-900 dark:bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-600 dark:hover:bg-indigo-500 sm:inline-flex">
                            Mulai Belajar
                        </a>
                        <a href="{{ route('register.form', 'siswa') }}" class="hidden rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 hover:text-indigo-700 dark:hover:text-indigo-300 sm:inline-flex">
                            Daftar
                        </a>
                        <a href="{{ route('login.form', 'siswa') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:border-indigo-200 dark:hover:border-indigo-500/40 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 hover:text-indigo-700 dark:hover:text-indigo-300">
                            Masuk
                        </a>
                    @endif

                    <button type="button" id="mobile-menu-button" class="grid h-10 w-10 place-items-center rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 md:hidden" aria-label="Buka menu" aria-expanded="false">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="hidden border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 md:hidden">
                <nav class="flex flex-col gap-1" aria-label="Navigasi seluler">
                    <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Beranda</a>
                    <a href="{{ route('materi.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Materi</a>
                    <a href="{{ route('kuis.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Kuis</a>
                    <a href="{{ route('peringkat.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Peringkat</a>
                    @if ($activeRole)
                        <a href="{{ route($activeRole.'.dashboard') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Dashboard {{ ucfirst($activeRole) }}</a>
                        <form method="POST" action="{{ route('logout', $activeRole) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('register.form', 'siswa') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Daftar sebagai Siswa</a>
                        <a href="{{ route('register.form', 'pengajar') }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10">Daftar sebagai Pengajar</a>
                        @foreach (['admin', 'pengajar', 'siswa'] as $r)
                            <a href="{{ route('login.form', $r) }}" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Masuk sebagai {{ ucfirst($r) }}</a>
                        @endforeach
                    @endif
                </nav>
            </div>
        </header>

        @if (session('success') || session('error'))
            <div class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 dark:border-emerald-500/40 bg-emerald-50 dark:bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="rounded-xl border border-rose-200 dark:border-rose-500/40 bg-rose-50 dark:bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-800 dark:text-rose-200">{{ session('error') }}</div>
                @endif
            </div>
        @endif

        <main>
            @yield('content')
        </main>

        <footer class="mt-24 border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-lg">🎓</span>
                        <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">Portal<span class="text-indigo-600 dark:text-indigo-400">Edukasi</span></span>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-7 text-slate-600 dark:text-slate-400">Belajar tidak harus membosankan. Kami menggabungkan materi ringkas dan kuis interaktif supaya kamu benar-benar paham — satu soal demi satu soal.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">Jelajahi</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Beranda</a></li>
                        <li><a href="{{ route('materi.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Materi Belajar</a></li>
                        <li><a href="{{ route('kuis.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Daftar Kuis</a></li>
                        <li><a href="{{ route('peringkat.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Peringkat</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">Kategori</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-400">
                        @foreach (array_slice(array_keys(App\Models\Kuis::KATEGORI), 0, 5) as $kategori)
                            <li><a href="{{ route('kuis.index', ['kategori' => $kategori]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">{{ $kategori }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-100 dark:border-slate-800 py-6 text-center text-xs text-slate-500 dark:text-slate-400">
                © {{ now()->year }} Portal Edukasi. Dibuat untuk belajar yang lebih menyenangkan.
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
