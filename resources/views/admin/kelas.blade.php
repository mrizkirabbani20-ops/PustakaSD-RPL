@extends('layouts.app')

@section('title', 'Kelola Data Kelas — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Data Kelas</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Kelas</h2>
                    <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span>Tambah Kelas</span>
                    </a>
                </div>
                <form action="{{ route('admin.kelas.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama kelas..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <select name="tingkat" onchange="this.form.submit()" aria-label="Filter Tingkat" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Semua Tingkat</option>
                        @for ($t = 1; $t <= 6; $t++)
                            <option value="{{ $t }}" @selected((string) request('tingkat') === (string) $t)>Tingkat {{ $t }}</option>
                        @endfor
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
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tingkat</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Jumlah Siswa Aktif</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($kelasList as $kelas)
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($kelasList->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $kelas->tingkat }}</td>
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $kelas->nama_kelas }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums">{{ $kelas->siswa_aktif_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.kelas.index', array_merge(request()->query(), ['edit' => $kelas->id])) }}" aria-label="Ubah kelas" class="w-8 h-8 inline-flex items-center justify-center rounded text-info hover:bg-info-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.kelas.destroy', $kelas) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus kelas" class="w-8 h-8 inline-flex items-center justify-center rounded text-light-error hover:bg-light-error-container">
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data kelas tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan {{ $kelasList->firstItem() ?? 0 }}–{{ $kelasList->lastItem() ?? 0 }} dari {{ $kelasList->total() }} kelas
                </span>
                <div class="inline-flex items-center gap-2">
                    @if ($kelasList->onFirstPage())
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                    @else
                        <a href="{{ $kelasList->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $kelasList->currentPage() }}</span>
                    @if ($kelasList->hasMorePages())
                        <a href="{{ $kelasList->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                    @else
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </section>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">
                    {{ $editKelas ? 'Ubah Data Kelas' : 'Form Tambah Data Kelas' }}
                </h2>
            </header>
            <form action="{{ $editKelas ? route('admin.kelas.update', $editKelas) : route('admin.kelas.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @if ($editKelas)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Tingkat Kelas</span>
                    <select name="tingkat" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Pilih Tingkat Kelas</option>
                        @for ($t = 1; $t <= 6; $t++)
                            <option value="{{ $t }}" @selected((string) old('tingkat', $editKelas?->tingkat) === (string) $t)>Kelas {{ $t }}</option>
                        @endfor
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nama Kelas</span>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $editKelas?->nama_kelas) }}" required placeholder="Contoh: Kelas 4A" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.kelas.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                        <span>{{ $editKelas ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
