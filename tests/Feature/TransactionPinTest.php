<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class TransactionPinTest extends TestCase
{
    use DatabaseTransactions;

    public function test_users_without_a_pin_are_blocked_from_transactions(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('pin-test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/airtime', [])
            ->assertStatus(428)
            ->assertJsonPath('code', 'transaction_pin_not_set');
    }

    public function test_users_can_create_and_verify_a_transaction_pin(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('pin-test')->plainTextToken;
        RateLimiter::clear('transaction-pin:'.$user->id);

        $this->withToken($token)
            ->getJson('/api/transaction-pin')
            ->assertOk()
            ->assertJsonPath('data.is_set', false);

        $this->withToken($token)
            ->postJson('/api/transaction-pin', [
                'pin' => '1234',
                'pin_confirmation' => '1234',
            ])
            ->assertOk()
            ->assertJsonPath('data.is_set', true);

        $this->assertTrue(Hash::check('1234', $user->fresh()->transaction_pin_hash));

        $this->withToken($token)
            ->postJson('/api/transaction-pin/verify', ['pin' => '1234'])
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/transaction-pin/verify', ['pin' => '9999'])
            ->assertStatus(403)
            ->assertJsonPath('code', 'invalid_transaction_pin');
    }

    public function test_pin_attempts_are_locked_after_five_failures(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('pin-test')->plainTextToken;
        $this->setTransactionPin($user);
        RateLimiter::clear('transaction-pin:'.$user->id);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withToken($token)
                ->postJson('/api/transaction-pin/verify', ['pin' => '9999'])
                ->assertStatus(403);
        }

        $this->withToken($token)
            ->postJson('/api/transaction-pin/verify', ['pin' => '1234'])
            ->assertStatus(429)
            ->assertJsonPath('code', 'transaction_pin_locked');
    }

    public function test_changing_a_pin_requires_the_current_pin(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('pin-test')->plainTextToken;
        $this->setTransactionPin($user);
        RateLimiter::clear('transaction-pin:'.$user->id);

        $this->withToken($token)
            ->postJson('/api/transaction-pin', [
                'pin' => '5678',
                'pin_confirmation' => '5678',
            ])
            ->assertStatus(422)
            ->assertJsonPath('code', 'current_pin_required');

        $this->withToken($token)
            ->postJson('/api/transaction-pin', [
                'pin' => '5678',
                'pin_confirmation' => '5678',
                'current_pin' => '9999',
            ])
            ->assertStatus(403)
            ->assertJsonPath('code', 'invalid_transaction_pin');

        $this->withToken($token)
            ->postJson('/api/transaction-pin', [
                'pin' => '5678',
                'pin_confirmation' => '5678',
                'current_pin' => '1234',
            ])
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/transaction-pin/verify', ['pin' => '5678'])
            ->assertOk();
    }

    public function test_wrong_pin_is_rejected_by_transaction_middleware(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('pin-test')->plainTextToken;
        $this->setTransactionPin($user);
        RateLimiter::clear('transaction-pin:'.$user->id);

        $this->withToken($token)
            ->postJson('/api/airtime', [])
            ->assertStatus(428)
            ->assertJsonPath('code', 'transaction_pin_required');

        $this->withToken($token)
            ->withHeader('X-Transaction-PIN', '9999')
            ->postJson('/api/airtime', [])
            ->assertStatus(403)
            ->assertJsonPath('code', 'invalid_transaction_pin');
    }
}
