<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CrewTaskController extends Controller
{
    public function index(Request $request): View
    {
        $crew = $request->user()->crewProfile;
        abort_unless($crew, 403);
        $tasks = Task::with(['eventAssignment.event', 'eventAssignment.crewProfile'])
            ->whereHas('eventAssignment', fn ($query) => $query->where('crew_profile_id', $crew->id))
            ->latest()->paginate(20);

        return view('crew.tasks.index', compact('tasks'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $crew = $request->user()->crewProfile;
        abort_unless($crew && $task->eventAssignment()->where('crew_profile_id', $crew->id)->exists(), 404);
        $data = $request->validate(['status' => ['required', Rule::in(Task::STATUSES)]]);
        $task->update($data);

        return back()->with('status', 'Status tugas berhasil diperbarui.');
    }
}
