@php
    // Inline @section('key', 'val') escapes entities once; decode so {{ ... }} in partials escapes cleanly once.
    $decodeSection = static fn (string $section, string $default = ''): string => html_entity_decode(
        trim($__env->yieldContent($section, $default)),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $title = $decodeSection('title', 'Sistem Informasi Nilai Siswa');
    $role = $decodeSection('role', 'admin');
    $breadcrumb = $decodeSection('breadcrumb', '');
    $period = $decodeSection('period', '');
    $userName = $decodeSection('user_name', '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => $title])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <x-sidebar :role="$role" />

        <div class="flex-1 flex flex-col min-w-0">
            <x-navbar :role="$role" :breadcrumb="$breadcrumb" :period="$period" :user-name="$userName" />

            <main class="flex-1 p-8 max-w-[1360px] w-full mx-auto flex flex-col gap-6">
                <x-flash-alerts />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
