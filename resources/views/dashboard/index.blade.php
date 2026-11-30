<x-layouts.app title="Dashboard">
    <p class="form-heading">Dashboard {{ ucfirst($role) }}</p>
    <h1 class="page-title">Ruang kerja Kreatipisan</h1>

    @if($role === 'admin')
        <div class="dashboard-stats">
            @foreach(['users' => 'Total pengguna', 'clients' => 'Total klien', 'events' => 'Total acara', 'services' => 'Total layanan', 'crew' => 'Total kru'] as $key => $label)
                <x-ui.card class="dashboard-stat"><span>{{ $label }}</span><strong>{{ number_format($counts[$key]) }}</strong></x-ui.card>
            @endforeach
        </div>
        <div class="dashboard-columns">
            <x-ui.card><h2 class="section-title">Statistik acara</h2><dl class="dashboard-list">
                @foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'rejected' => 'Ditolak', 'in_progress' => 'Berlangsung', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $status => $label)
                    <div><dt>{{ $label }}</dt><dd>{{ number_format($eventStats[$status]) }}</dd></div>
                @endforeach
            </dl><a class="management-link" href="{{ route('manage.events.index') }}">Lihat semua acara</a></x-ui.card>
            <x-ui.card><h2 class="section-title">Aktivitas acara terbaru</h2>
                @forelse($recentEvents as $event)<article class="dashboard-activity"><div><a class="management-link" href="{{ route('manage.events.show', $event) }}">{{ $event->event_name }}</a><p>{{ $event->client->user->name }} · {{ $event->updated_at->format('d M Y H:i') }}</p></div><x-ui.badge :status="['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'error', 'in_progress' => 'info', 'completed' => 'success', 'cancelled' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></article>
                @empty<p class="form-heading">Belum ada aktivitas acara.</p>@endforelse
            </x-ui.card>
        </div>
    @elseif($role === 'organizer')
        <div class="dashboard-stats">
            @foreach(['pending' => 'Pemesanan menunggu', 'confirmed' => 'Acara dikonfirmasi', 'upcoming' => 'Acara mendatang', 'ongoing' => 'Sedang berlangsung'] as $key => $label)
                <x-ui.card class="dashboard-stat"><span>{{ $label }}</span><strong>{{ number_format($counts[$key]) }}</strong></x-ui.card>
            @endforeach
        </div>
        <div class="dashboard-columns">
            <x-ui.card><h2 class="section-title">Progres tugas</h2><dl class="dashboard-list">
                @foreach(['pending' => 'Menunggu', 'in_progress' => 'Berlangsung', 'completed' => 'Selesai'] as $status => $label)<div><dt>{{ $label }}</dt><dd>{{ number_format($taskProgress[$status]) }}</dd></div>@endforeach
            </dl><a class="management-link" href="{{ route('manage.tasks.index') }}">Pantau tugas kru</a></x-ui.card>
            <x-ui.card><h2 class="section-title">Ringkasan pembayaran</h2><dl class="dashboard-list"><div><dt>Terverifikasi</dt><dd>Rp {{ number_format((float) $verifiedPaymentTotal, 0, ',', '.') }}</dd></div><div><dt>Menunggu verifikasi</dt><dd>Rp {{ number_format((float) $pendingPaymentTotal, 0, ',', '.') }}</dd></div></dl><a class="management-link" href="{{ route('manage.payments.index') }}">Buka pembayaran</a></x-ui.card>
        </div>
        <x-ui.card class="dashboard-section"><h2 class="section-title">Pemesanan terbaru</h2>
            @forelse($recentBookings as $event)<article class="dashboard-activity"><div><a class="management-link" href="{{ route('manage.events.show', $event) }}">{{ $event->event_name }}</a><p>{{ $event->client->user->name }} · {{ $event->created_at->format('d M Y') }}</p></div><x-ui.badge :status="['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'error', 'in_progress' => 'info', 'completed' => 'success', 'cancelled' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></article>
            @empty<p class="form-heading">Belum ada pemesanan.</p>@endforelse
            <a class="button button-secondary" href="{{ route('manage.bookings.index') }}">Lihat pemesanan masuk</a>
        </x-ui.card>
        <x-ui.card class="dashboard-section"><h2 class="section-title">Jadwal acara mendatang</h2>
            @forelse($upcomingSchedules as $schedule)<article class="dashboard-activity"><div><time>{{ $schedule->event->event_date->format('d M Y') }} · {{ substr($schedule->start_time, 0, 5) }}</time><p><a class="management-link" href="{{ route('manage.events.show', $schedule->event) }}">{{ $schedule->event->event_name }}</a> · {{ $schedule->activity_name }}</p></div></article>
            @empty<p class="form-heading">Belum ada rundown untuk acara mendatang.</p>@endforelse
        </x-ui.card>
    @elseif($role === 'crew')
        <div class="dashboard-stats">
            <x-ui.card class="dashboard-stat"><span>Acara ditugaskan</span><strong>{{ number_format($counts['assigned']) }}</strong></x-ui.card>
            <x-ui.card class="dashboard-stat"><span>Penugasan mendatang</span><strong>{{ number_format($counts['upcoming']) }}</strong></x-ui.card>
            @foreach(['pending' => 'Tugas menunggu', 'in_progress' => 'Tugas berlangsung', 'completed' => 'Tugas selesai'] as $key => $label)<x-ui.card class="dashboard-stat"><span>{{ $label }}</span><strong>{{ number_format($taskProgress[$key]) }}</strong></x-ui.card>@endforeach
        </div>
        <x-ui.card class="dashboard-section"><h2 class="section-title">Rundown hari ini</h2>
            @forelse($todaySchedules as $schedule)<article class="dashboard-activity"><div><time>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time><p><a class="management-link" href="{{ route('calendar.events.show', $schedule->event) }}">{{ $schedule->event->event_name }}</a> · {{ $schedule->activity_name }}</p></div><span>{{ $schedule->sequence }}</span></article>
            @empty<p class="form-heading">Tidak ada rundown untuk penugasan Anda hari ini.</p>@endforelse
            <a class="button button-secondary" href="{{ route('crew.schedule.index') }}">Lihat penugasan</a>
        </x-ui.card>
        <x-ui.card class="dashboard-section"><h2 class="section-title">Perubahan tugas terbaru</h2>
            @forelse($recentTasks as $task)<article class="dashboard-activity"><div><strong>{{ $task->title }}</strong><p>{{ $task->eventAssignment->event->event_name }} · {{ $task->updated_at->format('d M Y H:i') }}</p></div><x-ui.badge :status="['pending' => 'warning', 'in_progress' => 'info', 'completed' => 'success'][$task->status]">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-ui.badge></article>
            @empty<p class="form-heading">Belum ada pembaruan tugas.</p>@endforelse
        </x-ui.card>
    @else
        <div class="dashboard-stats">
            @foreach(['total' => 'Total pemesanan', 'pending' => 'Menunggu konfirmasi', 'confirmed' => 'Acara dikonfirmasi'] as $key => $label)<x-ui.card class="dashboard-stat"><span>{{ $label }}</span><strong>{{ number_format($counts[$key]) }}</strong></x-ui.card>@endforeach
        </div>
        <div class="dashboard-columns">
            <x-ui.card><h2 class="section-title">Acara mendatang</h2>
                @if($upcomingEvent)<p class="dashboard-feature-date">{{ $upcomingEvent->event_date->format('d M Y') }} · {{ substr($upcomingEvent->start_time, 0, 5) }}</p><h3>{{ $upcomingEvent->event_name }}</h3><p>{{ $upcomingEvent->venue }}</p><a class="button button-secondary" href="{{ route('bookings.show', $upcomingEvent) }}">Lihat detail acara</a>@if($upcomingEvent->schedules->isNotEmpty())<ol class="event-timeline">@foreach($upcomingEvent->schedules as $schedule)<li><time>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time><div><h3>{{ $schedule->activity_name }}</h3>@if($schedule->description)<p>{{ $schedule->description }}</p>@endif</div></li>@endforeach</ol>@endif
                @else<p class="form-heading">Belum ada acara mendatang.</p>@endif
            </x-ui.card>
            <x-ui.card><h2 class="section-title">Ringkasan pembayaran</h2><dl class="dashboard-list"><div><dt>Terverifikasi</dt><dd>Rp {{ number_format($verifiedPaymentCents / 100, 2, ',', '.') }}</dd></div><div><dt>Sisa tagihan</dt><dd>Rp {{ number_format($remainingBalanceCents / 100, 2, ',', '.') }}</dd></div></dl><a class="management-link" href="{{ route('bookings.index') }}">Lihat pesanan saya</a></x-ui.card>
        </div>
        <x-ui.card class="dashboard-section"><h2 class="section-title">Dokumentasi terbaru</h2>
            @forelse($latestDocumentation as $documentation)<article class="dashboard-activity"><div><a class="management-link" href="{{ route('documentations.file', $documentation) }}">{{ $documentation->title }}</a><p>{{ $documentation->event->event_name }} · {{ $documentation->created_at->format('d M Y') }}</p></div><span>{{ $documentation->file_type === 'photo' ? 'Foto' : 'Video' }}</span></article>
            @empty<p class="form-heading">Dokumentasi acara belum tersedia.</p>@endforelse
        </x-ui.card>
    @endif
</x-layouts.app>
