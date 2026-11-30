<x-layouts.public title="Kelola acara">
    <section class="public-hero">
        <div class="public-hero-copy">
            <p class="public-kicker">Kreatipisan Event Management</p>
            <h1 class="public-title">Hari istimewa, persiapan lebih terarah.</h1>
            <p class="public-lead">Temukan layanan wedding organizer dan dokumentasi, lalu mulai susun kebutuhan acara Anda.</p>
            <div class="public-actions">
                <a class="button" href="{{ auth()->check() && !auth()->user()->hasRole('client') ? route('dashboard') : route('bookings.create') }}">{{ auth()->check() && !auth()->user()->hasRole('client') ? 'Ke dashboard' : 'Masuk dan pesan' }}</a>
                <a class="button button-secondary" href="{{ route('services.index') }}">Lihat layanan</a>
            </div>
        </div>
        <div class="hero-note"><span class="hero-rule"></span><p>Wedding organizer<br>Photography<br>Videography<br>Wedding content creator</p></div>
    </section>

    <section class="public-section" aria-labelledby="services-heading">
        <div class="section-intro"><div><p class="public-kicker">Layanan</p><h2 id="services-heading" class="section-title">Pilih dukungan untuk acara Anda</h2></div><a class="text-link" href="{{ route('services.index') }}">Semua layanan <span aria-hidden="true">→</span></a></div>
        @if ($services->isEmpty())
            <x-ui.card><h3 class="section-title">Katalog sedang disiapkan</h3><p class="form-heading">Hubungi tim Kreatipisan untuk menanyakan ketersediaan layanan.</p></x-ui.card>
        @else
            <div class="service-grid">
                @foreach ($services as $service)
                    <a class="service-card" href="{{ route('services.show', $service) }}"><span class="service-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $service->name }}</h3><p>{{ $service->description ?: 'Lihat detail layanan dan informasi pemesanan.' }}</p><span class="service-more">Lihat detail <span aria-hidden="true">→</span></span></a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="public-cta"><div><p class="public-kicker">Langkah berikutnya</p><h2 class="section-title">Mulai rencanakan acara Anda</h2></div>@guest<a class="button button-warm" href="{{ route('register') }}">Buat akun klien</a>@else<a class="button button-warm" href="{{ auth()->user()->hasRole('client') ? route('bookings.create') : route('dashboard') }}">{{ auth()->user()->hasRole('client') ? 'Buat pemesanan' : 'Ke dashboard' }}</a>@endguest</section>
</x-layouts.public>
