<x-layouts.app title="Dashboard">
    <p class="form-heading">Dashboard {{ ucfirst($role) }}</p>
    <h1 class="page-title">Ruang kerja Kreatipisan</h1>
    <x-ui.card><h2 class="section-title">Akun Anda</h2><p>Anda masuk sebagai {{ ucfirst($role) }}.</p></x-ui.card>
</x-layouts.app>
