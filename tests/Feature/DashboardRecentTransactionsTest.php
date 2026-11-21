<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardRecentTransactionsTest extends TestCase
{
    use DatabaseTransactions;

    private function verifiedUser(int $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => 'active',
            'whatsappNumber' => fake()->unique()->numerify('080########'),
            'is_whatsapp_verified' => '1',
        ]);
    }

    private function transactionFor(User $user, string $orderId): Transaction
    {
        return Transaction::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'email' => $user->email,
            'status' => 'success',
            'amount' => '500',
            'type' => 'Airtime Top Up',
            'reference' => 'REF-'.$orderId,
            'customer' => $user->number ?: '08000000000',
            'paid_at' => now()->toDateTimeString(),
        ]);
    }

    public function test_user_recent_transactions_scroll_on_the_dashboard(): void
    {
        $user = $this->verifiedUser(1);
        $this->transactionFor($user, 'USER-TX-1');

        $this->actingAs($user)
            ->get(route('account'))
            ->assertOk()
            ->assertSee('Recent Transactions')
            ->assertSee('dashboard-transactions-scroll', false)
            ->assertSee('data-auto-scroll', false)
            ->assertSee('USER-TX-1');
    }

    public function test_admin_recent_transactions_scroll_on_the_dashboard(): void
    {
        $admin = $this->verifiedUser(2);
        $customer = $this->verifiedUser(1);
        $this->transactionFor($customer, 'ADMIN-TX-1');

        $this->actingAs($admin)
            ->get(route('account'))
            ->assertOk()
            ->assertSee('Recent Transactions')
            ->assertSee('dashboard-transactions-scroll', false)
            ->assertSee('data-auto-scroll', false)
            ->assertSee('ADMIN-TX-1');
    }
}
