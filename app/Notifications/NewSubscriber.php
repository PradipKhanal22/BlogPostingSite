<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSubscriber extends Notification
{
    use Queueable;

    public function __construct(public string $email) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'  => 'subscriber',
            'email' => $this->email,
        ];
    }
}
