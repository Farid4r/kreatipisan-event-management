<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Event;
use App\Models\PaymentRecord;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'report' => ['nullable', Rule::in(['events', 'bookings', 'payments'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'status' => ['nullable', Rule::in(Event::STATUSES)],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
        ]);
        $type = $filters['report'] ?? 'events';
        $eventsQuery = $this->filteredEvents($filters, $type);
        $events = (clone $eventsQuery)->with(['client.user', 'services'])
            ->withSum(['paymentRecords as verified_payment_total' => fn (Builder $query) => $query->where('status', 'verified')], 'amount')
            ->withSum('services as service_total', 'event_services.agreed_price')
            ->orderByDesc('event_date')->paginate(15)->withQueryString();
        $verifiedPaymentTotal = PaymentRecord::where('status', 'verified')
            ->whereIn('event_id', (clone $eventsQuery)->select('events.id'))->sum('amount');
        $services = Service::orderBy('name')->get(['id', 'name']);
        $clients = Client::with('user')->orderBy('id')->get();

        return view('management.reports.index', compact('type', 'filters', 'events', 'verifiedPaymentTotal', 'services', 'clients'));
    }

    private function filteredEvents(array $filters, string $type): Builder
    {
        $bookingStatuses = ['pending', 'confirmed', 'rejected', 'cancelled'];

        return Event::query()
            ->when($type === 'bookings', fn (Builder $query) => $query->whereIn('status', $bookingStatuses))
            ->when(isset($filters['date_from']), fn (Builder $query) => $query->whereDate('event_date', '>=', $filters['date_from']))
            ->when(isset($filters['date_to']), fn (Builder $query) => $query->whereDate('event_date', '<=', $filters['date_to']))
            ->when(isset($filters['status']), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(isset($filters['service_id']), fn (Builder $query) => $query->whereHas('services', fn (Builder $services) => $services->whereKey($filters['service_id'])))
            ->when(isset($filters['client_id']), fn (Builder $query) => $query->where('client_id', $filters['client_id']));
    }
}
