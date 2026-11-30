<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BookingStatusChanged extends Notification
{
    public function __construct(
        public int $eventId,
        public string $eventName,
        public string $status,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event_id' => $this->eventId,
            'event_name' => $this->eventName,
            'status' => $this->status,
            'message' => $this->message,
            'url' => route('bookings.show', $this->eventId),
        ];
    }
}
