<x-layouts.public :title="$service->name">
    <article class="service-detail">
        <a class="text-link" href="{{ route('services.index') }}">← Semua layanan</a>
        <p class="public-kicker">Layanan Kreatipisan</p>
        <h1 class="public-title">{{ $service->name }}</h1>
        <p class="public-lead">{{ $service->description }}</p>
        <p class="service-detail-price">Rp {{ number_format((float) $service->base_price, 0, ',', '.') }}</p>
        <a class="button" href="{{ auth()->check() && !auth()->user()->hasRole('client') ? route('dashboard') : route('bookings.create', ['services' => [$service->id]]) }}">{{ auth()->check() && !auth()->user()->hasRole('client') ? 'Kembali ke dashboard' : 'Masuk dan pesan' }}</a>
    </article>
</x-layouts.public>
