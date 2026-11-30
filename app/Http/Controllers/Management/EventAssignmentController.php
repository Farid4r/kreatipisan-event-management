<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\CrewProfile;
use App\Models\Event;
use App\Models\EventAssignment;
use App\Notifications\CrewAssignmentChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EventAssignmentController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'crew_profile_id' => ['required', 'integer', 'exists:crew_profiles,id', Rule::unique('event_assignments', 'crew_profile_id')->where('event_id', $event->id)],
            'position' => ['required', 'string', 'max:255'],
        ]);
        $this->ensureAssignableEvent($event);

        DB::transaction(function () use ($event, $data) {
            $crew = CrewProfile::with('user')->whereKey($data['crew_profile_id'])->lockForUpdate()->firstOrFail();
            if (! $crew->user->hasRole('crew')) {
                throw ValidationException::withMessages(['crew_profile_id' => 'Pilih profil dengan akun kru aktif.']);
            }
            if ($event->assignments()->where('crew_profile_id', $crew->id)->exists()) {
                throw ValidationException::withMessages(['crew_profile_id' => 'Kru ini sudah ditugaskan pada acara tersebut.']);
            }
            if ($this->hasScheduleConflict($crew, $event)) {
                throw ValidationException::withMessages(['crew_profile_id' => 'Kru memiliki acara lain pada waktu yang bertumpang tindih.']);
            }

            $event->assignments()->create([
                'crew_profile_id' => $crew->id,
                'position' => $data['position'],
                'status' => 'assigned',
            ]);
            $crew->user->notify(new CrewAssignmentChanged($event, 'assigned', 'Anda mendapat penugasan untuk acara ini.'));
        });

        return back()->with('status', 'Kru berhasil ditugaskan dan menerima notifikasi.');
    }

    public function update(Request $request, Event $event, EventAssignment $assignment): RedirectResponse
    {
        abort_unless($assignment->event_id === $event->id, 404);
        $data = $request->validate(['status' => ['required', Rule::in(EventAssignment::STATUSES)]]);

        DB::transaction(function () use ($event, $assignment, $data) {
            $crew = CrewProfile::with('user')->whereKey($assignment->crew_profile_id)->lockForUpdate()->firstOrFail();
            if (in_array($data['status'], ['assigned', 'accepted'], true) && ! in_array($event->status, ['confirmed', 'in_progress'], true)) {
                throw ValidationException::withMessages(['status' => 'Penugasan aktif hanya dapat digunakan pada acara terkonfirmasi atau sedang berjalan.']);
            }
            if (in_array($data['status'], ['assigned', 'accepted'], true) && $this->hasScheduleConflict($crew, $event, $assignment->id)) {
                throw ValidationException::withMessages(['status' => 'Kru memiliki acara lain pada waktu yang bertumpang tindih.']);
            }

            $assignment->update($data);
            if ($assignment->wasChanged('status')) {
                $crew->user->notify(new CrewAssignmentChanged($event, $data['status'], 'Status penugasan Anda telah diperbarui.'));
            }
        });

        return back()->with('status', 'Status penugasan berhasil diperbarui.');
    }

    private function ensureAssignableEvent(Event $event): void
    {
        if (! in_array($event->status, ['confirmed', 'in_progress'], true)) {
            throw ValidationException::withMessages(['event' => 'Kru hanya dapat ditugaskan pada acara terkonfirmasi atau sedang berjalan.']);
        }
    }

    private function hasScheduleConflict(CrewProfile $crew, Event $event, ?int $exceptAssignmentId = null): bool
    {
        return EventAssignment::query()->where('crew_profile_id', $crew->id)
            ->whereIn('status', ['assigned', 'accepted'])
            ->when($exceptAssignmentId, fn ($query) => $query->where('id', '!=', $exceptAssignmentId))
            ->whereHas('event', fn ($query) => $query->whereIn('status', ['confirmed', 'in_progress'])
                ->whereDate('event_date', $event->event_date->toDateString())
                ->where('start_time', '<', $event->end_time)
                ->where('end_time', '>', $event->start_time))
            ->exists();
    }
}
