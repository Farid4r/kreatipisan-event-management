<x-layouts.app title="Profil">
    <header class="profile-heading">
        <div>
            <p class="form-heading">Akun Anda</p>
            <h1 class="page-title">Profil</h1>
        </div>
    </header>

    <x-ui.card>
        <h2 class="section-title">Informasi dasar</h2>
        <p class="form-heading">Perbarui nama dan email yang digunakan untuk masuk.</p>
        <form class="auth-form" method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <x-ui.input name="name" label="Nama" :value="$user->name" autocomplete="name" required />
            <x-ui.input name="email" label="Email" type="email" :value="$user->email" autocomplete="email" required />
            <div class="form-actions"><x-ui.button type="submit">Simpan perubahan</x-ui.button></div>
        </form>
    </x-ui.card>
</x-layouts.app>
