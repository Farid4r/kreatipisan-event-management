<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const STATUSES = ['pending', 'in_progress', 'completed'];

    protected $fillable = ['event_assignment_id', 'title', 'description', 'deadline', 'status'];

    protected function casts(): array
    {
        return ['deadline' => 'datetime'];
    }

    public function eventAssignment(): BelongsTo
    {
        return $this->belongsTo(EventAssignment::class);
    }
}
