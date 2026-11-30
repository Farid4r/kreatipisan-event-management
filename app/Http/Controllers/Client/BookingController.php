<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Notifications\BookingStatusChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $client = $request->user()->client;
        abort_unless($client, 403);

        $events = $client->events()->with('services')->latest()->paginate(10);

        return view('client.bookings.index', compact('events'));
    }

    public function create(Request $request): View
    {
        $services = Service::query()->where('is_active', true)->orderBy('name')->get();
        $selectedServices = $request->input('services', []);
        $selectedServices = is_array($selectedServices) ? array_map('intval', $selectedServices) : [];

        return view('client.bookings.form', compact('services', 'selectedServices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'event_name' => ['required', 'string', 'max:255'],
            'groom_name' => ['required', 'string', 'max:255'],
            'bride_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'venue' => ['required', 'string', 'max:255'],
            'venue_address' => ['required', 'string'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['required', 'integer', 'distinct', Rule::exists('services', 'id')->where(fn ($query) => $query->where('is_active', true))],
            'notes' => ['nullable', 'string'],
        ]);

        $client = $request->user()->client;
        abort_unless($client, 403);
        $services = Service::query()->where('is_active', true)->whereKey($data['services'])->get();

        $event = DB::transaction(function () use ($client, $data, $services) {
            $event = $client->events()->create(collect($data)->except('services')->all());
            $event->syncServicesWithPriceSnapshots($services);
            $client->user->notify(new BookingStatusChanged(
                $event->id,
                $event->event_name,
                'pending',
                'Permintaan pemesanan Anda telah dikirim dan menunggu konfirmasi Kreatipisan.',
            ));

            return $event;
        });

        return redirect()->route('bookings.show', $event)->with('status', 'Pemesanan terkirim dan menunggu konfirmasi Kreatipisan.');
    }

    public function show(Request $request, int $event): View
    {
        $client = $request->user()->client;
        abort_unless($client, 403);
        $booking = $client->events()->with(['services', 'schedules'])->whereKey($event)->firstOrFail();
        $total = $booking->services->sum(fn (Service $service) => (float) $service->pivot->agreed_price);
        $verifiedPaymentCents = $remainingBalanceCents = 0;
        if ($request->user()->can('view own payments')) {
            $booking->load('paymentRecords');
            $verifiedPaymentCents = $booking->verifiedPaymentTotalCents();
            $remainingBalanceCents = $booking->remainingBalanceCents();
        }
        if ($request->user()->can('view own event documentations')) {
            $booking->load('documentations.uploader');
        }

        return view('client.bookings.show', compact('booking', 'total', 'verifiedPaymentCents', 'remainingBalanceCents'));
    }
}
