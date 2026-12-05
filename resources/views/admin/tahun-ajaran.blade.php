@extends('layouts.app')

@section('title', 'Tahun Ajaran & Semester — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Data Akademik (Tahun Ajaran dan Semester)</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Tabel Tahun Ajaran -->
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
                <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Tahun Ajaran</h2>
                    <form action="{{ route('admin.tahun-ajaran.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                        <div class="relative flex-1 min-w-[200px]">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari tahun ajaran..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <select name="status" onchange="this.form.submit()" aria-label="Filter Status" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="1" @selected(request('status') === '1')>Aktif</option>
                            <option value="0" @selected(request('status') === '0')>Tidak Aktif</option>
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
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tahun Ajaran</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($tahunAjarans as $ta)
                                <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                    <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($tahunAjarans->firstItem() ?? 1) + $loop->index }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md {{ $ta->status_aktif ? 'font-semibold' : '' }} text-light-on-surface tabular-nums">{{ $ta->nama_tahun_ajaran }}</td>
                                    <td class="px-4 py-3">
                                        @if ($ta->status_aktif)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-md">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($ta->status_aktif)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-success/30 bg-success-container/50 text-on-success-container font-label text-label-md">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                                <span>Sedang Aktif</span>
                                            </span>
                                        @else
                                            <form action="{{ route('admin.tahun-ajaran.activate', $ta) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container">
                                                    <span>Aktifkan</span>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data tahun ajaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                    <span class="font-body text-body-md text-light-on-surface-variant">
                        Menampilkan {{ $tahunAjarans->firstItem() ?? 0 }}–{{ $tahunAjarans->lastItem() ?? 0 }} dari {{ $tahunAjarans->total() }} tahun ajaran
                    </span>
                    <div class="inline-flex items-center gap-2">
                        @if ($tahunAjarans->onFirstPage())
                            <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                        @else
                            <a href="{{ $tahunAjarans->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                        @endif
                        <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $tahunAjarans->currentPage() }}</span>
                        @if ($tahunAjarans->hasMorePages())
                            <a href="{{ $tahunAjarans->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                        @else
                            <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Tabel Semester -->
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
                <div class="p-5 border-b border-light-outline-variant">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Semester</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-0.5">Hanya satu semester yang aktif pada satu waktu.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Semester</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($semesters as $semester)
                                <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                    <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-body text-body-md {{ $semester->status_aktif ? 'font-semibold' : '' }} text-light-on-surface">{{ $semester->nama_semester }}</td>
                                    <td class="px-4 py-3">
                                        @if ($semester->status_aktif)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-on-surface-variant font-label text-label-md">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($semester->status_aktif)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-success/30 bg-success-container/50 text-on-success-container font-label text-label-md">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                                <span>Sedang Aktif</span>
                                            </span>
                                        @else
                                            <form action="{{ route('admin.semester.activate', $semester) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container">
                                                    <span>Aktifkan</span>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">Form Tambah Tahun Ajaran</h2>
            </header>
            <form action="{{ route('admin.tahun-ajaran.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nama Tahun Ajaran Baru</span>
                    <input type="text" name="nama_tahun_ajaran" value="{{ old('nama_tahun_ajaran') }}" required placeholder="Contoh: 2027/2028" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <label class="inline-flex items-center gap-2.5 pt-1 font-body text-body-md text-light-on-surface cursor-pointer">
                    <input type="hidden" name="set_aktif" value="0">
                    <input type="checkbox" name="set_aktif" value="1" @checked((bool) old('set_aktif', false)) class="rounded-sm text-light-primary focus:ring-light-primary">
                    <span>Langsung Aktifkan Tahun Ajaran Ini</span>
                </label>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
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
