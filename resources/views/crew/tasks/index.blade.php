<x-layouts.app title="Tugas saya">
    <p class="form-heading">Ruang kerja kru</p><h1 class="page-title">Tugas saya</h1>
    @if($tasks->isEmpty())<section class="surface empty-state"><h2 class="section-title">Belum ada tugas</h2><p>Tugas dari EO akan muncul di sini.</p></section>
    @else
        <div class="crew-assignment-list">@foreach($tasks as $task)
            <article class="surface crew-assignment-card">
                <div class="crew-assignment-heading"><div><p class="form-heading">{{ $task->eventAssignment->event->event_date->format('d M Y') }} · {{ $task->eventAssignment->event->venue }}</p><h2 class="section-title">{{ $task->title }}</h2></div><x-ui.badge :status="['pending' => 'warning', 'in_progress' => 'info', 'completed' => 'success'][$task->status]">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-ui.badge></div>
                <p>{{ $task->description ?: 'Tanpa deskripsi.' }}</p><p class="form-heading">Acara: {{ $task->eventAssignment->event->event_name }} · Deadline: {{ $task->deadline?->format('d M Y H:i') ?? 'Belum ditentukan' }}</p>
                <form class="assignment-status-form" method="POST" action="{{ route('crew.tasks.update', $task) }}">@csrf @method('PATCH')<div class="field"><label class="field-label" for="task_status_{{ $task->id }}">Status tugas</label><select class="field-input" id="task_status_{{ $task->id }}" name="status">@foreach(\App\Models\Task::STATUSES as $status)<option value="{{ $status }}" @selected($task->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div><button class="button button-secondary" type="submit">Perbarui status</button></form>
            </article>
        @endforeach</div><div class="pagination-links">{{ $tasks->links() }}</div>
    @endif
</x-layouts.app>
