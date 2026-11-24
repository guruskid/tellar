<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BirthdayTest extends TestCase
{
    use DatabaseTransactions;

    public function test_eligible_customers_receive_a_birthday_gift_once_per_year(): void
    {
        Mail::fake();

        $user = $this->createCustomer(now()->subYears(2), now());

        $this->artisan('app:send-birthday-greetings')->assertExitCode(0);

        $this->assertSame(1000.0, (float) $user->wallet->fresh()->current_balance);
        $this->assertNotNull($user->fresh()->birthday_greeting_sent_at);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'Birthday Gift',
            'amount' => 1000,
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'type' => 'birthday',
        ]);

        $this->artisan('app:send-birthday-greetings')->assertExitCode(0);

        $this->assertSame(1000.0, (float) $user->wallet->fresh()->current_balance);
        $this->assertSame(1, Transaction::where('user_id', $user->id)
            ->where('type', 'Birthday Gift')
            ->count());
        $this->assertSame(1, UserNotification::where('user_id', $user->id)
            ->where('type', 'birthday')
            ->count());
    }

    public function test_customers_under_one_year_do_not_receive_a_birthday_gift(): void
    {
        Mail::fake();

        $user = $this->createCustomer(now()->subMonths(2), now());

        $this->artisan('app:send-birthday-greetings')->assertExitCode(0);

        $this->assertSame(0.0, (float) $user->wallet->fresh()->current_balance);
        $this->assertNull($user->fresh()->birthday_greeting_sent_at);
        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'type' => 'Birthday Gift',
        ]);
    }

    public function test_customers_without_a_birthday_are_skipped(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'date_of_birth' => null,
            'notify_email' => false,
            'notify_whatsapp' => false,
        ]);
        $user->forceFill(['created_at' => now()->subYears(2)])->save();
        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => 0,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 0,
        ]);

        $this->artisan('app:send-birthday-greetings')->assertExitCode(0);

        $this->assertSame(0.0, (float) $user->wallet->fresh()->current_balance);
    }

    public function test_customers_can_save_their_date_of_birth(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $token = $user->createToken('birthday-test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/profile/update', ['date_of_birth' => '1995-05-10'])
            ->assertOk();

        $this->assertSame('1995-05-10', $user->fresh()->date_of_birth?->toDateString());

        $this->withToken($token)
            ->postJson('/api/profile/update', ['date_of_birth' => now()->addDay()->toDateString()])
            ->assertStatus(422);
    }

    private function createCustomer($createdAt, $birthday): User
    {
        $user = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'date_of_birth' => $birthday->toDateString(),
            'notify_email' => false,
            'notify_whatsapp' => false,
        ]);
        $user->forceFill(['created_at' => $createdAt])->save();

        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => 0,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 0,
        ]);

        return $user->fresh();
    }
}
