<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WhatsAppValidationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_whatsapp_numbers_must_be_eleven_digits(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('whatsapp-test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/whatsapp/start', ['number' => '0803123456'])
            ->assertStatus(422);

        $this->withToken($token)
            ->postJson('/api/profile/update', ['whatsapp' => '0803123456'])
            ->assertStatus(422);

        $this->withToken($token)
            ->postJson('/api/profile/update', ['whatsapp' => '08031234567'])
            ->assertOk();

        $this->assertSame('2348031234567', $user->fresh()->whatsappNumber);
    }
}
