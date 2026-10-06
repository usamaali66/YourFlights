<?php

namespace App\Console\Commands;

use App\Notifications\DiscordCronNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendDiscordCronNotification extends Command
{
    protected $signature = 'discord:send-cron';

    protected $description = 'Send a scheduled Discord notification';

    public function handle(): int
    {
        $webhookUrl = config('services.discord.webhook_url') ?? env('DISCORD_WEBHOOK_URL');

        if (empty($webhookUrl)) {
            $this->error('The Discord webhook URL is not configured.');

            return self::FAILURE;
        }

        Notification::route('discord', $webhookUrl)
            ->notify(new DiscordCronNotification());

        $this->info('Discord cron notification sent successfully.');

        return self::SUCCESS;
    }
}
