<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Notifications\Notification;

class CrewAssignmentChanged extends Notification
{
    public function __construct(public Event $event, public string $status, public string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'event_name' => $this->event->event_name,
            'status' => $this->status,
            'message' => $this->message,
            'url' => in_array($this->status, ['assigned', 'accepted', 'completed'], true)
                ? route('calendar.events.show', $this->event)
                : route('crew.schedule.index'),
        ];
    }
}
