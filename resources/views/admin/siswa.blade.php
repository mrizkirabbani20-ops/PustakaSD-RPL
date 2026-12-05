@extends('layouts.app')

@section('title', 'Kelola Data Siswa — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Data Siswa</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Table Panel -->
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Siswa</h2>
                    <a href="{{ route('admin.siswa.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span>Tambah Siswa</span>
                    </a>
                </div>
                <form action="{{ route('admin.siswa.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari Nama/NIS/NISN..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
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
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">NIS</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">NISN</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Lengkap</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">L/P</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Kelas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant whitespace-nowrap text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($siswas as $siswa)
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $siswa->nis }}</td>
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $siswa->nisn }}</td>
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $siswa->nama }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $siswa->jenis_kelamin === 'Perempuan' ? 'P' : 'L' }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($siswa->status === 'Aktif')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.siswa.index', array_merge(request()->query(), ['edit' => $siswa->id])) }}" aria-label="Ubah siswa" class="w-8 h-8 inline-flex items-center justify-center rounded text-info hover:bg-info-container">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.siswa.toggle-status', $siswa) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="{{ $siswa->status === 'Aktif' ? 'Nonaktifkan Siswa' : 'Aktifkan Siswa' }}"
                                                aria-label="Ubah status siswa"
                                                @class([
                                                    'w-8 h-8 inline-flex items-center justify-center rounded',
                                                    'text-warning hover:bg-warning-container' => $siswa->status === 'Aktif',
                                                    'text-success hover:bg-success-container' => $siswa->status !== 'Aktif',
                                                ])
                                            >
                                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $siswa->status === 'Aktif' ? 'block' : 'check_circle' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data siswa tidak ditemukan.</td>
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

        <!-- Right Form Panel -->
        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">
                    {{ $editSiswa ? 'Ubah Data Siswa' : 'Form Tambah Data Siswa' }}
                </h2>
            </header>
            <form action="{{ $editSiswa ? route('admin.siswa.update', $editSiswa) : route('admin.siswa.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @if ($editSiswa)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">NIS</span>
                        <input type="text" name="nis" value="{{ old('nis', $editSiswa?->nis) }}" required placeholder="2026001" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">NISN</span>
                        <input type="text" name="nisn" value="{{ old('nisn', $editSiswa?->nisn) }}" required placeholder="0123456789" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nama Lengkap</span>
                    <input type="text" name="nama" value="{{ old('nama', $editSiswa?->nama) }}" required placeholder="Masukkan nama lengkap siswa" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Jenis Kelamin</span>
                    @php $jk = old('jenis_kelamin', $editSiswa?->jenis_kelamin ?? 'Laki-laki'); @endphp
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

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Tanggal Lahir</span>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $editSiswa?->tanggal_lahir?->format('Y-m-d')) }}" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Kelas</span>
                        <select name="id_kelas" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <option value="">Pilih Kelas</option>
                            @foreach ($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" @selected((string) old('id_kelas', $editSiswa?->id_kelas) === (string) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Status</span>
                    @php $st = old('status', $editSiswa?->status ?? 'Aktif'); @endphp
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
                    <textarea name="alamat" rows="3" required placeholder="Alamat lengkap siswa" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('alamat', $editSiswa?->alamat) }}</textarea>
                </label>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.siswa.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                        <span>{{ $editSiswa ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
