<?php

namespace Tests\Feature;

use Tests\TestCase;

class WhatsAppWebhookSecurityTest extends TestCase
{
    public function test_whatsapp_webhook_requires_a_configured_app_secret(): void
    {
        config(['services.whatsapp.app_secret' => '']);

        $this->postJson('/whatsapp/webhook', ['entry' => []])
            ->assertStatus(503)
            ->assertJsonPath('status', 'webhook_not_configured');
    }

    public function test_whatsapp_webhook_rejects_an_invalid_signature(): void
    {
        config(['services.whatsapp.app_secret' => 'test-secret']);

        $this->postJson('/whatsapp/webhook', ['entry' => []], [
            'X-Hub-Signature-256' => 'sha256=invalid',
        ])->assertForbidden();
    }

    public function test_whatsapp_webhook_accepts_a_valid_signature_of_the_raw_body(): void
    {
        $secret = 'test-secret';
        $body = '{"entry":[]}';
        config(['services.whatsapp.app_secret' => $secret]);
        $signature = 'sha256='.hash_hmac('sha256', $body, $secret);

        $this->call('POST', '/whatsapp/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $body)
            ->assertOk()
            ->assertJsonPath('status', 'ignored');
    }
}
