@extends('layouts.app')

@section('title', 'Penugasan Guru — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Atur Guru dan Kelas (Penugasan Guru)</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Penugasan Guru Aktif</h2>
                <form action="{{ route('admin.penugasan-guru.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama guru atau mapel..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <select name="id_kelas" onchange="this.form.submit()" aria-label="Filter Kelas" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" @selected((string) request('id_kelas') === (string) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                        @endforeach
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
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Guru</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Mata Pelajaran</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Guru Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($penugasans as $penugasan)
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($penugasans->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $penugasan->guru?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $penugasan->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">
                                    <span class="font-mono text-mono-md font-semibold">{{ $penugasan->mataPelajaran?->kode_mapel ?? '-' }}</span>
                                    @if ($penugasan->mataPelajaran)
                                        <span class="text-light-on-surface-variant"> — {{ $penugasan->mataPelajaran->nama_mapel }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($penugasan->is_guru_kelas)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Ya</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-md">Tidak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.penugasan-guru.destroy', $penugasan) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penugasan guru ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus penugasan" class="w-8 h-8 inline-flex items-center justify-center rounded text-light-error hover:bg-light-error-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data penugasan guru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan {{ $penugasans->firstItem() ?? 0 }}–{{ $penugasans->lastItem() ?? 0 }} dari {{ $penugasans->total() }} penugasan
                </span>
                <div class="inline-flex items-center gap-2">
                    @if ($penugasans->onFirstPage())
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                    @else
                        <a href="{{ $penugasans->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $penugasans->currentPage() }}</span>
                    @if ($penugasans->hasMorePages())
                        <a href="{{ $penugasans->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                    @else
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </section>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">Form Penugasan Guru</h2>
            </header>
            <form action="{{ route('admin.penugasan-guru.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Pilih Guru</span>
                    <select name="id_guru" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Pilih Guru</option>
                        @foreach ($guruList as $guru)
                            <option value="{{ $guru->id }}" @selected((string) old('id_guru') === (string) $guru->id)>{{ $guru->nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Kelas Ditangani</span>
                    <select name="id_kelas" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Pilih Kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" @selected((string) old('id_kelas') === (string) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Mata Pelajaran</span>
                    <select name="id_mapel" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Pilih Mata Pelajaran</option>
                        @foreach ($mapelList as $mapel)
                            <option value="{{ $mapel->id }}" @selected((string) old('id_mapel') === (string) $mapel->id)>
                                {{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <div class="flex flex-col gap-2 pt-1">
                    <span class="font-label text-label-md text-light-on-surface">Status Wali Kelas</span>
                    <label class="inline-flex items-center gap-2.5 font-body text-body-md text-light-on-surface cursor-pointer">
                        <input type="hidden" name="is_guru_kelas" value="0">
                        <input type="checkbox" name="is_guru_kelas" value="1" @checked((bool) old('is_guru_kelas', false)) class="rounded-sm text-light-primary focus:ring-light-primary">
                        <span>Jadikan Sebagai Guru Kelas (Wali Kelas)</span>
                    </label>
                </div>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.penugasan-guru.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                        <span>Simpan Data</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
