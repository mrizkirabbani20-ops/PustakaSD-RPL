@extends('layouts.app')

@section('title', 'Kelola Data Guru — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Data Guru</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Guru</h2>
                    <a href="{{ route('admin.guru.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span>Tambah Guru</span>
                    </a>
                </div>
                <form action="{{ route('admin.guru.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari Nama/NIP/NUPTK..."
                            class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                        >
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
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Lengkap</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">NIP/NUPTK</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">L/P</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Alamat</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">No. Telepon</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                            <th scope="col" class="px-3 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($gurus as $guru)
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $guru->nama }}</td>
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $guru->nip_nuptk ?? '-' }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $guru->jenis_kelamin === 'Perempuan' ? 'P' : 'L' }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $guru->alamat }}</td>
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $guru->no_telepon }}</td>
                                <td class="px-4 py-3">
                                    @if ($guru->status === 'Aktif')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.guru.index', array_merge(request()->query(), ['edit' => $guru->id])) }}" aria-label="Ubah guru" class="w-8 h-8 inline-flex items-center justify-center rounded text-info hover:bg-info-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.guru.toggle-status', $guru) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="{{ $guru->status === 'Aktif' ? 'Nonaktifkan Guru' : 'Aktifkan Guru' }}"
                                                aria-label="Ubah status guru"
                                                @class([
                                                    'w-8 h-8 inline-flex items-center justify-center rounded',
                                                    'text-warning hover:bg-warning-container' => $guru->status === 'Aktif',
                                                    'text-success hover:bg-success-container' => $guru->status !== 'Aktif',
                                                ])
                                            >
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $guru->status === 'Aktif' ? 'block' : 'check_circle' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data guru tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan {{ $gurus->firstItem() ?? 0 }}–{{ $gurus->lastItem() ?? 0 }} dari {{ $gurus->total() }} guru
                </span>
                <div class="inline-flex items-center gap-2">
                    @if ($gurus->onFirstPage())
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                    @else
                        <a href="{{ $gurus->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $gurus->currentPage() }}</span>
                    @if ($gurus->hasMorePages())
                        <a href="{{ $gurus->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                    @else
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </section>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">
                    {{ $editGuru ? 'Ubah Data Guru' : 'Form Tambah Data Guru' }}
                </h2>
            </header>
            <form action="{{ $editGuru ? route('admin.guru.update', $editGuru) : route('admin.guru.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @if ($editGuru)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nama Guru</span>
                    <input type="text" name="nama" value="{{ old('nama', $editGuru?->nama) }}" required placeholder="Nama lengkap &amp; gelar" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">NIP/NUPTK</span>
                    <input type="text" name="nip_nuptk" value="{{ old('nip_nuptk', $editGuru?->nip_nuptk) }}" placeholder="18 digit NIP atau NUPTK (opsional)" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Jenis Kelamin</span>
                    @php $jk = old('jenis_kelamin', $editGuru?->jenis_kelamin ?? 'Laki-laki'); @endphp
                    <div class="flex items-center gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface">
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" @checked($jk === 'Laki-laki') class="text-light-primary focus:ring-light-primary">
                            <span>Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" @checked($jk === 'Perempuan') class="text-light-primary focus:ring-light-primary">
                            <span>Perempuan</span>
                        </label>
                    </div>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">No. Telepon</span>
                    <input type="tel" name="no_telepon" value="{{ old('no_telepon', $editGuru?->no_telepon) }}" required placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Status</span>
                    @php $st = old('status', $editGuru?->status ?? 'Aktif'); @endphp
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

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Alamat</span>
                    <textarea name="alamat" rows="3" required placeholder="Alamat domisili guru" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('alamat', $editGuru?->alamat) }}</textarea>
                </label>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.guru.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                        <span>{{ $editGuru ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
