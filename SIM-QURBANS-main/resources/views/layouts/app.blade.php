<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM Qurban') - Sistem Informasi Manajemen Qurban</title>
    <meta name="description" content="Sistem Informasi Manajemen Qurban - Kelola urusan qurban dengan mudah dan efisien">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Dynamic theme overrides from Pengaturan --}}
    @if(isset($appSettings) && ($appSettings['primary_color'] || $appSettings['secondary_color'] || $appSettings['background_color']))
    <style id="dynamic-theme">
        :root {
            @if($appSettings['primary_color'])
            @php
                $hex = $appSettings['primary_color'];
                $r = hexdec(substr($hex, 1, 2));
                $g = hexdec(substr($hex, 3, 2));
                $b = hexdec(substr($hex, 5, 2));
            @endphp
            --primary-500: {{ $hex }};
            --primary-400: {{ $hex }}cc;
            --primary-600: color-mix(in srgb, {{ $hex }} 85%, #000);
            --primary-700: color-mix(in srgb, {{ $hex }} 70%, #000);
            --primary-800: color-mix(in srgb, {{ $hex }} 55%, #000);
            --primary-900: color-mix(in srgb, {{ $hex }} 40%, #000);
            --primary-950: color-mix(in srgb, {{ $hex }} 25%, #000);
            --primary-300: color-mix(in srgb, {{ $hex }} 60%, #fff);
            --primary-200: color-mix(in srgb, {{ $hex }} 40%, #fff);
            --primary-100: color-mix(in srgb, {{ $hex }} 20%, #fff);
            --primary-50: color-mix(in srgb, {{ $hex }} 10%, #fff);
            --shadow-glow: 0 0 40px rgba({{ $r }}, {{ $g }}, {{ $b }}, 0.15);
            @endif
            @if($appSettings['secondary_color'])
            --accent-500: {{ $appSettings['secondary_color'] }};
            --accent-400: color-mix(in srgb, {{ $appSettings['secondary_color'] }} 80%, #fff);
            --accent-600: color-mix(in srgb, {{ $appSettings['secondary_color'] }} 85%, #000);
            @endif
            @if($appSettings['background_color'])
            @php
                $bgHex = $appSettings['background_color'];
                $bgR = hexdec(substr($bgHex, 1, 2));
                $bgG = hexdec(substr($bgHex, 3, 2));
                $bgB = hexdec(substr($bgHex, 5, 2));
            @endphp
            --surface-bg: {{ $bgHex }};
            --surface-card: rgba({{ $bgR }}, {{ $bgG }}, {{ $bgB }}, 0.7);
            --surface-card-hover: rgba({{ $bgR }}, {{ $bgG }}, {{ $bgB }}, 0.9);
            --sidebar-bg: linear-gradient(180deg, color-mix(in srgb, {{ $bgHex }} 95%, #000) 0%, {{ $bgHex }} 50%, color-mix(in srgb, {{ $bgHex }} 95%, #000) 100%);
            @endif
        }
    </style>
    @endif
</head>
<body class="min-h-screen antialiased">
    @yield('content')
</body>
</html>
