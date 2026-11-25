<?php

namespace Tests\Feature;

use App\Mail\Mailer;
use App\Models\Airtimeprice;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\EsimPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // The whole file makes many requests in one minute; throttling is not
        // what these tests exercise, so keep assertions deterministic.
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_the_api_reports_its_version_and_not_found_errors_are_json(): void
    {
        $this->getJson('/api/v1')
            ->assertOk()
            ->assertJsonPath('data.api_version', 'v1')
            ->assertJsonPath('data.authentication.type', 'Bearer');

        $this->getJson('/api/v1/does-not-exist')
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'not_found');
    }

    public function test_guests_cannot_start_purchases_or_wallet_top_ups(): void
    {
        $requests = [
            ['/api/v1/purchases/airtime', [
                'phone' => '08012340001',
                'network' => 'MTN',
                'amount' => 100,
            ]],
            ['/api/v1/purchases/data', [
                'phone' => '08012340001',
                'plan_id' => 1,
            ]],
            ['/api/v1/purchases/electricity', [
                'meter_number' => '12345678',
                'provider' => 'IKEDC',
                'amount' => 1000,
                'phone' => '08012340001',
            ]],
            ['/api/v1/purchases/esim/1', []],
            ['/api/v1/wallet/top-up', ['amount' => 1000]],
        ];

        foreach ($requests as [$uri, $payload]) {
            $this->postJson($uri, $payload)
                ->assertUnauthorized()
                ->assertJsonPath('success', false);
        }
    }

    public function test_guests_can_start_electricity_checkout_through_the_gateway(): void
    {
        Electricity::create([
            'provider' => 'AEDC',
            'service_id' => 'abuja-electric',
            'region' => 'Abuja',
        ]);

        Http::fake([
            '*/transaction/initialize' => Http::response([
                'status' => true,
                'data' => ['authorization_url' => 'https://checkout.paystack.test/electric'],
            ]),
        ]);

        $this->postJson('/api/electric', [
            'meternumber' => '12345678901',
            'provider' => 'AEDC',
            'amount' => 1000,
            'mobile' => '08031234567',
            'email' => 'guest@example.com',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment_url', 'https://checkout.paystack.test/electric');
    }

    public function test_guests_can_start_airtime_and_data_checkout_through_the_gateway(): void
    {
        Airtimeprice::create([
            'network' => 'MTN',
            'service_id' => 'mtn',
            'service_type' => 'airtime',
        ]);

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
                'data' => ['authorization_url' => 'https://checkout.paystack.test/abc'],
            ]),
        ]);

        $this->postJson('/api/airtime', [
            'number' => '08031234567',
            'network' => 'mtn',
            'amount' => 500,
            'email' => 'guest@example.com',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment_url', 'https://checkout.paystack.test/abc');

        $this->postJson('/api/data', [
            'number' => '08031234567',
            'network' => 'MTN',
            'productCode' => 'mtn-1gb',
            'datasize' => '1GB',
            'email' => 'guest@example.com',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment_url', 'https://checkout.paystack.test/abc');
    }

    public function test_registration_sends_a_code_and_activation_returns_a_token(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada.api@example.com',
            'phone' => '08012340001',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.requires_verification', true)
            ->assertJsonStructure(['data' => ['verification' => ['payload', 'expires_at']]]);

        $user = User::where('email', 'ada.api@example.com')->firstOrFail();
        $this->assertSame('inactive', $user->status);
        $this->assertNotNull($user->wallet);

        $otp = null;
        Mail::assertSent(Mailer::class, function (Mailer $mail) use (&$otp) {
            $otp = $mail->mailData['OTP'] ?? null;

            return $otp !== null;
        });

        $verify = $this->postJson('/api/v1/auth/email/verify', [
            'payload' => $response->json('data.verification.payload'),
            'otp' => (string) $otp,
            'device_name' => 'phpunit',
        ]);

        $verify->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure(['data' => ['token', 'user' => ['id', 'email', 'wallet']]]);

        $this->assertSame('active', $user->fresh()->status);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_login_returns_a_bearer_token_for_an_active_user(): void
    {
        $user = User::factory()->create([
            'email' => 'signin.api@example.com',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'account' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonStructure(['data' => ['token', 'token_type']]);

        $this->withToken($response->json('data.token'))
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_invalid_credentials_and_missing_tokens_use_the_error_envelope(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'account' => 'nobody@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'invalid_credentials');

        $this->getJson('/api/v1/profile')
            ->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'unauthenticated');
    }

    public function test_forgot_password_response_does_not_disclose_account_existence(): void
    {
        Mail::fake();
        $user = User::factory()->create([
            'email' => 'known.v1.reset@example.com',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $known = $this->postJson('/api/v1/auth/forgot-password', ['account' => $user->email]);
        $unknown = $this->postJson('/api/v1/auth/forgot-password', ['account' => 'missing.v1.reset@example.com']);

        foreach ([$known, $unknown] as $response) {
            $response->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('message', 'If an account matches those details, a reset code has been sent.')
                ->assertJsonPath('data.requires_verification', true)
                ->assertJsonPath('data.verification.email', null)
                ->assertJsonStructure(['data' => ['verification' => ['payload', 'expires_at', 'expires_in']]]);
        }

        $knownPayload = $known->json('data.verification.payload');
        $unknownPayload = $unknown->json('data.verification.payload');
        $this->assertSame(strlen($knownPayload), strlen($unknownPayload));

        $this->postJson('/api/v1/auth/reset-password/verify', [
            'payload' => $unknownPayload,
            'otp' => '123456',
        ])->assertStatus(422)->assertJsonPath('code', 'otp_invalid');
    }

    public function test_validation_errors_use_the_error_envelope(): void
    {
        $this->postJson('/api/v1/auth/register', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'validation_failed')
            ->assertJsonStructure(['errors' => ['first_name', 'email', 'phone', 'password']]);
    }

    public function test_guest_dashboard_never_exposes_transaction_identifiers(): void
    {
        Transaction::create([
            'user_id' => 0,
            'order_id' => 'V1-SECRET-ORDER',
            'email' => 'private@example.com',
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN 1GB Data Top Up',
            'reference' => 'V1-SECRET-REFERENCE',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.authenticated', false);

        foreach ($response->json('data.transactions') as $transaction) {
            $this->assertArrayNotHasKey('order_id', $transaction);
            $this->assertArrayNotHasKey('reference', $transaction);
            $this->assertArrayNotHasKey('email', $transaction);
            $this->assertArrayNotHasKey('customer', $transaction);
        }
    }

    public function test_profile_wallet_and_transaction_endpoints_are_scoped_to_the_user(): void
    {
        [$user, $token] = $this->userWithWallet();

        $other = User::factory()->create(['status' => 'active']);
        Transaction::create([
            'user_id' => $other->id,
            'order_id' => 'OTHER-ORDER',
            'email' => $other->email,
            'status' => 'successful',
            'amount' => 100,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'OTHER-REF',
            'customer' => '08000000000',
            'paid_at' => now(),
        ]);

        $mine = Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'MINE-ORDER',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 500,
            'type' => 'MTN 1GB Data Top Up',
            'reference' => 'MINE-REF',
            'customer' => '08031234567',
            'paid_at' => now(),
        ]);

        $this->withToken($token)->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.wallet.balance', 10000);

        $this->withToken($token)->getJson('/api/v1/wallet')
            ->assertOk()
            ->assertJsonPath('data.balance', 10000);

        $this->withToken($token)->getJson('/api/v1/transactions')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.order_id', 'MINE-ORDER')
            ->assertJsonPath('meta.pagination.total', 1);

        $this->withToken($token)->getJson('/api/v1/transactions/MINE-ORDER')
            ->assertOk()
            ->assertJsonPath('data.id', $mine->id);

        $this->withToken($token)->getJson('/api/v1/transactions/OTHER-ORDER')
            ->assertStatus(404)
            ->assertJsonPath('code', 'transaction_not_found');
    }

    public function test_notifications_can_be_listed_and_marked_read(): void
    {
        [$user, $token] = $this->userWithWallet();

        $notification = UserNotification::create([
            'user_id' => $user->id,
            'type' => 'transaction',
            'title' => 'Purchase complete',
            'body' => 'Your data bundle is active.',
        ]);

        $this->withToken($token)->getJson('/api/v1/notifications')
            ->assertOk()
            ->assertJsonPath('meta.unread_count', 1)
            ->assertJsonPath('data.0.title', 'Purchase complete');

        $this->withToken($token)->postJson("/api/v1/notifications/{$notification->id}/read")
            ->assertOk()
            ->assertJsonPath('data.read', true);

        $this->assertNotNull($notification->fresh()->read_at);

        $this->withToken($token)->postJson('/api/v1/notifications/read-all')
            ->assertOk();
    }

    public function test_favourites_can_be_created_listed_and_deleted(): void
    {
        [$user, $token] = $this->userWithWallet();

        $created = $this->withToken($token)->postJson('/api/v1/favourites', [
            'label' => 'Home',
            'service' => 'data',
            'recipient' => '08031234567',
            'provider' => 'MTN',
        ])->assertCreated()
            ->assertJsonPath('data.label', 'Home');

        $id = $created->json('data.id');

        $this->withToken($token)->getJson('/api/v1/favourites')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)->deleteJson("/api/v1/favourites/{$id}")
            ->assertOk();

        $this->assertDatabaseMissing('saved_recipients', ['id' => $id]);
    }

    public function test_support_cases_can_be_opened_and_read(): void
    {
        [$user, $token] = $this->userWithWallet();

        $case = $this->withToken($token)->postJson('/api/v1/support-cases', [
            'subject' => 'Missing data bundle',
            'message' => 'I paid for a bundle but it has not arrived yet.',
        ])->assertCreated()
            ->assertJsonPath('data.status', 'open');

        $this->withToken($token)->getJson('/api/v1/support-cases')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)->getJson('/api/v1/support-cases/'.$case->json('data.id'))
            ->assertOk()
            ->assertJsonPath('data.subject', 'Missing data bundle');
    }

    public function test_kyc_submission_is_stored_and_updates_the_user_status(): void
    {
        Storage::fake('public');
        [$user, $token] = $this->userWithWallet();

        $this->withToken($token)->post('/api/v1/kyc', [
            'full_name' => 'Ada Lovelace',
            'id_type' => 'nin',
            'id_number' => '12345678901',
            'address' => '12 Analytical Engine Way',
            'document' => UploadedFile::fake()->image('id.jpg'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'submitted');

        $this->assertSame('submitted', $user->fresh()->kyc_status);

        $this->withToken($token)->getJson('/api/v1/kyc')
            ->assertOk()
            ->assertJsonPath('data.status', 'submitted')
            ->assertJsonPath('data.can_submit', false);
    }

    public function test_catalog_endpoints_return_networks_plans_providers_and_esims(): void
    {
        Airtimeprice::create(['network' => 'MTN', 'service_id' => 'mtn', 'service_type' => 'airtime']);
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
        Electricity::create(['provider' => 'Ikeja Electric', 'service_id' => 'ikeja', 'region' => 'Lagos']);
        EsimPlan::create([
            'provider' => 'sandbox',
            'code' => 'uk-1gb',
            'name' => 'UK 1GB',
            'country' => 'United Kingdom',
            'data_mb' => 1024,
            'validity_days' => 30,
            'price' => 2500,
            'active' => true,
        ]);

        $networks = $this->getJson('/api/v1/catalog/networks')
            ->assertOk()
            ->json('data');
        $this->assertNotNull(collect($networks)->firstWhere('network', 'MTN'));

        $plans = $this->getJson('/api/v1/catalog/data-plans')
            ->assertOk()
            ->json('data.plans');
        $plan = collect($plans)->firstWhere('product_code', 'mtn-1gb');
        $this->assertNotNull($plan);
        $this->assertSame('1GB', $plan['data_size']);

        $providers = $this->getJson('/api/v1/catalog/electricity-providers')
            ->assertOk()
            ->json('data');
        $this->assertNotNull(collect($providers)->firstWhere('provider', 'Ikeja Electric'));

        $esims = $this->getJson('/api/v1/catalog/esim-plans')
            ->assertOk()
            ->json('data');
        $this->assertNotNull(collect($esims)->firstWhere('name', 'UK 1GB'));
    }

    public function test_wallet_top_up_returns_a_payment_link(): void
    {
        [$user, $token] = $this->userWithWallet(0);

        Http::fake([
            '*' => Http::response([
                'status' => true,
                'data' => ['authorization_url' => 'https://checkout.paystack.test/topup'],
            ]),
        ]);

        $this->withToken($token)->postJson('/api/v1/wallet/top-up', ['amount' => 5000])
            ->assertOk()
            ->assertJsonPath('data.payment_url', 'https://checkout.paystack.test/topup')
            ->assertJsonStructure(['data' => ['order_id', 'amount', 'currency']]);
    }

    public function test_data_purchase_debits_the_wallet_and_records_the_transaction(): void
    {
        [$user, $token] = $this->userWithWallet();

        $plan = Dataprice::create([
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
                'orderid' => 'PROVIDER-DATA-V1',
                'mobilenumber' => '08031234567',
            ]),
        ]);

        $this->transactAs($user, $token)->postJson('/api/v1/purchases/data', [
            'phone' => '08031234567',
            'plan_id' => $plan->id,
            'network' => 'MTN',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.transaction.status', 'successful')
            ->assertJsonPath('data.wallet.balance', 9500);

        $this->assertSame(9500, (int) $user->wallet->fresh()->current_balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'status' => 'successful',
            'type' => '1GB MTN Data Top Up',
        ]);
    }

    public function test_airtime_purchase_debits_the_wallet_and_records_the_transaction(): void
    {
        [$user, $token] = $this->userWithWallet();

        Airtimeprice::create(['network' => 'MTN', 'service_id' => 'mtn', 'service_type' => 'airtime']);

        Http::fake([
            '*' => Http::response([
                'message' => 'success',
                'details' => ['status' => 'successful', 'trans_id' => 'AIR-V1-123'],
            ]),
        ]);

        $this->transactAs($user, $token)->postJson('/api/v1/purchases/airtime', [
            'phone' => '08031234567',
            'network' => 'mtn',
            'amount' => 1000,
        ])->assertOk()
            ->assertJsonPath('data.transaction.status', 'successful')
            ->assertJsonPath('data.wallet.balance', 9005);
    }

    public function test_failed_provider_response_refunds_the_wallet(): void
    {
        [$user, $token] = $this->userWithWallet();

        $plan = Dataprice::create([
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
            '*' => Http::response(['statuscode' => '200', 'orderid' => 'FAILED-1']),
        ]);

        $this->transactAs($user, $token)->postJson('/api/v1/purchases/data', [
            'phone' => '08031234567',
            'plan_id' => $plan->id,
        ])->assertStatus(422)
            ->assertJsonPath('code', 'purchase_failed');

        $this->assertSame(10000, (int) $user->wallet->fresh()->current_balance);
    }

    public function test_insufficient_wallet_balance_returns_402(): void
    {
        [$user, $token] = $this->userWithWallet(100);

        $plan = Dataprice::create([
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

        $this->transactAs($user, $token)->postJson('/api/v1/purchases/data', [
            'phone' => '08031234567',
            'plan_id' => $plan->id,
        ])->assertStatus(402)
            ->assertJsonPath('code', 'insufficient_funds');
    }

    public function test_an_esim_can_be_purchased_and_managed(): void
    {
        [$user, $token] = $this->userWithWallet(10000);

        $plan = EsimPlan::create([
            'provider' => 'sandbox',
            'code' => 'uk-1gb',
            'name' => 'UK 1GB',
            'country' => 'United Kingdom',
            'data_mb' => 1024,
            'validity_days' => 30,
            'price' => 2500,
            'active' => true,
        ]);

        $purchase = $this->transactAs($user, $token)->postJson('/api/v1/purchases/esim/'.$plan->id)
            ->assertCreated()
            ->assertJsonPath('data.status', 'active');

        $id = $purchase->json('data.id');
        $this->assertSame(7500, (int) $user->wallet->fresh()->current_balance);

        $this->withToken($token)->getJson('/api/v1/esims')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)->postJson("/api/v1/esims/{$id}/suspend")
            ->assertOk()
            ->assertJsonPath('data.status', 'suspended');

        $this->withToken($token)->postJson("/api/v1/esims/{$id}/resume")
            ->assertOk()
            ->assertJsonPath('data.status', 'active');
    }

    public function test_api_tokens_and_webhooks_are_managed_from_the_mobile_api(): void
    {
        [$user, $token] = $this->userWithWallet();

        $created = $this->withToken($token)->postJson('/api/v1/api-tokens', [
            'name' => 'Tablet',
            'abilities' => ['transactions:read'],
        ])->assertCreated()
            ->assertJsonPath('data.api_token.name', 'Tablet')
            ->assertJsonStructure(['data' => ['token', 'api_token' => ['id']]]);

        $this->withToken($token)->getJson('/api/v1/api-tokens')
            ->assertOk();

        $this->withToken($token)->deleteJson('/api/v1/api-tokens/'.$created->json('data.api_token.id'))
            ->assertOk();

        $webhook = $this->withToken($token)->postJson('/api/v1/webhooks', [
            'url' => 'https://example.com/tellar/webhook',
            'events' => ['transaction.status_changed'],
        ])->assertCreated()
            ->assertJsonStructure(['data' => ['secret', 'webhook' => ['id']]]);

        $this->withToken($token)->getJson('/api/v1/webhooks')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)->deleteJson('/api/v1/webhooks/'.$webhook->json('data.webhook.id'))
            ->assertOk();
    }

    public function test_api_usage_returns_aggregated_logs(): void
    {
        [$user, $token] = $this->userWithWallet();

        $this->withToken($token)->getJson('/api/v1/wallet')->assertOk();

        $this->withToken($token)->getJson('/api/v1/api-usage?days=7')
            ->assertOk()
            ->assertJsonPath('data.period_days', 7)
            ->assertJsonStructure(['data' => ['summary' => ['requests'], 'by_endpoint', 'tokens']]);
    }

    private function userWithWallet(int $balance = 10000): array
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => $balance,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => $balance,
        ]);

        return [$user, $user->createToken('api-v1-test')->plainTextToken];
    }
}
