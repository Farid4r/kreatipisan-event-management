<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSchedule extends Model
{
    protected $fillable = ['event_id', 'activity_name', 'start_time', 'end_time', 'description', 'sequence'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
