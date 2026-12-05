@extends('layouts.app')

@section('title', 'Kelas, Siswa & Penugasan Saya — Portal Guru')
@section('role', 'guru')
@section('breadcrumb', 'Kelas, Siswa & Penugasan')

@section('content')
    @php
        $hasWali = $penugasans->contains('is_guru_kelas', true);
        $ringkasanPeran = $penugasans->isNotEmpty()
            ? ($hasWali
                ? 'Guru Kelas ('.$penugasans->where('is_guru_kelas', true)->pluck('kelas.nama_kelas')->unique()->join(', ').')'
                : 'Guru Mata Pelajaran ('.$penugasans->pluck('mataPelajaran.kode_mapel')->unique()->join(', ').')')
            : 'Belum Ada Penugasan';
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Kelas, Siswa &amp; Penugasan Saya</h1>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-md">
                {{ $ringkasanPeran }}
            </span>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-md">Guru</span>
        </div>
    </div>

    <!-- Identitas & Penugasan -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <article class="lg:col-span-4 h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <h2 class="font-headline text-headline-sm text-light-on-surface mb-4">Identitas Guru</h2>
            <div class="flex items-center gap-4 mb-5">
                <span class="w-14 h-14 rounded-full bg-info-container text-info inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[30px]" aria-hidden="true">person</span>
                </span>
                <div>
                    <p class="font-title text-title-md text-light-on-surface">{{ $guru?->nama ?? $user->name }}</p>
                    <p class="font-label text-label-md text-light-on-surface-variant mt-0.5">NIP/NUPTK</p>
                    <p class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $guru?->nip_nuptk ?? '-' }}</p>
                </div>
            </div>
            <dl class="grid grid-cols-2 gap-y-2 pt-4 border-t border-light-outline-variant">
                <dt class="font-body text-body-md text-light-on-surface-variant">Username</dt>
                <dd class="font-mono text-mono-md text-light-on-surface">{{ $user->username }}</dd>
                <dt class="font-body text-body-md text-light-on-surface-variant">Periode Aktif</dt>
                <dd class="font-label text-label-lg text-light-on-surface">
                    {{ $tahunAjaranAktif?->nama_tahun_ajaran ?? '-' }} ({{ $semesterAktif?->nama_semester ?? '-' }})
                </dd>
            </dl>
        </article>

        <article class="lg:col-span-8 h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex items-center justify-between gap-3">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Penugasan Saya</h2>
                <a href="{{ route('guru.nilai.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit_note</span>
                    <span>Input Nilai</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Mata Pelajaran</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kode</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">PJOK?</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Guru Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($penugasans as $penugasan)
                            <tr>
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5 font-body text-body-md font-medium text-light-on-surface">{{ $penugasan->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface">{{ $penugasan->mataPelajaran?->nama_mapel ?? '-' }}</td>
                                <td class="px-4 py-3.5 font-mono text-mono-md text-light-on-surface">{{ $penugasan->mataPelajaran?->kode_mapel ?? '-' }}</td>
                                <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $penugasan->mataPelajaran?->is_pjok ? 'Ya' : 'Tidak' }}</td>
                                <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface">{{ $penugasan->is_guru_kelas ? 'Ya (Wali Kelas)' : 'Tidak' }}</td>
                                <td class="px-4 py-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada penugasan kelas atau mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <!-- Daftar Siswa -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
        <div class="p-5 border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Siswa pada Kelas Ditangani</h2>
            <form action="{{ route('guru.kelas.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div class="relative w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / NIS..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <select name="id_kelas" onchange="this.form.submit()" aria-label="Filter Kelas" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="">Semua Kelas Ditangani</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected((string) request('id_kelas') === (string) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" aria-label="Filter Status" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="Aktif" @selected(request('status', 'Aktif') === 'Aktif')>Aktif</option>
                    <option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-surface-container-low">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">NIS</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">NISN</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Lengkap</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jenis Kelamin</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kelas</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($siswas as $siswa)
                        <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                            <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($siswas->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $siswa->nis }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $siswa->nisn }}</td>
                            <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $siswa->nama }}</td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $siswa->jenis_kelamin }}</td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($siswa->status === 'Aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data siswa tidak ditemukan pada kelas yang Anda tangani.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan {{ $siswas->firstItem() ?? 0 }}–{{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} siswa
            </span>
            <div class="inline-flex items-center gap-2">
                @if ($siswas->onFirstPage())
                    <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                @else
                    <a href="{{ $siswas->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                @endif
                <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $siswas->currentPage() }}</span>
                @if ($siswas->hasMorePages())
                    <a href="{{ $siswas->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                @else
                    <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                @endif
            </div>
        </div>
    </section>
@endsection
