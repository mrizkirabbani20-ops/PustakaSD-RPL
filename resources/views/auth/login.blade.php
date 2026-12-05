@extends('layouts.guest')

@section('title', 'Login — Sistem Informasi Nilai Siswa')

@section('content')
    <div class="w-full max-w-md">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-8 shadow-md">
            <header class="flex flex-col items-center text-center mb-6">
                <div class="w-16 h-16 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center mb-4">
                    <x-brand-logo size="lg" />
                </div>
                <h1 class="font-headline text-headline-sm text-light-on-surface tracking-tight text-balance">SISTEM INFORMASI NILAI SISWA</h1>
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">Portal Akademik Sekolah Dasar • Masuk ke akun Anda</p>
            </header>

            @if (session('status'))
                <div role="status" class="mb-5 px-4 py-3 rounded border border-success/30 bg-success-container text-on-success-container font-body text-body-md flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 px-4 py-3 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-body text-body-md flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <ul class="flex flex-col gap-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Username</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 text-light-outline text-[20px] pointer-events-none" aria-hidden="true">person</span>
                        <input
                            id="login-username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            placeholder="Masukkan username"
                            autocomplete="username"
                            @class([
                                'w-full pl-11 pr-4 py-2.5 bg-light-surface-container-lowest border rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none',
                                'border-light-error' => $errors->has('username'),
                                'border-light-outline-variant' => ! $errors->has('username'),
                            ])
                        >
                    </div>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Password</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 text-light-outline text-[20px] pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            id="login-password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            @class([
                                'w-full pl-11 pr-11 py-2.5 bg-light-surface-container-lowest border rounded font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none',
                                'border-light-error' => $errors->has('password'),
                                'border-light-outline-variant' => ! $errors->has('password'),
                            ])
                        >
                        <button type="button" aria-label="Tampilkan atau sembunyikan password" onclick="const inp=document.getElementById('login-password'); const ic=this.querySelector('span'); if(inp.type==='password'){inp.type='text';ic.textContent='visibility';}else{inp.type='password';ic.textContent='visibility_off';}" class="absolute right-2.5 w-8 h-8 inline-flex items-center justify-center rounded text-light-outline hover:text-light-on-surface hover:bg-light-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility_off</span>
                        </button>
                    </div>
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 mt-1 bg-light-primary text-light-on-primary rounded font-label text-label-lg transition-all duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 active:scale-[0.99]">
                    <span>Masuk</span>
                </button>

                <div class="flex justify-center pt-1">
                    <button type="button" onclick="alert('Silakan hubungi Admin Sekolah untuk melakukan reset password akun Anda.');" class="inline-flex items-center justify-center px-3 py-1.5 bg-transparent text-info rounded font-label text-label-lg transition-colors duration-state-change hover:bg-info-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-info">
                        <span>Lupa Password?</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-light-outline-variant">
                <p class="text-center font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant mb-3">Isi Akun Demo Seeder (Password: password)</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillDemoLogin('admin')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-label-md hover:bg-info-container transition-colors duration-state-change">
                        Admin (admin)
                    </button>
                    <button type="button" onclick="fillDemoLogin('kepsek')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-label-md hover:bg-info-container transition-colors duration-state-change">
                        Kepsek (kepsek)
                    </button>
                    <button type="button" onclick="fillDemoLogin('budi.santoso')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-label-md hover:bg-info-container transition-colors duration-state-change">
                        Guru Kelas (budi.santoso)
                    </button>
                    <button type="button" onclick="fillDemoLogin('guru.pjok')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-label text-label-md hover:bg-info-container transition-colors duration-state-change">
                        Guru PJOK (guru.pjok)
                    </button>
                </div>
            </div>
        </article>

        <p class="text-center font-body text-body-md text-light-on-surface-variant mt-6">
            Tahun Ajaran 2026/2027 • Semester Ganjil
        </p>
    </div>

    @push('scripts')
        <script>
            function fillDemoLogin(username) {
                document.getElementById('login-username').value = username;
                document.getElementById('login-password').value = 'password';
            }
        </script>
    @endpush
@endsection
