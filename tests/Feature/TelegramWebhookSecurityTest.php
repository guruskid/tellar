<?php

namespace Tests\Feature;

use Tests\TestCase;

class TelegramWebhookSecurityTest extends TestCase
{
    public function test_telegram_webhook_requires_a_valid_secret_configuration(): void
    {
        config(['services.telegram.bots.Tellarngbot.webhook_secret' => '']);

        $this->postJson('/chat/telegram', ['update_id' => 1])
            ->assertStatus(503)
            ->assertJsonPath('status', 'webhook_not_configured');
    }

    public function test_telegram_webhook_rejects_an_invalid_secret_header(): void
    {
        config(['services.telegram.bots.Tellarngbot.webhook_secret' => 'expected_secret-123']);

        $this->postJson('/chat/telegram', ['update_id' => 1], [
            'X-Telegram-Bot-Api-Secret-Token' => 'wrong-secret',
        ])->assertForbidden();
    }
}
