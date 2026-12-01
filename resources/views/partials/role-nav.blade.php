@php
    $roleLinks = [
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'icon' => '📊'],
            ['route' => 'admin.kuis.index', 'label' => 'Semua Kuis', 'icon' => '📝'],
            ['route' => 'admin.hasil.index', 'label' => 'Hasil Peserta', 'icon' => '🏆'],
        ],
        'pengajar' => [
            ['route' => 'pengajar.dashboard', 'label' => 'Ringkasan', 'icon' => '📊'],
            ['route' => 'pengajar.materi.index', 'label' => 'Materi', 'icon' => '📚'],
            ['route' => 'pengajar.kuis.index', 'label' => 'Kuis', 'icon' => '📝'],
            ['route' => 'pengajar.koreksi.index', 'label' => 'Koreksi Esai', 'icon' => '✅'],
        ],
        'siswa' => [
            ['route' => 'siswa.dashboard', 'label' => 'Ringkasan', 'icon' => '📊'],
            ['route' => 'siswa.materi.index', 'label' => 'Materi', 'icon' => '📚'],
            ['route' => 'siswa.kuis.index', 'label' => 'Kuis', 'icon' => '📝'],
            ['route' => 'siswa.riwayat.index', 'label' => 'Riwayat Nilai', 'icon' => '🏆'],
        ],
    ];
@endphp

<nav class="mb-8 flex flex-wrap gap-2 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-2" aria-label="Navigasi {{ ucfirst($role) }}">
    @foreach ($roleLinks[$role] as $link)
        <a href="{{ route($link['route']) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition {{ request()->routeIs($link['route']) ? 'bg-indigo-600 dark:bg-indigo-500 text-white shadow-md shadow-indigo-500/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-100' }}">
            <span>{{ $link['icon'] }}</span>
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
