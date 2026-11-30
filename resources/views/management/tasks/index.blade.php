<x-layouts.app title="Pemantauan tugas">
    <p class="form-heading">Operasional</p><h1 class="page-title">Pemantauan tugas kru</h1>
    <section class="task-progress" aria-label="Ringkasan progres tugas">
        @foreach(['pending' => 'Menunggu', 'in_progress' => 'Sedang dikerjakan', 'completed' => 'Selesai'] as $status => $label)
            <x-ui.card><p class="form-heading">{{ $label }}</p><strong class="task-count">{{ $progress[$status] ?? 0 }}</strong></x-ui.card>
        @endforeach
    </section>
    @if($tasks->isEmpty())<section class="surface empty-state"><h2 class="section-title">Belum ada tugas</h2><p>Tugas dari detail acara akan muncul di sini.</p></section>
    @else
        <div class="surface table-scroll task-monitor"><table class="management-table"><thead><tr><th>Tugas</th><th>Acara</th><th>Kru</th><th>Deadline</th><th>Progres</th></tr></thead><tbody>
            @foreach($tasks as $task)<tr><td><strong>{{ $task->title }}</strong>@if($task->description)<small>{{ $task->description }}</small>@endif</td><td><a class="management-link" href="{{ route('manage.events.show', $task->eventAssignment->event) }}">{{ $task->eventAssignment->event->event_name }}</a></td><td>{{ $task->eventAssignment->crewProfile->user->name }}</td><td>{{ $task->deadline?->format('d M Y H:i') ?? '—' }}</td><td><x-ui.badge :status="['pending' => 'warning', 'in_progress' => 'info', 'completed' => 'success'][$task->status]">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-ui.badge></td></tr>@endforeach
        </tbody></table></div><div class="pagination-links">{{ $tasks->links() }}</div>
    @endif
</x-layouts.app>
