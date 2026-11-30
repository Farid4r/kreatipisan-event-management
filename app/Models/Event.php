<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Event extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'rejected', 'in_progress', 'completed', 'cancelled'];

    protected $fillable = ['client_id', 'event_name', 'groom_name', 'bride_name', 'event_date', 'start_time', 'end_time', 'venue', 'venue_address', 'status', 'confirmed_by', 'confirmed_at', 'rejection_reason', 'notes'];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'confirmed_at' => 'datetime'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'event_services')->withPivot('agreed_price')->withTimestamps();
    }

    public function syncServicesWithPriceSnapshots(Collection $services): void
    {
        $prices = $this->services()->pluck('event_services.agreed_price', 'services.id');

        $this->services()->sync($services->mapWithKeys(fn (Service $service) => [
            $service->id => ['agreed_price' => $prices[$service->id] ?? $service->base_price],
        ])->all());
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, [
            'pending' => ['confirmed', 'rejected'],
            'confirmed' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed', 'cancelled'],
            'rejected' => [],
            'completed' => [],
            'cancelled' => [],
        ][$this->status] ?? [], true);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class)->orderBy('sequence')->orderBy('start_time');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EventAssignment::class);
    }

    public function documentations(): HasMany
    {
        return $this->hasMany(Documentation::class);
    }

    public function paymentRecords(): HasMany
    {
        return $this->hasMany(PaymentRecord::class);
    }

    public function serviceTotalCents(): int
    {
        return $this->services->sum(fn (Service $service) => (int) round((float) $service->pivot->agreed_price * 100));
    }

    public function verifiedPaymentTotalCents(): int
    {
        return $this->paymentRecords->where('status', 'verified')
            ->sum(fn (PaymentRecord $payment) => (int) round((float) $payment->amount * 100));
    }

    public function remainingBalanceCents(): int
    {
        return $this->serviceTotalCents() - $this->verifiedPaymentTotalCents();
    }
}
