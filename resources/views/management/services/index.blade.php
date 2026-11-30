<x-layouts.app title="Layanan">
    <div class="profile-heading">
        <div><p class="form-heading">Katalog operasional</p><h1 class="page-title">Layanan</h1></div>
        @can('create services')<a class="button" href="{{ route('manage.services.create') }}">Tambah layanan</a>@endcan
    </div>
    <form class="management-filters" method="GET" action="{{ route('manage.services.index') }}">
        <x-ui.input name="search" label="Cari layanan" :value="request('search')" placeholder="Nama layanan" />
        <div class="field"><label class="field-label" for="status">Status</label><select class="field-input" id="status" name="status"><option value="">Semua status</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option></select></div>
        <button class="button button-secondary" type="submit">Terapkan</button>
    </form>
    @if($services->isEmpty())
        <section class="surface empty-state"><h2 class="section-title">Belum ada layanan</h2><p>Tambahkan layanan untuk mengelola katalog Kreatipisan.</p></section>
    @else
        <div class="surface table-scroll"><table class="management-table"><thead><tr><th>Nama</th><th>Harga dasar</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>
            @foreach($services as $service)<tr><td><a class="management-link" href="{{ route('manage.services.show', $service) }}">{{ $service->name }}</a><small>{{ $service->slug }}</small></td><td>Rp {{ number_format((float) $service->base_price, 0, ',', '.') }}</td><td><x-ui.badge :status="$service->is_active ? 'success' : 'warning'">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge></td><td class="table-actions"><a class="text-link" href="{{ route('manage.services.show', $service) }}">Detail</a></td></tr>@endforeach
        </tbody></table></div>
        <div class="pagination-links">{{ $services->links() }}</div>
    @endif
</x-layouts.app>
