<x-layouts.app title="Penugasan saya">
    <p class="form-heading">Ruang kerja kru</p><h1 class="page-title">Penugasan saya</h1>
    @if($assignments->isEmpty())<section class="surface empty-state"><h2 class="section-title">Belum ada jadwal penugasan</h2><p>Acara yang ditugaskan kepada Anda akan muncul di sini.</p></section>
    @else<div class="crew-assignment-list">@foreach($assignments as $assignment)
        <article class="surface crew-assignment-card"><div class="crew-assignment-heading"><div><p class="form-heading">{{ $assignment->event->event_date->format('d M Y') }} · {{ substr($assignment->event->start_time, 0, 5) }}–{{ substr($assignment->event->end_time, 0, 5) }}</p><h2 class="section-title">{{ $assignment->event->event_name }}</h2></div><x-ui.badge :status="['assigned' => 'warning', 'accepted' => 'success', 'declined' => 'error', 'completed' => 'neutral'][$assignment->status]">{{ ucfirst($assignment->status) }}</x-ui.badge></div>
            <dl class="detail-list"><div><dt>Posisi</dt><dd>{{ $assignment->position }}</dd></div><div><dt>Lokasi</dt><dd>{{ $assignment->event->venue }}</dd></div></dl>
            @if($assignment->event->schedules->isNotEmpty())<ol class="event-timeline">@foreach($assignment->event->schedules as $schedule)<li><time>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time><div><h3>{{ $schedule->activity_name }}</h3>@if($schedule->description)<p>{{ $schedule->description }}</p>@endif</div><span class="timeline-sequence">{{ $schedule->sequence }}</span></li>@endforeach</ol>@else<p class="form-heading">Rundown belum tersedia.</p>@endif
            <a class="button button-secondary" href="{{ route('calendar.events.show', $assignment->event) }}">Lihat detail jadwal</a>
            @can('upload documentations')<a class="button button-secondary" href="{{ route('crew.documentations.create', $assignment->event) }}">Unggah dokumentasi</a>@endcan
        </article>
    @endforeach</div>@endif
</x-layouts.app>
