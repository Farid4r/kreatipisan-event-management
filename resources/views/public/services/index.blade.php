<x-layouts.public title="Layanan">
    <section class="catalog-heading"><p class="public-kicker">Katalog Kreatipisan</p><h1 class="page-title">Layanan acara</h1><p class="public-lead">Pilih layanan yang sesuai dengan kebutuhan hari istimewa Anda.</p></section>
    @if ($services->isEmpty())
        <section class="public-empty"><h2 class="section-title">Belum ada layanan aktif</h2><p class="form-heading">Silakan kembali lagi atau tanyakan ketersediaan melalui tim Kreatipisan.</p><a class="button button-secondary" href="{{ route('home') }}">Kembali ke beranda</a></section>
    @else
        <section class="public-section service-grid" aria-label="Daftar layanan">
            @foreach ($services as $service)
                <a class="service-card" href="{{ route('services.show', $service) }}"><span class="service-index">{{ str_pad((string) $services->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</span><h2>{{ $service->name }}</h2><p>{{ $service->description }}</p><span class="service-price">Rp {{ number_format((float) $service->base_price, 0, ',', '.') }}</span><span class="service-more">Lihat detail <span aria-hidden="true">→</span></span></a>
            @endforeach
        </section>
        <div class="pagination">{{ $services->links() }}</div>
    @endif
</x-layouts.public>
