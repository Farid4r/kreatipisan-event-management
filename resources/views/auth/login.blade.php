<x-layouts.guest title="Masuk">
    <main class="auth-layout">
        <section class="auth-aside" aria-labelledby="welcome-heading">
            <a class="auth-brand brand-lockup" href="{{ route('login') }}"><span class="brand-mark-pill"><img class="brand-mark" src="{{ asset('logo.svg') }}" alt=""></span><span>Kreatipisan</span></a>
            <div>
                <h1 id="welcome-heading">Acara tertata, hari terasa ringan.</h1>
                <p>Masuk untuk mengelola jadwal dan pekerjaan acara Anda.</p>
            </div>
            <p>Event Management &amp; Scheduling System</p>
        </section>
        <section class="auth-main" aria-labelledby="login-heading">
            <x-ui.card class="auth-card">
                <h2 class="page-title" id="login-heading">Selamat datang</h2>
                <p class="form-heading">Masuk ke akun Kreatipisan Anda.</p>
                @if ($errors->any())
                    <div class="notice notice-error" role="alert">Periksa kembali email dan kata sandi Anda.</div>
                @endif
                <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <x-ui.input name="email" label="Email" type="email" autocomplete="email" required autofocus />
                    <x-ui.input name="password" label="Kata sandi" type="password" autocomplete="current-password" required />
                    <p><a href="{{ route('register') }}">Buat akun klien</a></p>
                    <div class="form-actions">
                        <x-ui.button type="submit">Masuk</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </section>
    </main>
</x-layouts.guest>
