<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CrewScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $crew = $request->user()->crewProfile;
        abort_unless($crew, 403);
        $assignments = $crew->assignments()->with(['event.schedules'])
            ->whereIn('status', ['assigned', 'accepted', 'completed'])
            ->whereHas('event', fn ($query) => $query->whereIn('status', ['confirmed', 'in_progress', 'completed']))
            ->get()
            ->sortBy(fn ($assignment) => $assignment->event->event_date->toDateString().' '.$assignment->event->start_time)
            ->values();

        return view('crew.schedule.index', compact('assignments'));
    }
}
