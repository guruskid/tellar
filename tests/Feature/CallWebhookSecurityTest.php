<?php

namespace Tests\Feature;

use Tests\TestCase;

class CallWebhookSecurityTest extends TestCase
{
    public function test_voice_callback_requires_a_configured_token(): void
    {
        config(['africastalking.voice_callback_token' => '']);

        $this->post('/call/webhook', [
            'isActive' => '1',
            'callerNumber' => '+2348031234567',
        ])->assertStatus(503);
    }

    public function test_voice_callback_rejects_an_invalid_token(): void
    {
        config(['africastalking.voice_callback_token' => 'expected-secret']);

        $this->post('/call/webhook?token=wrong-secret', [
            'isActive' => '1',
            'callerNumber' => '+2348031234567',
        ])->assertForbidden();
    }
}
