<x-layouts.app title="Detail layanan">
    <p class="form-heading">Katalog operasional</p><h1 class="page-title">{{ $service->name }}</h1>
    <section class="surface management-detail"><x-ui.badge :status="$service->is_active ? 'success' : 'warning'">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge><dl class="detail-list"><div><dt>Slug</dt><dd>{{ $service->slug }}</dd></div><div><dt>Harga dasar</dt><dd>Rp {{ number_format((float) $service->base_price, 0, ',', '.') }}</dd></div><div><dt>Dipakai pada acara</dt><dd>{{ $service->events_count }}</dd></div><div><dt>Deskripsi</dt><dd>{{ $service->description ?: 'Belum ada deskripsi.' }}</dd></div></dl>
        <div class="form-actions">@can('edit services')<a class="button" href="{{ route('manage.services.edit', $service) }}">Ubah layanan</a>@endcan <a class="button button-secondary" href="{{ route('manage.services.index') }}">Kembali ke daftar</a>
        @can('delete services')<form method="POST" action="{{ route('manage.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini? Jika memiliki riwayat acara, layanan akan dinonaktifkan.');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Hapus atau nonaktifkan</button></form>@endcan</div>
    </section>
</x-layouts.app>
