<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentRecord extends Model
{
    public const STATUSES = ['pending', 'verified', 'rejected'];

    public const TYPES = ['dp', 'installment', 'final_payment', 'other'];

    public const METHODS = ['cash', 'bank_transfer', 'other'];

    protected $fillable = ['event_id', 'recorded_by', 'amount', 'payment_type', 'payment_method', 'payment_date', 'status', 'reference_number', 'notes'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'payment_date' => 'date'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
