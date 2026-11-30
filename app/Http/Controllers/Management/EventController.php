<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Event;
use App\Models\Service;
use App\Notifications\BookingStatusChanged;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = $this->filteredEvents($request)->paginate(10)->withQueryString();
        $statuses = Event::STATUSES;

        return view('management.events.index', compact('events', 'statuses'));
    }

    public function bookings(Request $request): View
    {
        $events = $this->filteredEvents($request)->where('status', 'pending')->paginate(10)->withQueryString();

        return view('management.bookings.index', compact('events'));
    }

    public function create(): View
    {
        $event = new Event;
        $clients = Client::with('user')->orderBy('id')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $servicePrices = $services->mapWithKeys(fn (Service $service) => [$service->id => (float) $service->base_price]);

        return view('management.events.form', compact('event', 'clients', 'services', 'servicePrices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedEvent($request);
        $services = Service::query()->where('is_active', true)->whereKey($data['services'])->get();
        $event = DB::transaction(function () use ($data, $services) {
            $event = Event::create(collect($data)->except('services')->all());
            $event->syncServicesWithPriceSnapshots($services);

            return $event;
        });

        return redirect()->route('manage.events.show', $event)->with('status', 'Acara berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $event->load(['client.user', 'services', 'schedules', 'assignments.crewProfile.user', 'assignments.tasks', 'documentations']);
        if (auth()->user()->can('view payments')) {
            $event->load('paymentRecords.recorder');
            $verifiedPaymentCents = $event->verifiedPaymentTotalCents();
            $remainingBalanceCents = $event->remainingBalanceCents();
        }
        $availableCrew = CrewProfile::query()->with('user')->whereHas('user', fn ($query) => $query->role('crew'))
            ->whereDoesntHave('assignments', fn ($query) => $query->where('event_id', $event->id))
            ->orderBy('id')->get();
        $total = $event->services->sum(fn (Service $service) => (float) $service->pivot->agreed_price);

        return view('management.events.show', compact('event', 'total', 'verifiedPaymentCents', 'remainingBalanceCents', 'availableCrew'));
    }

    public function booking(Event $event): View
    {
        $event->load(['client.user', 'services']);
        $total = $event->services->sum(fn (Service $service) => (float) $service->pivot->agreed_price);

        return view('management.bookings.show', compact('event', 'total'));
    }

    public function edit(Event $event): View
    {
        $event->load('services');
        $selectedIds = $event->services->modelKeys();
        $clients = Client::with('user')->orderBy('id')->get();
        $services = Service::query()->where('is_active', true)->orWhereIn('id', $selectedIds)->orderBy('name')->get();
        $currentPrices = $event->services->mapWithKeys(fn (Service $service) => [$service->id => (float) $service->pivot->agreed_price]);
        $servicePrices = $services->mapWithKeys(fn (Service $service) => [$service->id => $currentPrices[$service->id] ?? (float) $service->base_price]);

        return view('management.events.form', compact('event', 'clients', 'services', 'servicePrices'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validatedEvent($request, $event);
        $services = Service::query()->whereKey($data['services'])->get();

        DB::transaction(function () use ($event, $data, $services) {
            $event->update(collect($data)->except('services')->all());
            $event->syncServicesWithPriceSnapshots($services);
        });

        return redirect()->route('manage.events.show', $event)->with('status', 'Acara berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->status !== 'pending' || $event->schedules()->exists() || $event->assignments()->exists()
            || $event->paymentRecords()->exists() || $event->documentations()->exists()) {
            return back()->withErrors(['event' => 'Acara dengan status selain pending atau yang memiliki aktivitas operasional tidak dapat dihapus.']);
        }

        DB::transaction(function () use ($event) {
            $event->client->user->notifications()->where('data->event_id', $event->id)->delete();
            $event->services()->detach();
            $event->delete();
        });

        return redirect()->route('manage.events.index')->with('status', 'Pemesanan pending berhasil dihapus.');
    }

    public function confirm(Event $event): RedirectResponse
    {
        return $this->changeStatus($event, 'confirmed');
    }

    public function reject(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:2000']]);

        return $this->changeStatus($event, 'rejected', $data['rejection_reason']);
    }

    public function transition(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Event::STATUSES)],
            'rejection_reason' => ['required_if:status,rejected', 'nullable', 'string', 'max:2000'],
        ]);

        return $this->changeStatus($event, $data['status'], $data['rejection_reason'] ?? null);
    }

    private function changeStatus(Event $event, string $status, ?string $reason = null): RedirectResponse
    {
        if (! $event->canTransitionTo($status)) {
            throw ValidationException::withMessages(['status' => 'Perubahan status acara ini tidak diizinkan.']);
        }

        $messages = [
            'confirmed' => 'Pemesanan Anda telah dikonfirmasi oleh Kreatipisan.',
            'rejected' => 'Pemesanan Anda belum dapat diterima oleh Kreatipisan.',
            'in_progress' => 'Acara Anda sedang dipersiapkan oleh Kreatipisan.',
            'completed' => 'Acara Anda telah ditandai selesai.',
            'cancelled' => 'Acara Anda telah dibatalkan.',
        ];

        DB::transaction(function () use ($event, $status, $reason, $messages) {
            $updates = ['status' => $status];
            if ($status === 'confirmed') {
                $updates += ['confirmed_by' => auth()->id(), 'confirmed_at' => now(), 'rejection_reason' => null];
            } elseif ($status === 'rejected') {
                $updates['rejection_reason'] = $reason;
            }
            $event->update($updates);
            $event->client->user->notify(new BookingStatusChanged($event->id, $event->event_name, $status, $messages[$status]));
        });

        return back()->with('status', 'Status acara diperbarui. Klien telah menerima notifikasi.');
    }

    private function filteredEvents(Request $request): Builder
    {
        return Event::query()->with(['client.user', 'services'])
            ->when($request->filled('search'), function (Builder $query) use ($request) {
                $term = '%'.$request->string('search').'%';
                $query->where(fn (Builder $query) => $query->where('event_name', 'like', $term)
                    ->orWhere('venue', 'like', $term)
                    ->orWhereHas('client.user', fn (Builder $user) => $user->where('name', 'like', $term)->orWhere('email', 'like', $term)));
            })
            ->when(in_array($request->input('status'), Event::STATUSES, true), fn (Builder $query) => $query->where('status', $request->input('status')))
            ->latest('event_date');
    }

    private function validatedEvent(Request $request, ?Event $event = null): array
    {
        $retainedServiceIds = $event?->services()->pluck('services.id')->all() ?? [];

        return $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'groom_name' => ['required', 'string', 'max:255'],
            'bride_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'venue' => ['required', 'string', 'max:255'],
            'venue_address' => ['required', 'string'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['required', 'integer', 'distinct', Rule::exists('services', 'id')->where(fn ($query) => $query->where('is_active', true)->orWhereIn('id', $retainedServiceIds))],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
