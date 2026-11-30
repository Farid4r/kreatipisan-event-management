<x-layouts.app title="Laporan">
    <p class="form-heading">Administrasi dan operasional</p>
    <h1 class="page-title">Laporan</h1>
    <nav class="report-tabs" aria-label="Jenis laporan">
        @foreach(['events' => 'Acara', 'bookings' => 'Pemesanan', 'payments' => 'Pembayaran'] as $key => $label)
            <a class="button {{ $type === $key ? '' : 'button-secondary' }}" href="{{ route('manage.reports.index', array_merge(request()->query(), ['report' => $key])) }}" @if($type === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <form class="surface report-filters" method="GET" action="{{ route('manage.reports.index') }}">
        <input type="hidden" name="report" value="{{ $type }}">
        <div class="field"><label class="field-label" for="date_from">Tanggal acara dari</label><input class="field-input" id="date_from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"></div>
        <div class="field"><label class="field-label" for="date_to">Tanggal acara sampai</label><input class="field-input" id="date_to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"></div>
        <div class="field"><label class="field-label" for="status">Status acara</label><select class="field-input" id="status" name="status"><option value="">Semua status</option>@foreach(App\Models\Event::STATUSES as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div>
        <div class="field"><label class="field-label" for="service_id">Layanan</label><select class="field-input" id="service_id" name="service_id"><option value="">Semua layanan</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected((string) ($filters['service_id'] ?? '') === (string) $service->id)>{{ $service->name }}</option>@endforeach</select></div>
        <div class="field"><label class="field-label" for="client_id">Klien</label><select class="field-input" id="client_id" name="client_id"><option value="">Semua klien</option>@foreach($clients as $client)<option value="{{ $client->id }}" @selected((string) ($filters['client_id'] ?? '') === (string) $client->id)>{{ $client->user->name }}</option>@endforeach</select></div>
        <div class="form-actions"><button class="button" type="submit">Terapkan filter</button><a class="button button-secondary" href="{{ route('manage.reports.index', ['report' => $type]) }}">Reset</a></div>
    </form>

    <div class="dashboard-stats report-summary">
        <x-ui.card class="dashboard-stat"><span>{{ $type === 'bookings' ? 'Pemesanan ditemukan' : 'Acara ditemukan' }}</span><strong>{{ number_format($events->total()) }}</strong></x-ui.card>
        <x-ui.card class="dashboard-stat"><span>Total pembayaran terverifikasi</span><strong>Rp {{ number_format((float) $verifiedPaymentTotal, 2, ',', '.') }}</strong></x-ui.card>
    </div>

    <x-ui.card class="dashboard-section">
        <h2 class="section-title">{{ ['events' => 'Laporan acara', 'bookings' => 'Laporan pemesanan', 'payments' => 'Pembayaran per acara'][$type] }}</h2>
        <div class="surface table-scroll"><table class="management-table"><thead><tr><th>Acara</th><th>Tanggal</th><th>Klien</th><th>Layanan</th><th>Status</th><th>Total layanan</th><th>Terverifikasi</th><th>Sisa tagihan</th></tr></thead><tbody>
            @forelse($events as $event)
                @php($serviceTotal = (float) ($event->service_total ?? 0))
                @php($paidTotal = (float) ($event->verified_payment_total ?? 0))
                <tr><td><a class="management-link" href="{{ route('manage.events.show', $event) }}">{{ $event->event_name }}</a></td><td>{{ $event->event_date->format('d M Y') }}</td><td>{{ $event->client->user->name }}</td><td>{{ $event->services->pluck('name')->join(', ') ?: '—' }}</td><td><x-ui.badge :status="['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'error', 'in_progress' => 'info', 'completed' => 'success', 'cancelled' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></td><td>Rp {{ number_format($serviceTotal, 2, ',', '.') }}</td><td>Rp {{ number_format($paidTotal, 2, ',', '.') }}</td><td>Rp {{ number_format($serviceTotal - $paidTotal, 2, ',', '.') }}</td></tr>
            @empty<tr><td colspan="8">Tidak ada data untuk filter ini.</td></tr>@endforelse
        </tbody></table></div>
        {{ $events->links() }}
    </x-ui.card>
</x-layouts.app>
