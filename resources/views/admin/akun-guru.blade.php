@extends('layouts.app')

@section('title', 'Kelola Akun Pengguna — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Kelola Akun Pengguna (User)</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Akun Pengguna</h2>
                <form action="{{ route('admin.akun-guru.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[200px]">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline text-[18px]" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari Username / Nama Guru..." class="w-full pl-9 pr-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <select name="status" onchange="this.form.submit()" aria-label="Filter Status" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('status') === '1')>Aktif</option>
                        <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                    </select>
                    <select name="role" onchange="this.form.submit()" aria-label="Filter Role" class="px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Semua Role</option>
                        <option value="guru" @selected(request('role') === 'guru')>Guru</option>
                        <option value="kepsek" @selected(request('role') === 'kepsek')>Kepala Sekolah</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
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
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Username</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Terhubung</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Role</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($users as $akun)
                            @php
                                $roleText = match ($akun->role) {
                                    'admin' => 'Admin',
                                    'kepsek' => 'Kepala Sekolah',
                                    'guru' => 'Guru',
                                    default => ucfirst($akun->role),
                                };
                            @endphp
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ ($users->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-medium text-light-on-surface">{{ $akun->username }}</td>
                                <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $akun->name }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $roleText }}</td>
                                <td class="px-4 py-3">
                                    @if ($akun->status_aktif)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-col items-end gap-1">
                                        <form action="{{ route('admin.akun-guru.toggle-status', $akun) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center gap-1.5 text-info hover:underline font-label text-label-md">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                                <span>{{ $akun->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.akun-guru.reset-password', $akun) }}" method="POST" class="inline" onsubmit="return confirm('Reset password akun {{ $akun->username }} ke password default?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center gap-1.5 text-light-error hover:underline font-label text-label-md">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">key</span>
                                                <span>Reset Password</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data akun pengguna tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun
                </span>
                <div class="inline-flex items-center gap-2">
                    @if ($users->onFirstPage())
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span></a>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface px-2">{{ $users->currentPage() }}</span>
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" aria-label="Halaman berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></a>
                    @else
                        <span class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-outline opacity-50"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </section>

        <article class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6">
            <header class="mb-5 pb-3 border-b border-light-outline-variant">
                <h2 class="font-title text-title-md text-light-on-surface">Form Buat Akun Guru Baru</h2>
            </header>
            <form action="{{ route('admin.akun-guru.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Pilih Data Guru</span>
                    <select name="id_guru" required class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="">Pilih Data Guru</option>
                        @forelse ($guruTanpaAkun as $guru)
                            <option value="{{ $guru->id }}" @selected((string) old('id_guru') === (string) $guru->id)>{{ $guru->nama }}</option>
                        @empty
                            <option value="" disabled>Semua guru aktif sudah memiliki akun</option>
                        @endforelse
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Username (Unik)</span>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: siti.hayu" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Role</span>
                    <div class="px-3 py-2 bg-light-surface-container-low border border-light-outline-variant rounded font-body text-body-md text-light-on-surface">
                        Guru (Otomatis)
                    </div>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Password</span>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>

                <label class="inline-flex items-center gap-2.5 pt-1 font-body text-body-md text-light-on-surface cursor-pointer">
                    <input type="hidden" name="status_aktif" value="0">
                    <input type="checkbox" name="status_aktif" value="1" @checked((bool) old('status_aktif', true)) class="rounded-sm text-light-primary focus:ring-light-primary">
                    <span>Status Aktif</span>
                </label>

                <footer class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <a href="{{ route('admin.akun-guru.index') }}" class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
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
