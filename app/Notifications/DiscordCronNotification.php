<?php

namespace App\Notifications;

use Awssat\Notifications\Messages\DiscordMessage;
use Illuminate\Notifications\Notification;

class DiscordCronNotification extends Notification
{
    public function via($notifiable): array
    {
        return ['discord'];
    }

    public function toDiscord($notifiable): DiscordMessage
    {
        return (new DiscordMessage)
            ->from(config("YFHL Bot"))
            ->content('Reminder Notification for YFLH Bot '.now()->format('Y-m-d H:i:s'));
    }
}
