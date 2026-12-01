<x-layouts.app title="Kalender acara">
    <p class="form-heading">Jadwal Kreatipisan</p><h1 class="page-title">Kalender acara</h1>
    @if($errors->any())<div class="notice notice-error" role="alert">Pilih bulan kalender dengan format yang valid.</div>@endif
    <div class="calendar-heading"><a class="button button-secondary icon-circle" href="{{ route('calendar.index', ['month' => $previousMonth]) }}" aria-label="Bulan sebelumnya">‹</a><h2 class="section-title">{{ $month->locale('id')->translatedFormat('F Y') }}</h2><a class="button button-secondary icon-circle" href="{{ route('calendar.index', ['month' => $nextMonth]) }}" aria-label="Bulan berikutnya">›</a></div>
    <div class="calendar-scroll"><table class="calendar-grid"><caption class="sr-only">Kalender {{ $month->locale('id')->translatedFormat('F Y') }}</caption><thead><tr>@foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)<th class="calendar-weekday" scope="col">{{ $weekday }}</th>@endforeach</tr></thead><tbody>
        @foreach($days->chunk(7) as $week)<tr>@foreach($week as $day)
            @php($dayEvents = $eventsByDay->get($day->toDateString(), collect()))
            <td class="calendar-day {{ $day->month !== $month->month ? 'calendar-day-outside' : '' }} {{ $day->isToday() ? 'calendar-day-today' : '' }}">
                <time class="calendar-day-number" datetime="{{ $day->toDateString() }}" aria-label="{{ $day->locale('id')->translatedFormat('j F Y') }}">{{ $day->day }}</time>
                @foreach($dayEvents as $event)
                    <a class="calendar-event" href="{{ route('calendar.events.show', $event) }}"><span>{{ $event->event_name }}</span><x-ui.badge :status="['confirmed' => 'success', 'in_progress' => 'info', 'completed' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></a>
                    @foreach($event->schedules as $schedule)<p class="calendar-rundown"><time>{{ substr($schedule->start_time, 0, 5) }}</time> {{ $schedule->activity_name }}</p>@endforeach
                @endforeach
            </td>
        @endforeach</tr>@endforeach
    </tbody></table></div>
    @if($eventsByDay->isEmpty())<p class="surface calendar-empty">Belum ada acara terjadwal pada bulan ini.</p>@endif
</x-layouts.app>
