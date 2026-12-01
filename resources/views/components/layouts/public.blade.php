<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Kreatipisan' }} · Event Management</title>
    <meta name="description" content="Kelola layanan dan persiapan acara bersama Kreatipisan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="public-header" x-data="{ open: false }">
        <a class="public-brand brand-lockup" href="{{ route('home') }}"><span class="brand-mark-pill"><img class="brand-mark" src="{{ asset('logo.svg') }}" alt=""></span><span>Kreatipisan</span></a>
        <button class="button button-secondary icon-circle public-menu-toggle" type="button" aria-label="Buka navigasi" :aria-expanded="open" @click="open = !open"><i data-lucide="menu" aria-hidden="true"></i></button>
        <nav class="public-nav" :data-open="open" aria-label="Navigasi utama">
            <a href="{{ route('services.index') }}">Layanan</a>
            @auth
                @role('client')<a class="button" href="{{ route('bookings.create') }}">Mulai pemesanan</a>@else<a href="{{ route('dashboard') }}">Dashboard</a>@endrole
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar klien</a>
                <a class="button" href="{{ route('bookings.create') }}">Masuk &amp; pesan</a>
            @endauth
        </nav>
    </header>
    <main>{{ $slot }}</main>
    <footer class="public-footer"><a class="public-brand brand-lockup" href="{{ route('home') }}"><span class="brand-mark-pill"><img class="brand-mark" src="{{ asset('logo.svg') }}" alt=""></span><span>Kreatipisan</span></a><span>Event Management &amp; Scheduling System</span></footer>
</body>
</html>
