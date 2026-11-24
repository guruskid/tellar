<?php

namespace Tests\Feature;

use App\Models\Electricity;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ElectricityApiStatusTest extends TestCase
{
    use DatabaseTransactions;

    public function test_delivered_electricity_debits_wallet_and_returns_delivered_status(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $this->fakeProviderResponse('000', 'delivered');

        $response = $this->transactAs($user, $token)->postJson('/api/electric', $this->validPayload());

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'delivered')
            ->assertJsonPath('transaction.status', 'delivered');
        $this->assertSame(9000, (int) $user->wallet->fresh()->current_balance);
    }

    public function test_pending_electricity_debits_wallet_and_returns_processing_status(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $this->fakeProviderResponse('099', 'pending');

        $response = $this->transactAs($user, $token)->postJson('/api/electric', $this->validPayload());

        $response->assertStatus(202)
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('transaction.status', 'pending');
        $this->assertSame(9000, (int) $user->wallet->fresh()->current_balance);
    }

    public function test_failed_electricity_does_not_debit_wallet_and_returns_failed_status(): void
    {
        [$user, $token] = $this->createUserWithWallet();
        $this->fakeProviderResponse('001', 'failed');

        $response = $this->transactAs($user, $token)->postJson('/api/electric', $this->validPayload());

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('status', 'failed')
            ->assertJsonPath('transaction.status', 'failed');
        $this->assertSame(10000, (int) $user->wallet->fresh()->current_balance);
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
        Electricity::create([
            'provider' => 'Ikeja Electric',
            'service_id' => 'ikeja-electric',
            'region' => 'Lagos',
        ]);

        return [$user, $user->createToken('electricity-test')->plainTextToken];
    }

    private function fakeProviderResponse(string $code, string $status): void
    {
        Http::fake([
            '*' => Http::response([
                'code' => $code,
                'content' => [
                    'transactions' => [
                        'status' => $status,
                        'transactionId' => 'provider-transaction-123',
                        'unique_element' => '1234567890',
                    ],
                ],
            ]),
        ]);
    }

    private function validPayload(): array
    {
        return [
            'meternumber' => '1234567890',
            'provider' => 'Ikeja Electric',
            'amount' => 1000,
            'mobile' => '08012345678',
            'email' => 'customer@example.com',
        ];
    }
}
