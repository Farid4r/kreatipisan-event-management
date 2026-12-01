<x-layouts.guest title="Daftar klien">
    <main class="auth-layout">
        <section class="auth-aside"><a class="auth-brand brand-lockup" href="{{ route('login') }}"><span class="brand-mark-pill"><img class="brand-mark" src="{{ asset('logo.svg') }}" alt=""></span><span>Kreatipisan</span></a><div><h1>Buat akun klien</h1><p>Daftarkan akun untuk memulai pengelolaan acara Anda.</p></div><p>Event Management &amp; Scheduling System</p></section>
        <section class="auth-main"><x-ui.card class="auth-card"><h2 class="page-title">Daftar</h2><form class="auth-form" method="POST" action="{{ route('register.store') }}">@csrf
            <x-ui.input name="name" label="Nama" autocomplete="name" required />
            <x-ui.input name="email" label="Email" type="email" autocomplete="email" required />
            <x-ui.input name="phone" label="Nomor telepon" type="tel" autocomplete="tel" required />
            <x-ui.input name="password" label="Kata sandi" type="password" autocomplete="new-password" required />
            <x-ui.input name="password_confirmation" label="Konfirmasi kata sandi" type="password" autocomplete="new-password" required />
            <x-ui.button type="submit">Buat akun klien</x-ui.button>
        </form></x-ui.card></section>
    </main>
</x-layouts.guest>
