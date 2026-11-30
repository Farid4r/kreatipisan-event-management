<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventAssignment extends Model
{
    public const STATUSES = ['assigned', 'accepted', 'declined', 'completed'];

    protected $fillable = ['event_id', 'crew_profile_id', 'position', 'status'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function crewProfile(): BelongsTo
    {
        return $this->belongsTo(CrewProfile::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
