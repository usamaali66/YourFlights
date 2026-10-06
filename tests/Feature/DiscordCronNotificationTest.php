<?php

namespace Tests\Feature;

use App\Notifications\DiscordCronNotification;
use Tests\TestCase;

class DiscordCronNotificationTest extends TestCase
{
    public function test_discord_notification_uses_discord_channel()
    {
        $notification = new DiscordCronNotification();

        $this->assertSame(['discord'], $notification->via(new \stdClass()));
    }

    public function test_discord_notification_builds_message_content()
    {
        $notification = new DiscordCronNotification();
        $message = $notification->toDiscord(new \stdClass());

        $this->assertNotNull($message);
        $this->assertStringContainsString('Laravel cron', $message->content);
    }
}
