<x-layouts.app title="Pesanan saya">
    <div class="profile-heading"><div><p class="form-heading">Akun klien</p><h1 class="page-title">Pesanan saya</h1></div><a class="button" href="{{ route('bookings.create') }}">Buat pemesanan</a></div>
    @if($events->isEmpty())
        <section class="surface empty-state"><h2 class="section-title">Belum ada pemesanan</h2><p>Pilih layanan dan isi detail acara untuk memulai.</p><a class="button" href="{{ route('bookings.create') }}">Pilih layanan</a></section>
    @else
        <div class="surface table-scroll"><table class="management-table"><thead><tr><th>Acara</th><th>Tanggal</th><th>Layanan</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>
            @foreach($events as $event)
                <tr><td>{{ $event->event_name }}</td><td>{{ $event->event_date->format('d M Y') }}</td><td>{{ $event->services->pluck('name')->join(', ') }}</td><td><x-ui.badge :status="['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'error', 'in_progress' => 'info', 'completed' => 'success', 'cancelled' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></td><td><a class="text-link" href="{{ route('bookings.show', $event) }}">Detail</a></td></tr>
            @endforeach
        </tbody></table></div>
        <div class="pagination-links">{{ $events->links() }}</div>
    @endif
</x-layouts.app>
