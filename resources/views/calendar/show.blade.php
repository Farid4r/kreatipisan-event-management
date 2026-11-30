<x-layouts.app title="Rundown acara">
    <p class="form-heading"><a class="management-link" href="{{ route('calendar.index') }}">Kalender acara</a></p><h1 class="page-title">{{ $event->event_name }}</h1>
    <section class="surface management-detail"><dl class="detail-list"><div><dt>Status</dt><dd><x-ui.badge :status="['confirmed' => 'success', 'in_progress' => 'info', 'completed' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></dd></div><div><dt>Tanggal</dt><dd>{{ $event->event_date->format('d M Y') }}</dd></div><div><dt>Waktu acara</dt><dd>{{ substr($event->start_time, 0, 5) }}–{{ substr($event->end_time, 0, 5) }}</dd></div><div><dt>Lokasi</dt><dd>{{ $event->venue }}<br>{{ $event->venue_address }}</dd></div></dl>
        <h2 class="section-title">Rundown acara</h2>
        @if($event->schedules->isEmpty())<p class="form-heading">Rundown belum tersedia.</p>@else<ol class="event-timeline">@foreach($event->schedules as $schedule)<li><time>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time><div><h3>{{ $schedule->activity_name }}</h3>@if($schedule->description)<p>{{ $schedule->description }}</p>@endif</div><span class="timeline-sequence">{{ $schedule->sequence }}</span></li>@endforeach</ol>@endif
        @can('view events')<a class="button button-secondary" href="{{ route('manage.events.show', $event) }}">Kelola acara</a>@endcan
    </section>
</x-layouts.app>
