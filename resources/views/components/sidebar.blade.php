@props(['role' => 'admin'])

@php
    $config = match ($role) {
        'guru' => [
            'width' => 'md:w-60',
            'portal' => 'Portal Guru',
            'aria' => 'Navigasi Guru',
            'sections' => [
                [
                    'label' => null,
                    'items' => [
                        ['label' => 'Kelas & Siswa', 'icon' => 'groups', 'route' => 'guru.kelas.index', 'match' => 'guru.kelas.*'],
                        ['label' => 'Input/Ubah Nilai', 'icon' => 'edit_note', 'route' => 'guru.nilai.index', 'match' => 'guru.nilai.*'],
                        ['label' => 'Rekap Nilai', 'icon' => 'monitoring', 'route' => 'guru.rekap.index', 'match' => 'guru.rekap.*'],
                    ],
                ],
            ],
        ],
        'kepsek' => [
            'width' => 'md:w-60',
            'portal' => 'Kepala Sekolah',
            'aria' => 'Navigasi Kepala Sekolah',
            'sections' => [
                [
                    'label' => null,
                    'items' => [
                        ['label' => 'Rekap Nilai', 'icon' => 'monitoring', 'route' => 'kepsek.rekap.index', 'match' => 'kepsek.rekap.*'],
                        ['label' => 'Laporan', 'icon' => 'description', 'route' => 'kepsek.laporan.index', 'match' => 'kepsek.laporan.*'],
                    ],
                ],
            ],
        ],
        default => [
            'width' => 'md:w-64',
            'portal' => 'Portal Admin',
            'aria' => 'Navigasi Admin',
            'sections' => [
                [
                    'label' => null,
                    'items' => [
                        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                        ['label' => 'Data Siswa', 'icon' => 'groups', 'route' => 'admin.siswa.index', 'match' => 'admin.siswa.*'],
                        ['label' => 'Data Guru', 'icon' => 'badge', 'route' => 'admin.guru.index', 'match' => 'admin.guru.*'],
                        ['label' => 'Data Kelas', 'icon' => 'meeting_room', 'route' => 'admin.kelas.index', 'match' => 'admin.kelas.*'],
                        ['label' => 'Data Mapel', 'icon' => 'menu_book', 'route' => 'admin.mapel.index', 'match' => 'admin.mapel.*'],
                        ['label' => 'Tahun Ajaran & Semester', 'icon' => 'calendar_month', 'route' => 'admin.tahun-ajaran.index', 'match' => 'admin.tahun-ajaran.*'],
                        ['label' => 'Laporan', 'icon' => 'description', 'route' => 'admin.laporan.index', 'match' => 'admin.laporan.*'],
                    ],
                ],
                [
                    'label' => 'Akun & Penugasan',
                    'items' => [
                        ['label' => 'Akun Guru', 'icon' => 'manage_accounts', 'route' => 'admin.akun-guru.index', 'match' => 'admin.akun-guru.*'],
                        ['label' => 'Penugasan Guru', 'icon' => 'assignment_ind', 'route' => 'admin.penugasan-guru.index', 'match' => 'admin.penugasan-guru.*'],
                    ],
                ],
            ],
        ],
    };
@endphp

<aside class="w-full {{ $config['width'] }} shrink-0 md:sticky md:top-0 md:h-screen md:overflow-y-auto bg-light-surface-container-lowest border-b md:border-b-0 md:border-r border-light-outline-variant flex flex-col">
    <div class="h-16 px-5 flex items-center gap-3 border-b border-light-outline-variant">
        <div class="w-9 h-9 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            <x-brand-logo />
        </div>
        <div class="leading-tight">
            <span class="block font-headline text-title-md text-light-on-surface">Pustaka SD</span>
            <span class="block font-label text-label-md text-light-on-surface-variant whitespace-nowrap">{{ $config['portal'] }}</span>
        </div>
    </div>

    <nav class="flex-1 px-3 py-4 flex flex-col gap-1" aria-label="{{ $config['aria'] }}">
        @foreach ($config['sections'] as $section)
            @if ($section['label'])
                <div class="pt-4 pb-1 px-3">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">{{ $section['label'] }}</span>
                </div>
            @endif

            @foreach ($section['items'] as $item)
                @php
                    $isActive = request()->routeIs($item['match']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change',
                        'bg-info-container text-light-primary' => $isActive,
                        'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface' => ! $isActive,
                    ])
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>
</aside>
