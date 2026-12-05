<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', [
        'title' => html_entity_decode(
            trim($__env->yieldContent('title', 'Login — Sistem Informasi Nilai Siswa')),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ),
    ])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
    <main class="min-h-screen flex items-center justify-center p-6">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
