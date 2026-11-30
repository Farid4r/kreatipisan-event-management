<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventAssignment;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::with(['eventAssignment.event', 'eventAssignment.crewProfile.user'])->latest()->paginate(20);
        $progress = Task::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('management.tasks.index', compact('tasks', 'progress'));
    }

    public function store(Request $request, Event $event, EventAssignment $assignment): RedirectResponse
    {
        abort_unless($assignment->event_id === $event->id, 404);
        $assignment->tasks()->create($this->validatedTask($request));

        return back()->with('status', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Event $event, EventAssignment $assignment, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToAssignment($event, $assignment, $task);
        $task->update($this->validatedTask($request));

        return back()->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Event $event, EventAssignment $assignment, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToAssignment($event, $assignment, $task);
        if ($task->status !== 'pending') {
            throw ValidationException::withMessages(['task' => 'Hanya tugas berstatus pending yang dapat dihapus.']);
        }

        $task->delete();

        return back()->with('status', 'Tugas pending berhasil dihapus.');
    }

    private function validatedTask(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'deadline' => ['nullable', 'date'],
        ]);
    }

    private function ensureTaskBelongsToAssignment(Event $event, EventAssignment $assignment, Task $task): void
    {
        abort_unless($assignment->event_id === $event->id && $task->event_assignment_id === $assignment->id, 404);
    }
}
