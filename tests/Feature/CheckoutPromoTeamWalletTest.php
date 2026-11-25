<?php

namespace Tests\Feature;

use App\Models\Airtimeprice;
use App\Models\PromoCode;
use App\Models\PromoRedemption;
use App\Models\ProviderHealth;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\ProviderHealthService;
use App\Services\TeamWalletService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutPromoTeamWalletTest extends TestCase
{
    use DatabaseTransactions;

    private function walletFor(User $user, int $balance = 1000): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'current_balance' => $balance,
            'previous_balance' => $balance,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => $balance,
        ]);
    }

    public function test_checkout_actions_cannot_be_triggered_with_get_requests(): void
    {
        $this->get(route('pay', [
            'number' => '08031234567',
            'network' => 'mtn-airtime',
            'amount' => 500,
            'email' => 'guest@example.com',
        ]))->assertMethodNotAllowed();

        $this->get(route('data-pay', [
            'number' => '08031234567',
            'network' => 'mtn-plan',
            'amount' => 500,
            'email' => 'guest@example.com',
            'services' => 'mtn',
        ]))->assertMethodNotAllowed();

        $this->get(route('electricity-pay', [
            'electricselect' => 'provider',
            'meternumber' => '1234567890',
            'electricamount' => 500,
            'meterMobileNumber' => '08031234567',
            'electricemail' => 'guest@example.com',
            'meterid' => base64_encode('meter'),
        ]))->assertMethodNotAllowed();
    }

    public function test_order_page_applies_checkout_promo_and_offers_team_wallet(): void
    {
        $owner = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($owner, 5000);

        $team = Team::create([
            'name' => 'Acme Team',
            'owner_id' => $owner->id,
            'shared_wallet_enabled' => true,
            'wallet_balance' => 2000,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn-airtime',
            'service_type' => 'airtime',
        ]);

        PromoCode::create([
            'code' => 'SAVE10',
            'kind' => 'checkout',
            'service' => 'airtime',
            'type' => 'percent',
            'value' => 10,
            'max_uses' => 100,
            'per_user_limit' => 1,
            'active' => true,
            'created_by' => $owner->id,
        ]);

        $response = $this->actingAs($owner)->get(route('airtime', [
            'number' => '08031234567',
            'network' => 'mtn-airtime',
            'amount' => 500,
            'email' => $owner->email,
            'promo' => 'SAVE10',
        ]));

        $response->assertOk()
            ->assertSee('SAVE10')
            ->assertSee('Pay with team wallet')
            ->assertSee('450');
    }

    public function test_team_owner_can_fund_team_wallet_from_personal_wallet(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $owner = User::factory()->create(['role' => 1, 'status' => 1]);
        $wallet = $this->walletFor($owner, 1000);

        $team = Team::create([
            'name' => 'Funded Team',
            'owner_id' => $owner->id,
            'shared_wallet_enabled' => true,
            'wallet_balance' => 0,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);

        $this->actingAs($owner)
            ->post(route('account.teams.wallet.fund', $team->id), ['amount' => 300])
            ->assertRedirect();

        $this->assertSame(300.0, (float) $team->fresh()->wallet_balance);
        $this->assertSame(700.0, (float) $wallet->fresh()->current_balance);
    }

    public function test_airtime_checkout_consumes_promo_and_debits_team_wallet(): void
    {
        Mail::fake();
        Http::fake([
            '*enterprise.mobilenig.com/api/v2/services*' => Http::response([
                'message' => 'success',
                'details' => [
                    'status' => 'Approved',
                    'trans_id' => 'TX-12345',
                    'details' => ['phoneNumber' => '08031234567'],
                ],
            ]),
            '*enterprise.mobilenig.com/api/v2/control/balance*' => Http::response([
                'details' => ['balance' => 1000],
            ]),
        ]);

        $owner = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($owner, 5000);

        $team = Team::create([
            'name' => 'Checkout Team',
            'owner_id' => $owner->id,
            'shared_wallet_enabled' => true,
            'wallet_balance' => 2000,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn-airtime',
            'service_type' => 'airtime',
        ]);

        PromoCode::create([
            'code' => 'SAVE10',
            'kind' => 'checkout',
            'service' => 'airtime',
            'type' => 'percent',
            'value' => 10,
            'max_uses' => 100,
            'per_user_limit' => 1,
            'active' => true,
            'created_by' => $owner->id,
        ]);

        $this->actingAs($owner)->post(route('pay', [
            'number' => '08031234567',
            'network' => 'mtn-airtime',
            'amount' => 500,
            'email' => $owner->email,
            'promo' => 'SAVE10',
            'pay_from' => 'team',
        ]))->assertOk();

        $transaction = Transaction::where('order_id', '!=', null)
            ->where('promo_code', 'SAVE10')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame(50.0, (float) $transaction->discount_amount);
        $this->assertSame($team->id, $transaction->team_id);
        $this->assertSame('team', $transaction->channel);

        // 450 payable, less the 0.5% service charge deducted from the team wallet.
        $this->assertSame(1552.25, (float) $team->fresh()->wallet_balance);
        $this->assertDatabaseHas('promo_redemptions', [
            'promo_code_id' => PromoCode::where('code', 'SAVE10')->value('id'),
            'user_id' => $owner->id,
            'discount_amount' => 50,
        ]);
    }

    public function test_team_member_needs_owner_approval_above_threshold(): void
    {
        $owner = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($owner, 5000);
        $member = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($member, 100);

        $team = Team::create([
            'name' => 'Approval Team',
            'owner_id' => $owner->id,
            'shared_wallet_enabled' => true,
            'wallet_balance' => 2000,
            'require_approval' => true,
            'approval_threshold' => 100,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $member->id,
            'role' => 'member',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);

        $service = app(TeamWalletService::class);

        $evaluation = $service->evaluate($member, 500, 'data');
        $this->assertSame(TeamWalletService::STATUS_APPROVAL, $evaluation['status']);

        $request = $service->createApprovalRequest($member, $team, 'data', 500);
        $this->assertSame('pending', $request->status);

        $service->approve($request, $owner);

        $approved = $service->evaluate($member, 500, 'data');
        $this->assertSame(TeamWalletService::STATUS_OK, $approved['status']);
        $this->assertSame($request->id, $approved['request']->id);
    }

    public function test_checkout_creates_team_approval_request_instead_of_charging(): void
    {
        $owner = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($owner, 5000);
        $member = User::factory()->create(['role' => 1, 'status' => 1]);
        $this->walletFor($member, 100);

        $team = Team::create([
            'name' => 'Pending Team',
            'owner_id' => $owner->id,
            'shared_wallet_enabled' => true,
            'wallet_balance' => 2000,
            'require_approval' => true,
            'approval_threshold' => 100,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $member->id,
            'role' => 'member',
            'use_shared_wallet' => true,
            'can_spend' => true,
        ]);

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn-airtime',
            'service_type' => 'airtime',
        ]);

        $this->actingAs($member)->post(route('pay', [
            'number' => '08031234567',
            'network' => 'mtn-airtime',
            'amount' => 500,
            'email' => $member->email,
            'pay_from' => 'team',
        ]))->assertOk()->assertSee('Approval required');

        $this->assertDatabaseHas('team_wallet_requests', [
            'team_id' => $team->id,
            'user_id' => $member->id,
            'service' => 'airtime',
            'status' => 'pending',
        ]);
        $this->assertSame(2000.0, (float) $team->fresh()->wallet_balance);
    }

    public function test_provider_circuit_opens_and_fails_over_to_secondary_provider(): void
    {
        config([
            'tellar.provider_circuit.failure_threshold' => 3,
            'tellar.provider_circuit.cooldown_minutes' => 10,
        ]);

        $health = app(ProviderHealthService::class);

        foreach (range(1, 3) as $attempt) {
            $health->recordFailure('mobilenig', 'airtime', 'Connection timed out');
        }

        $this->assertFalse($health->isAvailable('mobilenig', 'airtime'));
        $this->assertSame('down', ProviderHealth::where('provider', 'mobilenig')->where('service', 'airtime')->value('status'));

        $result = $health->run(
            'mobilenig',
            'airtime',
            fn () => throw new \RuntimeException('Primary unavailable'),
            'vtpass',
            fn () => 'fallback-ok'
        );

        $this->assertSame('fallback-ok', $result);
        $this->assertSame('healthy', ProviderHealth::where('provider', 'vtpass')->where('service', 'airtime')->value('status'));

        $health->reset('mobilenig', 'airtime');
        $this->assertTrue($health->isAvailable('mobilenig', 'airtime'));
    }

    public function test_admin_audit_page_renders_provider_health_and_events(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 1]);

        ProviderHealth::create([
            'provider' => 'mobilenig',
            'service' => 'airtime',
            'status' => 'down',
            'failure_count' => 4,
            'last_failure_at' => now(),
            'cooldown_until' => now()->addMinutes(10),
            'last_error' => 'Connection timed out',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.audit'))
            ->assertOk()
            ->assertSee('Audit log')
            ->assertSee('Provider health')
            ->assertSee('mobilenig')
            ->assertSee('Connection timed out');
    }
}
