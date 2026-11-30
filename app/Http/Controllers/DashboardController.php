<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\PaymentRecord;
use App\Models\Service;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request, string $role): View
    {
        abort_unless($request->user()->hasRole($role), 403);

        return match ($role) {
            'admin' => $this->admin(),
            'organizer' => $this->organizer(),
            'crew' => $this->crew($request),
            'client' => $this->client($request),
            default => abort(404),
        };
    }

    private function admin(): View
    {
        $counts = [
            'users' => User::count(),
            'clients' => Client::count(),
            'events' => Event::count(),
            'services' => Service::count(),
            'crew' => CrewProfile::count(),
        ];
        $eventStats = array_merge(array_fill_keys(Event::STATUSES, 0), Event::query()
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all());
        $recentEvents = Event::with('client.user')->latest('updated_at')->limit(6)->get();

        return view('dashboard.index', ['role' => 'admin', ...compact('counts', 'eventStats', 'recentEvents')]);
    }

    private function organizer(): View
    {
        $today = now()->toDateString();
        $time = now()->format('H:i:s');
        $counts = [
            'pending' => Event::where('status', 'pending')->count(),
            'confirmed' => Event::where('status', 'confirmed')->count(),
            'upcoming' => Event::where('status', 'confirmed')->where(fn ($query) => $query->whereDate('event_date', '>', $today)
                ->orWhere(fn ($sameDay) => $sameDay->whereDate('event_date', $today)->where('start_time', '>=', $time)))->count(),
            'ongoing' => Event::where('status', 'in_progress')->count(),
        ];
        $taskProgress = array_merge(array_fill_keys(Task::STATUSES, 0), Task::query()
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all());
        $verifiedPaymentTotal = PaymentRecord::where('status', 'verified')->sum('amount');
        $pendingPaymentTotal = PaymentRecord::where('status', 'pending')->sum('amount');
        $recentBookings = Event::with('client.user')->latest()->limit(6)->get();
        $upcomingSchedules = EventSchedule::query()->select('event_schedules.*')
            ->join('events', 'events.id', '=', 'event_schedules.event_id')
            ->whereIn('events.status', ['confirmed', 'in_progress'])->where(fn ($query) => $query->whereDate('events.event_date', '>', $today)
            ->orWhere(fn ($sameDay) => $sameDay->whereDate('events.event_date', $today)->where('events.start_time', '>=', $time)))
            ->with('event')->orderBy('events.event_date')->orderBy('event_schedules.start_time')->limit(6)->get();

        return view('dashboard.index', ['role' => 'organizer', ...compact('counts', 'taskProgress', 'verifiedPaymentTotal', 'pendingPaymentTotal', 'recentBookings', 'upcomingSchedules')]);
    }

    private function crew(Request $request): View
    {
        $crew = $request->user()->crewProfile;
        if (! $crew) {
            return view('dashboard.index', [
                'role' => 'crew',
                'counts' => ['assigned' => 0, 'upcoming' => 0],
                'taskProgress' => array_fill_keys(Task::STATUSES, 0),
                'todaySchedules' => collect(),
                'recentTasks' => collect(),
            ]);
        }
        $activeAssignments = $crew->assignments()->whereIn('status', ['assigned', 'accepted', 'completed'])
            ->whereHas('event', fn ($query) => $query->whereIn('status', ['confirmed', 'in_progress', 'completed']))
            ->with('event.schedules')->get();
        $tasks = Task::whereHas('eventAssignment', fn ($query) => $query->where('crew_profile_id', $crew->id));
        $taskProgress = array_merge(array_fill_keys(Task::STATUSES, 0), (clone $tasks)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all());
        $recentTasks = (clone $tasks)->with('eventAssignment.event')->latest('updated_at')->limit(5)->get();
        $today = now()->toDateString();
        $time = now()->format('H:i:s');
        $upcomingAssignments = $crew->assignments()->whereIn('status', ['assigned', 'accepted'])
            ->whereHas('event', fn ($query) => $query->whereIn('status', ['confirmed', 'in_progress'])->where(fn ($future) => $future->whereDate('event_date', '>', $today)
                ->orWhere(fn ($sameDay) => $sameDay->whereDate('event_date', $today)->where('start_time', '>=', $time))))->count();
        $todaySchedules = EventSchedule::with('event')->whereHas('event', fn ($query) => $query
            ->whereDate('event_date', $today)->whereIn('status', ['confirmed', 'in_progress'])
            ->whereHas('assignments', fn ($assignments) => $assignments->where('crew_profile_id', $crew->id)->whereIn('status', ['assigned', 'accepted'])))
            ->orderBy('start_time')->get();

        return view('dashboard.index', [
            'role' => 'crew',
            'counts' => ['assigned' => $activeAssignments->count(), 'upcoming' => $upcomingAssignments],
            'taskProgress' => $taskProgress,
            'recentTasks' => $recentTasks,
            'todaySchedules' => $todaySchedules,
        ]);
    }

    private function client(Request $request): View
    {
        $client = $request->user()->client;
        if (! $client) {
            return view('dashboard.index', [
                'role' => 'client',
                'counts' => ['total' => 0, 'pending' => 0, 'confirmed' => 0],
                'upcomingEvent' => null,
                'verifiedPaymentCents' => 0,
                'remainingBalanceCents' => 0,
                'latestDocumentation' => collect(),
            ]);
        }
        $events = $client->events()->with(['services', 'paymentRecords'])->get();
        $today = now()->toDateString();
        $time = now()->format('H:i:s');
        $upcomingEvent = $client->events()->with(['services', 'schedules'])->whereIn('status', ['confirmed', 'in_progress'])
            ->where(fn ($query) => $query->whereDate('event_date', '>', $today)
                ->orWhere(fn ($sameDay) => $sameDay->whereDate('event_date', $today)->where('start_time', '>=', $time)))
            ->orderBy('event_date')->orderBy('start_time')->first();
        $verifiedPaymentCents = $events->sum(fn (Event $event) => $event->verifiedPaymentTotalCents());
        $remainingBalanceCents = $events->sum(fn (Event $event) => $event->remainingBalanceCents());
        $counts = [
            'total' => $events->count(),
            'pending' => $events->where('status', 'pending')->count(),
            'confirmed' => $events->where('status', 'confirmed')->count(),
        ];
        $latestDocumentation = Documentation::with('event')->whereHas('event', fn ($query) => $query->where('client_id', $client->id))
            ->latest()->limit(5)->get();

        return view('dashboard.index', ['role' => 'client', ...compact('counts', 'upcomingEvent', 'verifiedPaymentCents', 'remainingBalanceCents', 'latestDocumentation')]);
    }
}
