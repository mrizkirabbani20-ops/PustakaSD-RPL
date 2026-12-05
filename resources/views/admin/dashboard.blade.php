@extends('layouts.app')

@section('title', 'Dashboard Admin — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Selamat Datang, {{ Auth::user()?->name ?? 'Admin' }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                Ringkasan data akademik dan progres pengisian nilai sekolah dasar semester berjalan
                @if ($tahunAjaranAktif || $semesterAktif)
                    ({{ $tahunAjaranAktif?->nama_tahun_ajaran ?? '-' }} • Semester {{ $semesterAktif?->nama_semester ?? '-' }}).
                @else
                    (Belum ada periode akademik aktif).
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_month</span>
                <span>TA {{ $tahunAjaranAktif?->nama_tahun_ajaran ?? 'Belum Aktif' }} • {{ $semesterAktif?->nama_semester ?? 'Belum Aktif' }}</span>
            </span>
        </div>
    </div>

    <!-- KPI Metrics Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch" aria-label="Statistik Utama">
        <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-light-on-surface-variant">Total Guru Aktif</span>
                <span class="w-9 h-9 rounded-md bg-info-container text-info inline-flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">badge</span>
                </span>
            </div>
            <p class="font-display text-display-lg text-light-on-surface tabular-nums">{{ $totalGuruAktif }}</p>
        </article>

        <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-light-on-surface-variant">Total Kelas</span>
                <span class="w-9 h-9 rounded-md bg-info-container text-info inline-flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">meeting_room</span>
                </span>
            </div>
            <p class="font-display text-display-lg text-light-on-surface tabular-nums">{{ $totalKelas }}</p>
        </article>

        <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-light-on-surface-variant">Total Siswa Aktif</span>
                <span class="w-9 h-9 rounded-md bg-info-container text-info inline-flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                </span>
            </div>
            <p class="font-display text-display-lg text-light-on-surface tabular-nums">{{ $totalSiswaAktif }}</p>
        </article>

        <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-light-on-surface-variant">Total Mata Pelajaran</span>
                <span class="w-9 h-9 rounded-md bg-info-container text-info inline-flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">menu_book</span>
                </span>
            </div>
            <p class="font-display text-display-lg text-light-on-surface tabular-nums">{{ $totalMapelAktif }}</p>
        </article>
    </section>

    <!-- Progress & Activity Row -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <article class="lg:col-span-7 h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Progress Nilai Per Kelas</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-0.5">Persentase kelengkapan nilai akhir per kelas pada periode aktif</p>
            </header>
            <div class="flex flex-col gap-4">
                @forelse ($progressPerKelas as $item)
                    <div class="flex items-center gap-4">
                        <span class="font-label text-label-lg text-light-on-surface w-24 shrink-0">{{ $item['nama_kelas'] }}</span>
                        <div class="flex-1 h-4 bg-light-surface-container-low rounded-full overflow-hidden">
                            <div class="h-full bg-light-primary rounded-full transition-all" style="width: {{ $item['persen'] }}%"></div>
                        </div>
                        <span class="font-mono text-mono-md text-light-on-surface w-12 text-right tabular-nums">{{ $item['persen'] }}%</span>
                    </div>
                @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada data kelas terdaftar.</p>
                @endforelse
            </div>
        </article>

        <article class="lg:col-span-5 h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Aktivitas Terbaru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-0.5">Catatan pembaruan sistem dan nilai terkini</p>
            </header>
            <ul class="flex flex-col gap-4">
                @forelse ($aktivitasTerbaru as $log)
                    <li class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-full bg-info-container text-info inline-flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-body text-body-md text-light-on-surface text-pretty">
                                <strong class="font-semibold">{{ $log->user?->name ?? 'Sistem' }}</strong> — {{ $log->aktivitas }}
                            </p>
                            <span class="font-label text-label-md text-light-on-surface-variant">{{ $log->waktu?->diffForHumans() ?? '-' }}</span>
                        </div>
                    </li>
                @empty
                    <li class="font-body text-body-md text-light-on-surface-variant">Belum ada catatan aktivitas.</li>
                @endforelse
            </ul>
        </article>
    </section>
@endsection
