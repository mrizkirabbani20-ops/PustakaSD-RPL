@props([
    'role' => 'admin',
    'breadcrumb' => '',
    'period' => '',
    'userName' => '',
])

@php
    $authUser = Auth::user();
    $activeRole = $authUser?->role ?? $role;

    $activeTa = \App\Models\TahunAjaran::where('status_aktif', true)->value('nama_tahun_ajaran') ?? '2026/2027';
    $activeSemester = \App\Models\Semester::where('status_aktif', true)->value('nama_semester') ?? 'Ganjil';

    $defaultPeriod = match ($activeRole) {
        'guru' => "Tahun Ajaran {$activeTa} | Semester: {$activeSemester}",
        'kepsek' => 'Kepala Sekolah',
        default => "TA {$activeTa} • {$activeSemester}",
    };

    $roleLabel = match ($activeRole) {
        'guru' => 'Guru',
        'kepsek' => 'Kepala Sekolah',
        default => 'Admin',
    };

    $displayPeriod = $period !== '' ? $period : $defaultPeriod;
    $displayUser = $userName !== '' ? $userName : ($authUser?->name ?? $roleLabel);
    $hasPasswordErrors = $activeRole === 'guru' && $errors->hasAny(['current_password', 'password']);
@endphp

<header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-8 flex items-center justify-between sticky top-0 z-20">
    @if ($activeRole === 'admin')
        <span class="font-headline text-title-md text-light-on-surface tracking-tight">SISTEM INFORMASI NILAI SISWA</span>
    @else
        <div class="flex items-center gap-2 font-body text-body-md">
            <span class="text-light-on-surface-variant">Penilaian</span>
            <span class="material-symbols-outlined text-[16px] text-light-outline" aria-hidden="true">chevron_right</span>
            <span class="font-semibold text-light-on-surface">{{ $breadcrumb !== '' ? $breadcrumb : 'Portal Akademik' }}</span>
        </div>
    @endif

    <div class="flex items-center gap-4">
        <span @class([
            'inline-flex items-center px-3 py-1 rounded-full font-label text-label-md',
            'bg-light-primary text-light-on-primary' => $activeRole === 'kepsek',
            'bg-info-container text-on-info-container' => $activeRole !== 'kepsek',
        ])>
            {{ $displayPeriod }}
        </span>

        <div class="relative pl-3 border-l border-light-outline-variant">
            <button
                type="button"
                onclick="document.getElementById('navbar-user-menu').classList.toggle('hidden')"
                class="flex items-center gap-2.5 rounded px-1.5 py-1 hover:bg-light-surface-container-low transition-colors duration-state-change"
                aria-haspopup="true"
            >
                <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                </span>
                <span class="font-label text-label-lg text-light-on-surface">{{ $displayUser }}</span>
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">expand_more</span>
            </button>

            <div id="navbar-user-menu" class="hidden absolute right-0 mt-2 w-60 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-md py-1.5 z-30">
                <div class="px-3.5 py-2 border-b border-light-outline-variant">
                    <p class="font-label text-label-md text-light-on-surface truncate">{{ $displayUser }}</p>
                    <p class="font-mono text-mono-sm text-light-on-surface-variant truncate">
                        {{ $authUser?->username ?? 'guest' }} • {{ $roleLabel }}
                    </p>
                </div>

                @if ($activeRole === 'guru')
                    <button
                        type="button"
                        onclick="document.getElementById('navbar-user-menu').classList.add('hidden'); document.getElementById('modal-ganti-password').classList.remove('hidden');"
                        class="w-full flex items-center gap-2.5 px-3.5 py-2 font-body text-body-md text-light-on-surface hover:bg-light-surface-container-low text-left"
                    >
                        <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">key</span>
                        <span>Ganti Password</span>
                    </button>
                    <div class="my-1 border-t border-light-outline-variant"></div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 font-body text-body-md text-light-error hover:bg-light-error-container/50 text-left">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

@if (session('status'))
    <div class="mx-8 mt-4 px-4 py-3 rounded border border-success/30 bg-success-container text-on-success-container font-body text-body-md flex items-center justify-between gap-3" role="status">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-on-success-container/80 hover:text-on-success-container" aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if ($activeRole === 'guru')
    <div
        id="modal-ganti-password"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-ganti-password-title"
        @class([
            'fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/40 p-4',
            'hidden' => ! $hasPasswordErrors,
        ])
    >
        <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between">
                <h2 id="modal-ganti-password-title" class="font-headline text-headline-sm text-light-on-surface">Ganti Password</h2>
                <button
                    type="button"
                    onclick="document.getElementById('modal-ganti-password').classList.add('hidden')"
                    class="w-8 h-8 inline-flex items-center justify-center rounded text-light-on-surface-variant hover:bg-light-surface-container-low"
                    aria-label="Tutup modal"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            <form action="{{ route('guru.password.update') }}" method="POST" class="p-6 flex flex-col gap-4">
                @csrf
                @method('PUT')

                @if ($hasPasswordErrors)
                    <div role="alert" class="px-3.5 py-2.5 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-body text-body-md">
                        <ul class="flex flex-col gap-0.5">
                            @foreach ($errors->only(['current_password', 'password']) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Password Lama</span>
                    <input
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password saat ini"
                        class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                    >
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Password Baru</span>
                    <input
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                    >
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Konfirmasi Password Baru</span>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                    >
                </label>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <button
                        type="button"
                        onclick="document.getElementById('modal-ganti-password').classList.add('hidden')"
                        class="px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container"
                    >
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
