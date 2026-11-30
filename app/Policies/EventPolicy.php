<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'organizer']);
    }

    public function view(User $user, Event $event): bool
    {
        return $user->hasAnyRole(['admin', 'organizer'])
            || $user->client?->id === $event->client_id
            || $user->crewProfile?->assignments()->where('event_id', $event->id)->exists();
    }
}
