<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Webhook;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AccountIntegrationsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_integrations_live_in_personal_information(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($user)
            ->get(route('account.profile'))
            ->assertOk()
            ->assertSee('API Tokens')
            ->assertSee('API Usage')
            ->assertSee('Webhooks');

        $this->actingAs($user)
            ->get(route('account.api-tokens'))
            ->assertRedirect(route('account.profile') . '#api-tokens');

        $this->actingAs($user)
            ->get(route('account.api-usage'))
            ->assertRedirect(route('account.profile') . '#api-usage');

        $this->actingAs($user)
            ->get(route('account.webhooks'))
            ->assertRedirect(route('account.profile') . '#webhooks');
    }

    public function test_kyc_lives_in_personal_information(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($user)
            ->get(route('account.profile'))
            ->assertOk()
            ->assertSee('KYC Verification');

        $this->actingAs($user)
            ->get(route('account.kyc'))
            ->assertRedirect(route('account.profile') . '#kyc');

        $this->actingAs($user)
            ->post(route('account.kyc.submit'), [
                'full_name' => 'Test User',
                'id_type' => 'National ID',
                'id_number' => '12345678901',
                'address' => 'Lagos',
            ])
            ->assertRedirect(route('account.profile') . '#kyc');
    }

    public function test_token_and_webhook_actions_return_to_profile_tabs(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($user)
            ->post(route('account.api-tokens.store'), [
                'name' => 'Test token',
                'abilities' => 'orders:read',
            ])
            ->assertRedirect(route('account.profile') . '#api-tokens');

        $webhook = Webhook::create([
            'user_id' => $user->id,
            'url' => 'https://example.com/webhook',
            'secret' => 'test-secret',
            'events' => ['transaction.status_changed'],
            'active' => true,
        ]);

        $this->actingAs($user)
            ->delete(route('account.webhooks.destroy', $webhook->id))
            ->assertRedirect(route('account.profile') . '#webhooks');

        $this->assertDatabaseMissing('webhooks', ['id' => $webhook->id]);
    }
}
