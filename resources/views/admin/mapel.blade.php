@extends('layouts.app')

@section('title', 'Kelola Data Mata Pelajaran — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Data Mata Pelajaran</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Mata Pelajaran</h2>
                    <a href="{{ route('admin.mapel.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span>Tambah Mapel</span>
                    </a>
                </div>
                <form action="{{ route('admin.mapel.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari Kode / Mata Pelajaran..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <select name="status" onchange="this.form.submit()" aria-label="Filter Status" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option>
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
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">No</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Kode Mapel</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Mata Pelajaran</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">PJOK (is_pjok)?</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($mapels as $mapel)
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($mapels->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-on-surface">{{ $mapel->kode_mapel }}</td>
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $mapel->nama_mapel }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">
                                    @if ($mapel->is_pjok)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-md">Ya (PJOK)</span>
                                    @else
                                        <span>Tidak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($mapel->status === 'Aktif')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.mapel.index', array_merge(request()->query(), ['edit' => $mapel->id])) }}" aria-label="Ubah mapel" class="w-8 h-8 inline-flex items-center justify-center rounded text-info hover:bg-info-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.mapel.toggle-status', $mapel) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="{{ $mapel->status === 'Aktif' ? 'Nonaktifkan Mapel' : 'Aktifkan Mapel' }}"
                                                aria-label="Ubah status mapel"
                                                @class([
                                                    'w-8 h-8 inline-flex items-center justify-center rounded',
                                                    'text-warning hover:bg-warning-container' => $mapel->status === 'Aktif',
                                                    'text-success hover:bg-success-container' => $mapel->status !== 'Aktif',
                                                ])
                                            >
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $mapel->status === 'Aktif' ? 'block' : 'check_circle' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data mata pelajaran tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan {{ $mapels->firstItem() ?? 0 }}–{{ $mapels->lastItem() ?? 0 }} dari {{ $mapels->total() }} mata pelajaran
                </span>
                <div class="inline-flex items-center gap-2">
                    @if ($mapels->onFirstPage())
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                    @else
                        <a href="{{ $mapels->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $mapels->currentPage() }}</span>
                    @if ($mapels->hasMorePages())
                        <a href="{{ $mapels->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                    @else
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </section>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">
                    {{ $editMapel ? 'Ubah Mata Pelajaran' : 'Form Tambah Mata Pelajaran' }}
                </h2>
            </header>
            <form action="{{ $editMapel ? route('admin.mapel.update', $editMapel) : route('admin.mapel.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @if ($editMapel)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Kode Mapel</span>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $editMapel?->kode_mapel) }}" required placeholder="Contoh: MTK, PJOK" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface uppercase focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <span class="font-body text-body-md text-light-on-surface-variant">Masukkan kode mapel unik, misal: MTK, PJOK</span>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nama Mapel</span>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $editMapel?->nama_mapel) }}" required placeholder="Nama lengkap mata pelajaran" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <div class="flex flex-col gap-1.5 pt-1">
                    <span class="font-label text-label-md text-light-on-surface">Kategori Spesialisasi</span>
                    @php $isPjok = (bool) old('is_pjok', $editMapel?->is_pjok ?? false); @endphp
                    <label class="inline-flex items-center gap-2.5 font-body text-body-md text-light-on-surface cursor-pointer">
                        <input type="hidden" name="is_pjok" value="0">
                        <input type="checkbox" name="is_pjok" value="1" @checked($isPjok) class="rounded-sm text-light-primary focus:ring-light-primary">
                        <span>Mata Pelajaran PJOK (hanya Guru PJOK)</span>
                    </label>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Status</span>
                    @php $st = old('status', $editMapel?->status ?? 'Aktif'); @endphp
                    <div class="flex items-center gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface">
                            <input type="radio" name="status" value="Aktif" @checked($st === 'Aktif') class="text-light-primary focus:ring-light-primary">
                            <span>Aktif</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface">
                            <input type="radio" name="status" value="Nonaktif" @checked($st === 'Nonaktif') class="text-light-primary focus:ring-light-primary">
                            <span>Nonaktif</span>
                        </label>
                    </div>
                </div>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.mapel.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                        <span>{{ $editMapel ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
