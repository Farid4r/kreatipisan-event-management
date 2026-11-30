<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSchedule;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    private const CALENDAR_STATUSES = ['confirmed', 'in_progress', 'completed'];

    public function calendar(Request $request): View
    {
        $data = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = CarbonImmutable::createFromFormat('!Y-m', $data['month'] ?? now()->format('Y-m'));
        $user = $request->user();
        $events = Event::query()->with('schedules')
            ->whereIn('status', self::CALENDAR_STATUSES)
            ->whereBetween('event_date', [$month->startOfMonth()->toDateString(), $month->endOfMonth()->toDateString()])
            ->when($user->can('view schedules'), fn ($query) => $query)
            ->when(! $user->can('view schedules') && $user->can('view assigned schedules'), fn ($query) => $query->whereHas('assignments', fn ($assignments) => $assignments->where('crew_profile_id', $user->crewProfile?->id ?? 0)->whereIn('status', ['assigned', 'accepted'])))
            ->when(! $user->can('view schedules') && ! $user->can('view assigned schedules'), fn ($query) => $query->where('status', 'confirmed')->where('client_id', $user->client?->id ?? 0))
            ->orderBy('event_date')->orderBy('start_time')->get();

        $days = collect();
        $day = $month->startOfMonth()->startOfWeek(CarbonImmutable::MONDAY);
        $lastDay = $month->endOfMonth()->endOfWeek(CarbonImmutable::MONDAY);
        while ($day <= $lastDay) {
            $days->push($day);
            $day = $day->addDay();
        }

        $eventsByDay = $events->groupBy(fn (Event $event) => $event->event_date->toDateString());
        $previousMonth = $month->subMonth()->format('Y-m');
        $nextMonth = $month->addMonth()->format('Y-m');

        return view('calendar.index', compact('month', 'days', 'eventsByDay', 'previousMonth', 'nextMonth'));
    }

    public function show(Request $request, Event $event): View
    {
        abort_unless($this->canView($request, $event), 404);
        $event->load('schedules');

        return view('calendar.show', compact('event'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validatedSchedule($request);
        $event->schedules()->create($data);

        return back()->with('status', 'Rundown berhasil ditambahkan.');
    }

    public function update(Request $request, Event $event, EventSchedule $schedule): RedirectResponse
    {
        $this->ensureScheduleBelongsToEvent($event, $schedule);
        $schedule->update($this->validatedSchedule($request));

        return back()->with('status', 'Rundown berhasil diperbarui.');
    }

    public function destroy(Event $event, EventSchedule $schedule): RedirectResponse
    {
        $this->ensureScheduleBelongsToEvent($event, $schedule);
        $schedule->delete();

        return back()->with('status', 'Rundown berhasil dihapus.');
    }

    private function validatedSchedule(Request $request): array
    {
        return $request->validate([
            'activity_name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sequence' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function ensureScheduleBelongsToEvent(Event $event, EventSchedule $schedule): void
    {
        abort_unless($schedule->event_id === $event->id, 404);
    }

    private function canView(Request $request, Event $event): bool
    {
        if ($request->user()->can('view schedules')) {
            return in_array($event->status, self::CALENDAR_STATUSES, true);
        }

        if ($request->user()->can('view assigned schedules')) {
            return in_array($event->status, self::CALENDAR_STATUSES, true)
                && $event->assignments()->where('crew_profile_id', $request->user()->crewProfile?->id ?? 0)->whereIn('status', ['assigned', 'accepted', 'completed'])->exists();
        }

        return $request->user()->can('view own schedules')
            && $event->status === 'confirmed'
            && $event->client_id === $request->user()->client?->id;
    }
}
