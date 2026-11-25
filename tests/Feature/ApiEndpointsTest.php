<?php

namespace Tests\Feature;

use App\Mail\Mailer;
use App\Models\Account;
use App\Models\Airtimeprice;
use App\Models\BillReminder;
use App\Models\BroadcastCampaign;
use App\Models\DataPin;
use App\Models\Dataprice;
use App\Models\DeviceToken;
use App\Models\Electricity;
use App\Models\PriceAlert;
use App\Models\PromoCode;
use App\Models\ScheduledPurchase;
use App\Models\StockAlert;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Wallet;
use App\Services\BroadcastService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_payment_verification_returns_success_for_a_settled_transaction(): void
    {
        Transaction::create([
            'user_id' => 0,
            'order_id' => 'VERIFY-ORDER',
            'email' => 'guest@example.com',
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'PAY-VERIFY-1',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        Http::fake([
            '*' => Http::response(['data' => ['status' => 'success']], 200),
        ]);

        $this->postJson('/api/payments/verify', ['reference' => 'PAY-VERIFY-1'])
            ->assertOk()
            ->assertJsonPath('data.status', 'success')
            ->assertJsonPath('data.transaction.order_id', 'VERIFY-ORDER');
    }

    public function test_payment_verification_rejects_failed_payments(): void
    {
        Http::fake([
            '*' => Http::response(['data' => ['status' => 'failed']], 200),
        ]);

        $this->postJson('/api/payments/verify', ['reference' => 'PAY-FAILED-1'])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'payment_not_successful');
    }

    public function test_payment_verification_fulfils_a_guest_airtime_purchase(): void
    {
        Mail::fake();

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn',
            'service_type' => 'airtime',
        ]);

        Http::fake([
            '*/transaction/verify/*' => Http::response([
                'data' => [
                    'status' => 'success',
                    'amount' => 51500,
                    'reference' => 'PAY-AIR-1',
                    'paid_at' => now()->toIso8601String(),
                    'channel' => 'card',
                    'customer' => [
                        'email' => 'guest@example.com',
                        'customer_code' => 'CUS-GUEST',
                    ],
                    'metadata' => [
                        'channel' => 'airtime',
                        'number' => '08031234567',
                        'network' => 'mtn',
                        'order_id' => 'GUEST-AIR-1',
                        'subject' => 'MTN Airtime Top Up',
                        'amount' => 500,
                    ],
                ],
            ], 200),
            '*' => Http::response([
                'message' => 'success',
                'details' => ['status' => 'successful', 'trans_id' => 'TX-AIR-1'],
            ], 200),
        ]);

        $this->postJson('/api/payments/verify', ['reference' => 'PAY-AIR-1'])
            ->assertOk()
            ->assertJsonPath('data.status', 'success')
            ->assertJsonPath('data.transaction.order_id', 'GUEST-AIR-1');

        $this->assertDatabaseHas('transactions', [
            'order_id' => 'GUEST-AIR-1',
            'reference' => 'PAY-AIR-1',
        ]);
    }

    public function test_account_settings_password_and_session_management(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $user->forceFill([
            'notify_email' => false,
            'notify_whatsapp' => false,
            'notify_telegram' => false,
            'notify_low_balance' => false,
        ])->save();

        $this->withToken($token)->getJson('/api/settings')
            ->assertOk()
            ->assertJsonPath('data.notify_email', false);

        $this->withToken($token)->postJson('/api/settings', [
            'notify_email' => true,
            'notify_whatsapp' => true,
            'notify_telegram' => false,
            'notify_low_balance' => true,
        ])->assertOk()
            ->assertJsonPath('data.notify_email', true)
            ->assertJsonPath('data.notify_low_balance', true);

        $this->assertTrue((bool) $user->fresh()->notify_email);

        $this->withToken($token)->postJson('/api/profile/password/change', [
            'current_password' => 'password',
            'new_password' => 'newsecret',
            'new_password_confirm' => 'newsecret',
        ])->assertOk();

        $this->assertTrue(Hash::check('newsecret', $user->fresh()->password));

        $this->withToken($token)->postJson('/api/auth/signout-all')->assertOk();
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_two_factor_login_returns_a_challenge(): void
    {
        Mail::fake();

        [$user] = $this->createUserWithWallet();
        $user->update([
            'two_factor_enabled' => true,
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => Hash::make('Secret123!'),
        ]);

        $response = $this->postJson('/api/auth/signin', [
            'account' => $user->email,
            'password' => 'Secret123!',
        ])->assertStatus(202)
            ->assertJsonPath('two_factor_required', true);

        $challenge = $response->json('challenge');
        $this->assertIsString($challenge);

        $verify = $this->postJson('/api/auth/two-factor/verify', [
            'challenge' => $challenge,
            'code' => '000000',
        ]);
        $verify->assertStatus(422);
    }

    public function test_team_settings_member_permissions_and_removal(): void
    {
        [$owner, $ownerToken] = $this->createUserWithWallet();
        [$member] = $this->createUserWithWallet();

        $create = $this->withToken($ownerToken)
            ->postJson('/api/teams', ['name' => 'Test Team'])
            ->assertCreated();

        $teamId = $create->json('data.id');

        $invite = $this->withToken($ownerToken)
            ->postJson("/api/teams/$teamId/invite", ['email' => $member->email])
            ->assertOk();

        $memberId = collect($invite->json('data.members'))
            ->firstWhere('user_id', $member->id)['id'];

        $this->withToken($ownerToken)->postJson("/api/teams/$teamId/settings", [
            'shared_wallet_enabled' => true,
            'require_approval' => true,
            'approval_threshold' => 500,
        ])->assertOk()
            ->assertJsonPath('data.require_approval', true);

        $this->withToken($ownerToken)
            ->postJson("/api/teams/$teamId/members/$memberId", [
                'can_spend' => false,
                'use_shared_wallet' => false,
                'spend_limit' => 200,
            ])->assertOk();

        $this->assertFalse((bool) TeamMember::find($memberId)->can_spend);

        $this->withToken($ownerToken)
            ->deleteJson("/api/teams/$teamId/members/$memberId")
            ->assertOk();

        $this->assertNull(TeamMember::find($memberId));
        $this->assertNull($member->fresh()->team_id);
    }

    public function test_checkout_promo_reduces_the_wallet_charge(): void
    {
        Mail::fake();
        [$user, $token] = $this->createUserWithWallet();

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn',
            'service_type' => 'airtime',
        ]);

        PromoCode::create([
            'code' => 'SAVE100',
            'description' => 'Test discount',
            'kind' => 'checkout',
            'service' => 'airtime',
            'type' => 'fixed',
            'value' => 100,
            'active' => true,
            'per_user_limit' => 1,
        ]);

        Http::fake([
            '*' => Http::response([
                'message' => 'success',
                'details' => ['status' => 'successful', 'trans_id' => 'PROMO-TX'],
            ], 200),
        ]);

        $this->transactAs($user, $token)->postJson('/api/airtime', [
            'number' => '08031234567',
            'network' => 'mtn',
            'amount' => 500,
            'email' => $user->email,
            'promo' => 'SAVE100',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('discount', fn ($value) => (float) $value === 100.0);

        $expected = 10000 - ((500 - 100) * 0.995);
        $this->assertEqualsWithDelta($expected, (float) $user->wallet->fresh()->current_balance, 0.01);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'amount' => 500,
            'promo_code' => 'SAVE100',
            'discount_amount' => 100,
        ]);
    }

    public function test_team_wallet_can_pay_for_a_purchase(): void
    {
        Mail::fake();
        [$owner, $ownerToken] = $this->createUserWithWallet();
        [$member, $memberToken] = $this->createUserWithWallet();

        $create = $this->withToken($ownerToken)
            ->postJson('/api/teams', ['name' => 'Pay Team'])
            ->assertCreated();
        $teamId = $create->json('data.id');

        $this->withToken($ownerToken)
            ->postJson("/api/teams/$teamId/invite", ['email' => $member->email])
            ->assertOk();

        $this->transactAs($owner, $ownerToken)
            ->postJson("/api/teams/$teamId/fund", ['amount' => 2000])
            ->assertOk();

        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn',
            'service_type' => 'airtime',
        ]);

        Http::fake([
            '*' => Http::response([
                'message' => 'success',
                'details' => ['status' => 'successful', 'trans_id' => 'TEAM-TX'],
            ], 200),
        ]);

        $this->transactAs($member, $memberToken)->postJson('/api/airtime', [
            'number' => '08031234567',
            'network' => 'mtn',
            'amount' => 500,
            'email' => $member->email,
            'pay_from_team' => true,
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertEqualsWithDelta(
            2000 - (500 * 0.995),
            (float) Team::find($teamId)->wallet_balance,
            0.01
        );
        $this->assertEqualsWithDelta(
            10000,
            (float) $member->wallet->fresh()->current_balance,
            0.01
        );
    }

    public function test_transaction_details_and_repeat_purchase_are_owner_scoped(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        [$other, $otherToken] = $this->createUserWithWallet();

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'DETAIL-1',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'REF-DETAIL-1',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        $this->withToken($token)
            ->getJson('/api/transactions/'.$transaction->id)
            ->assertOk()
            ->assertJsonPath('data.order_id', 'DETAIL-1')
            ->assertJsonPath('data.type', 'MTN Airtime Top Up');

        $this->withToken($token)
            ->postJson('/api/transactions/'.$transaction->id.'/repeat')
            ->assertOk()
            ->assertJsonPath('data.service', 'airtime')
            ->assertJsonPath('data.recipient', '08031234567');

        $this->flushSession();
        $this->app['auth']->forgetGuards();

        $this->withToken($otherToken)
            ->getJson('/api/transactions/'.$transaction->id)
            ->assertStatus(404);
    }

    public function test_wallet_statement_classifies_credits_and_debits(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'WALLET-IN',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 1000,
            'type' => 'Wallet Top Up',
            'customer' => 'Wallet credit',
            'paid_at' => now(),
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'WALLET-OUT',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 400,
            'type' => 'MTN Airtime Top Up',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        $this->withToken($token)
            ->getJson('/api/wallet/statement')
            ->assertOk()
            ->assertJsonPath('summary.credits', 1000)
            ->assertJsonPath('summary.debits', 400)
            ->assertJsonPath('count', 2);
    }

    public function test_promo_quote_returns_the_discounted_amount(): void
    {
        [, $token] = $this->createUserWithWallet();

        PromoCode::create([
            'code' => 'QUOTE10',
            'description' => 'Quote test',
            'kind' => 'checkout',
            'service' => 'data',
            'type' => 'percent',
            'value' => 10,
            'active' => true,
        ]);

        $this->withToken($token)->postJson('/api/promo/quote', [
            'code' => 'QUOTE10',
            'amount' => 1000,
            'service' => 'data',
        ])->assertOk()
            ->assertJsonPath('data.discount', 100)
            ->assertJsonPath('data.payable', 900);
    }

    public function test_data_pin_code_can_be_revealed_to_its_owner(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        $pin = DataPin::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', 'REVEAL1234'),
            'code_suffix' => '1234',
            'encrypted_code' => Crypt::encryptString('REVEAL1234'),
            'datasize' => '1GB',
            'datasize_key' => '1GB',
            'price' => 285,
            'max_redemptions' => 1,
            'redemption_count' => 0,
            'status' => 'unused',
            'purchase_order_id' => 'PIN-REVEAL',
            'expires_at' => now()->addMonth(),
        ]);

        $this->withToken($token)
            ->getJson('/api/data-pins/'.$pin->id)
            ->assertOk()
            ->assertJsonPath('data.code', 'REVEAL1234');
    }

    public function test_price_alerts_can_be_paused_and_resumed(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        $alert = PriceAlert::create([
            'user_id' => $user->id,
            'network' => 'MTN',
            'threshold_price' => 250,
            'active' => true,
        ]);

        $this->withToken($token)
            ->postJson('/api/automation/price-alerts/'.$alert->id.'/toggle')
            ->assertOk()
            ->assertJsonPath('data.active', false);

        $this->withToken($token)
            ->postJson('/api/automation/price-alerts/'.$alert->id.'/toggle')
            ->assertOk()
            ->assertJsonPath('data.active', true);
    }

    public function test_signup_email_and_payload_use_the_same_otp(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/auth/signup', [
            'fName' => 'Ada',
            'lName' => 'Okafor',
            'email' => 'ada.otp@example.com',
            'number' => '08031239876',
            'password' => 'Secret123!',
            'confirmPassword' => 'Secret123!',
        ]);

        $response->assertCreated();

        $emailedOtp = null;
        Mail::assertSent(Mailer::class, function (Mailer $mail) use (&$emailedOtp) {
            $emailedOtp = $mail->mailData['OTP'] ?? null;

            return $emailedOtp !== null;
        });

        $payload = $response->json('payload');
        $decoded = json_decode(Crypt::decryptString($payload), true);

        $this->assertSame((string) $emailedOtp, (string) $decoded['otp']);

        $this->postJson('/api/auth/otp/verify', [
            'otp' => (string) $emailedOtp,
            'payload' => $payload,
        ])->assertOk()->assertJsonPath('success', true);
    }

    public function test_signup_otp_payloads_from_old_and_new_clients_are_accepted_but_completion_requires_verified_token(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'status' => 'inactive',
            'email_verified_at' => null,
        ]);

        // Legacy payloads stored the user id as a plain integer.
        $legacyPayload = Crypt::encryptString(json_encode([
            'id' => $user->id,
            'otp' => '123456',
            'otp_time' => now()->addMinutes(10)->toDateTimeString(),
        ]));

        $verified = $this->postJson('/api/auth/otp/verify', [
            'otp' => '123456',
            'payload' => $legacyPayload,
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->postJson('/api/auth/otp/complete', [
            'reset_token' => $legacyPayload,
        ])->assertStatus(400);

        $this->assertSame('inactive', $user->fresh()->status);

        $this->postJson('/api/auth/otp/complete', [
            'reset_token' => $verified->json('reset_token'),
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame('active', $user->fresh()->status);
        $this->assertNotNull($user->fresh()->email_verified_at);

        // New payloads encrypt the id.
        $newPayload = Crypt::encryptString(json_encode([
            'id' => Crypt::encryptString((string) $user->id),
            'otp' => '654321',
            'otp_time' => now()->addMinutes(10)->toDateTimeString(),
        ]));

        $this->postJson('/api/auth/otp/verify', [
            'otp' => '654321',
            'payload' => $newPayload,
        ])->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_api_password_reset_requires_verified_single_use_otp_token(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset.otp@example.com',
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => Hash::make('OldSecret123!'),
        ]);
        $user->createToken('existing-device');

        $start = $this->postJson('/api/auth/forget', ['account' => $user->email])
            ->assertOk();
        $payload = $start->json('payload');
        $otp = null;
        Mail::assertSent(Mailer::class, function (Mailer $mail) use (&$otp) {
            $otp = $mail->mailData['OTP'] ?? null;

            return $otp !== null;
        });

        $this->postJson('/api/auth/reset', [
            'reset_token' => $payload,
            'password' => 'NewSecret456!',
            'passwordConfirm' => 'NewSecret456!',
        ])->assertStatus(400);

        $verified = $this->postJson('/api/auth/otp/verify', [
            'payload' => $payload,
            'otp' => (string) $otp,
        ])->assertOk();

        $completionToken = $verified->json('reset_token');
        $this->postJson('/api/auth/reset', [
            'reset_token' => $completionToken,
            'password' => 'NewSecret456!',
            'passwordConfirm' => 'NewSecret456!',
        ])->assertOk();

        $this->postJson('/api/auth/reset', [
            'reset_token' => $completionToken,
            'password' => 'AnotherSecret789!',
            'passwordConfirm' => 'AnotherSecret789!',
        ])->assertStatus(400);

        $this->assertTrue(Hash::check('NewSecret456!', $user->fresh()->password));
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_legacy_forgot_password_uses_the_same_response_for_known_and_unknown_accounts(): void
    {
        Mail::fake();
        User::factory()->create([
            'email' => 'known.reset@example.com',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $known = $this->postJson('/api/auth/forget', ['account' => 'known.reset@example.com']);
        $unknown = $this->postJson('/api/auth/forget', ['account' => 'missing.reset@example.com']);

        $known->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', $unknown->json('message'))
            ->assertJsonStructure(['payload']);
        $unknown->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['payload']);
        $this->assertSame(strlen($known->json('payload')), strlen($unknown->json('payload')));

        $fakePayload = json_decode(Crypt::decryptString($unknown->json('payload')), true);
        $this->assertSame(0, (int) Crypt::decryptString($fakePayload['id']));
        $this->assertSame(7, strlen((string) $fakePayload['otp']));
    }

    public function test_resending_a_signup_otp_returns_a_rotated_payload(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'status' => 'inactive',
            'email_verified_at' => null,
        ]);

        $payload = Crypt::encryptString(json_encode([
            'id' => $user->id,
            'otp' => '123456',
            'otp_time' => now()->addMinutes(10)->toDateTimeString(),
        ]));

        $response = $this->postJson('/api/auth/otp/resend', [
            'payload' => $payload,
        ])->assertOk()
            ->assertJsonPath('success', true);

        $newPayload = $response->json('payload');
        $this->assertIsString($newPayload);
        $this->assertNotSame($payload, $newPayload);
    }

    public function test_virtual_account_is_created_once_and_reused(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        $this->withToken($token)
            ->getJson('/api/virtual-account')
            ->assertOk()
            ->assertJsonPath('data', null);

        Http::fake([
            '*/customer' => Http::response([
                'status' => true,
                'data' => [
                    'customer_code' => 'CUS_TEST',
                    'phone' => $user->number,
                ],
            ], 200),
            '*/dedicated_account' => Http::response([
                'status' => true,
                'data' => [
                    'account_number' => '1234567890',
                    'account_name' => 'Test User',
                    'bank' => ['name' => 'Test Bank'],
                ],
            ], 200),
        ]);

        $this->withToken($token)
            ->postJson('/api/virtual-account')
            ->assertStatus(201)
            ->assertJsonPath('data.account_number', '1234567890')
            ->assertJsonPath('data.bank_name', 'Test Bank');

        $this->assertDatabaseHas('accounts', [
            'user_id' => $user->id,
            'account_number' => '1234567890',
        ]);

        // A second call returns the saved account without hitting Paystack.
        Http::fake();

        $this->withToken($token)
            ->postJson('/api/virtual-account')
            ->assertOk()
            ->assertJsonPath('data.account_number', '1234567890');
    }

    public function test_whatsapp_connection_sends_and_verifies_a_code(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $sentCode = null;

        Http::fake(function ($request) use (&$sentCode) {
            $payload = json_decode($request->body(), true);
            $text = $payload['text']['body'] ?? '';
            if (preg_match('/\*(\d{6})\*/', (string) $text, $matches)) {
                $sentCode = $matches[1];
            }

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        });

        $this->withToken($token)->postJson('/api/whatsapp/start', [
            'number' => '08031234567',
        ])->assertOk()
            ->assertJsonPath('data.masked_number', '2348•••567');

        $this->assertNotNull($sentCode);

        $this->withToken($token)->postJson('/api/whatsapp/verify', [
            'code' => $sentCode,
        ])->assertOk()
            ->assertJsonPath('data.connected', true);

        $user->refresh();
        $this->assertSame('2348031234567', $user->whatsappNumber);
        $this->assertNotNull($user->is_whatsapp_verified);
        $this->assertTrue((bool) $user->notify_whatsapp);

        $this->withToken($token)->getJson('/api/whatsapp')
            ->assertOk()
            ->assertJsonPath('data.connected', true);
    }

    public function test_account_deletion_closes_automation_vouchers_and_teams(): void
    {
        [$owner, $ownerToken] = $this->createUserWithWallet();
        [$member] = $this->createUserWithWallet();

        $create = $this->withToken($ownerToken)
            ->postJson('/api/teams', ['name' => 'Delete Team'])
            ->assertCreated();
        $teamId = $create->json('data.id');

        $this->withToken($ownerToken)
            ->postJson("/api/teams/$teamId/invite", ['email' => $member->email])
            ->assertOk();

        DataPin::create([
            'user_id' => $owner->id,
            'token_hash' => hash('sha256', 'DELETE1234'),
            'code_suffix' => '1234',
            'encrypted_code' => Crypt::encryptString('DELETE1234'),
            'datasize' => '1GB',
            'datasize_key' => '1GB',
            'price' => 285,
            'max_redemptions' => 1,
            'redemption_count' => 0,
            'status' => 'unused',
            'purchase_order_id' => 'PIN-DELETE',
            'expires_at' => now()->addMonth(),
        ]);

        $schedule = ScheduledPurchase::create([
            'user_id' => $owner->id,
            'type' => 'airtime',
            'payload' => ['amount' => 500, 'number' => '08031234567'],
            'frequency' => 'weekly',
            'next_run_at' => now()->addDay(),
            'status' => 'active',
        ]);

        $reminder = BillReminder::create([
            'user_id' => $owner->id,
            'service' => 'airtime',
            'label' => 'Line',
            'recipient' => '08031234567',
            'frequency' => 'monthly',
            'delivery_channel' => 'email',
            'remind_at' => now()->addDay(),
            'active' => true,
        ]);

        $priceAlert = PriceAlert::create([
            'user_id' => $owner->id,
            'network' => 'MTN',
            'threshold_price' => 250,
            'active' => true,
        ]);

        $stockAlert = StockAlert::create([
            'user_id' => $owner->id,
            'network' => 'MTN',
            'active' => true,
        ]);

        $this->withToken($ownerToken)
            ->postJson('/api/profile/delete')
            ->assertOk();

        $this->assertSoftDeleted('users', ['id' => $owner->id]);
        $this->assertSame(0, $owner->tokens()->count());
        $this->assertDatabaseHas('data_pins', [
            'user_id' => $owner->id,
            'status' => 'cancelled',
        ]);
        $this->assertSame('cancelled', $schedule->fresh()->status);
        $this->assertFalse((bool) $reminder->fresh()->active);
        $this->assertFalse((bool) $priceAlert->fresh()->active);
        $this->assertFalse((bool) $stockAlert->fresh()->active);

        $team = Team::find($teamId);
        $this->assertNotNull($team);
        $this->assertSame($member->id, $team->owner_id);

        $ownership = TeamMember::where('team_id', $teamId)
            ->where('user_id', $member->id)
            ->first();
        $this->assertSame('owner', $ownership->role);
        $this->assertFalse(
            TeamMember::where('team_id', $teamId)
                ->where('user_id', $owner->id)
                ->exists()
        );
    }

    public function test_loyalty_points_can_be_redeemed_for_wallet_credit(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $user->forceFill(['loyalty_points' => 500])->save();

        $this->withToken($token)
            ->getJson('/api/loyalty')
            ->assertOk()
            ->assertJsonPath('data.points', 500);

        $this->withToken($token)
            ->postJson('/api/loyalty/redeem', ['points' => 150])
            ->assertStatus(422);

        $this->withToken($token)
            ->postJson('/api/loyalty/redeem', ['points' => 200])
            ->assertOk()
            ->assertJsonPath('data.points', 300)
            ->assertJsonPath('data.balance', 10200);

        $this->assertSame(300, (int) $user->fresh()->loyalty_points);
        $this->assertSame(10200.0, (float) $user->wallet->fresh()->current_balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'channel' => 'loyalty',
            'amount' => 200,
        ]);
    }

    public function test_devices_can_be_registered_and_removed_for_push(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        $this->withToken($token)->postJson('/api/devices', [
            'token' => 'fcm-test-token',
            'platform' => 'android',
        ])->assertOk()
            ->assertJsonPath('data.platform', 'android');

        $this->assertDatabaseHas('device_tokens', [
            'user_id' => $user->id,
            'token' => 'fcm-test-token',
        ]);

        $this->withToken($token)->deleteJson('/api/devices', [
            'token' => 'fcm-test-token',
        ])->assertOk();

        $this->assertFalse(
            DeviceToken::where('token', 'fcm-test-token')->exists()
        );
    }

    public function test_notifications_include_a_mobile_route(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        UserNotification::create([
            'user_id' => $user->id,
            'type' => 'transaction',
            'title' => 'Payment received',
            'body' => 'Your payment was successful.',
            'url' => url('/account/transactions/123'),
        ]);

        $this->withToken($token)->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonPath('data.0.route', 'transaction/123');
    }

    public function test_admin_can_send_an_in_app_broadcast(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $target = User::factory()->create(['role' => 1, 'status' => 'active']);

        $service = app(BroadcastService::class);
        $campaign = $service->createCampaign([
            'name' => 'Push test',
            'channel' => 'in_app',
            'subject' => 'Tellar update',
            'body' => 'A new feature is available.',
            'audience' => 'all_contacts',
            'batch_size' => 10,
            'delay_min_ms' => 0,
            'delay_max_ms' => 0,
        ], $admin);

        $recipient = BroadcastCampaign::find($campaign->id)
            ->recipients()
            ->where('user_id', $target->id)
            ->first();

        $this->assertNotNull($recipient);
        $this->assertTrue($service->sendOne($campaign, $recipient));

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $target->id,
            'type' => 'broadcast',
            'title' => 'Tellar update',
        ]);
    }

    public function test_public_transaction_lookup_requires_order_id_or_reference(): void
    {
        Transaction::create([
            'user_id' => 0,
            'order_id' => 'GUEST-ORDER',
            'email' => 'guest@example.com',
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'GUEST-REF',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        foreach (['GUEST-ORDER', 'GUEST-REF'] as $term) {
            $this->getJson('/api/transactions/lookup?query='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('count', 1)
                ->assertJsonPath('transactions.0.order_id', 'GUEST-ORDER');
        }

        foreach (['guest@example.com', '08031234567'] as $privateTerm) {
            $this->getJson('/api/transactions/lookup?query='.urlencode($privateTerm))
                ->assertOk()
                ->assertJsonPath('count', 0);
        }

        $this->getJson('/api/transactions/lookup')->assertStatus(422);
    }

    public function test_authenticated_search_matches_email_phone_and_reference(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'MINE-ORDER',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'MINE-REF',
            'customer' => '08039999999',
            'paid_at' => now(),
        ]);

        foreach (['MINE-ORDER', 'MINE-REF', '08039999999', $user->email] as $term) {
            $this->withToken($token)
                ->getJson('/api/transactions/search?query='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('count', 1)
                ->assertJsonPath('transactions.0.order_id', 'MINE-ORDER');
        }
    }

    public function test_authenticated_data_purchase_debits_wallet_and_returns_success(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        Dataprice::create([
            'network' => 'MTN',
            'price' => 500,
            'originalPrice' => 500,
            'agentPrice' => 450,
            'productCode' => 'mtn-1gb',
            'datasize' => '1GB',
            'service_id' => 'mtn',
            'requestType' => 'data',
            'validity' => '30 Days',
        ]);

        Http::fake([
            '*' => Http::response([
                'statuscode' => '100',
                'orderid' => 'PROVIDER-DATA-123',
                'mobilenumber' => '08031234567',
            ]),
        ]);

        $response = $this->transactAs($user, $token)->postJson('/api/data', [
            'number' => '08031234567',
            'network' => 'MTN',
            'productCode' => 'mtn-1gb',
            'email' => 'customer@example.com',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'successful')
            ->assertJsonPath('transaction.status', 'successful')
            ->assertJsonPath('transaction.order_id', fn ($value) => is_string($value) && $value !== '');

        $this->assertSame(9500.0, (float) $user->wallet->fresh()->current_balance);
    }

    public function test_data_purchase_requires_a_known_plan(): void
    {
        [$user, $token] = $this->createUserWithWallet();

        $this->transactAs($user, $token)->postJson('/api/data', [
            'number' => '08031234567',
            'productCode' => 'missing-plan',
            'email' => 'customer@example.com',
        ])->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_data_purchase_without_token_falls_back_to_the_payment_gateway(): void
    {
        Dataprice::create([
            'network' => 'MTN',
            'price' => 500,
            'originalPrice' => 500,
            'agentPrice' => 450,
            'productCode' => 'mtn-1gb',
            'datasize' => '1GB',
            'service_id' => 'mtn',
            'requestType' => 'data',
            'validity' => '30 Days',
        ]);

        Http::fake([
            '*/transaction/initialize' => Http::response([
                'status' => true,
                'data' => ['authorization_url' => 'https://checkout.paystack.test/data'],
            ]),
        ]);

        $this->postJson('/api/data', [
            'number' => '08031234567',
            'network' => 'MTN',
            'productCode' => 'mtn-1gb',
            'email' => 'guest@example.com',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment_url', 'https://checkout.paystack.test/data');
    }

    public function test_electricity_providers_endpoint_lists_providers(): void
    {
        Electricity::create([
            'provider' => 'Ikeja Electric',
            'service_id' => 'test-electric-provider',
            'region' => 'Lagos',
        ]);

        $response = $this->getJson('/api/electric/providers')
            ->assertOk()
            ->assertJsonPath('success', true);

        $providers = collect($response->json('data'));
        $provider = $providers->firstWhere('service_id', 'test-electric-provider');

        $this->assertNotNull($provider);
        $this->assertSame('Ikeja Electric', $provider['provider']);
        $this->assertSame('Lagos', $provider['region']);
    }

    public function test_guest_dashboard_never_exposes_transaction_identifiers(): void
    {
        Transaction::create([
            'user_id' => 0,
            'order_id' => 'SECRET-ORDER-123',
            'email' => 'private@example.com',
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN 1GB Data Top Up',
            'reference' => 'SECRET-REFERENCE',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        $response = $this->getJson('/api/dashboard');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.name', 'My Boss 👑');

        $transactions = $response->json('data.transactions');

        $this->assertLessThanOrEqual(10, count($transactions));

        foreach ($transactions as $transaction) {
            $this->assertArrayNotHasKey('order_id', $transaction);
            $this->assertArrayNotHasKey('reference', $transaction);
            $this->assertArrayNotHasKey('email', $transaction);
            $this->assertArrayNotHasKey('customer', $transaction);
        }
    }

    public function test_signed_in_dashboard_returns_referral_code_from_referral_column(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $user->forceFill(['referral' => 'TELLAR7'])->save();

        $this->withToken($token)->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.user.referral_code', 'TELLAR7');
    }

    private function createUserWithWallet(): array
    {
        $user = User::factory()->create(['role' => 1, 'status' => 1]);
        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => 10000,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 10000,
        ]);

        return [$user, $user->createToken('api-test')->plainTextToken];
    }
}
