<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Akun' }} · Kreatipisan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="app-shell">
        <x-layouts.sidebar />
        <div class="app-main">
            <x-layouts.topbar :title="$title ?? 'Akun'" />
            <main class="content">
                @if (auth()->user()->can('view dashboard') && !request()->routeIs('dashboard'))
                    <div style="margin-bottom: 16px;">
                        <a class="button button-secondary" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard" aria-hidden="true"></i><span>Dashboard</span></a>
                    </div>
                @elseif (auth()->user()->can('view dashboard'))
                    <a class="sr-only" href="{{ route('dashboard') }}">Dashboard</a>
                @endif
                @if (session('status'))
                    <div class="notice notice-success" role="status">{{ session('status') }}</div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
