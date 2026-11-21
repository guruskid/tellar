<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TransactionStatusPageTest extends TestCase
{
    use DatabaseTransactions;

    private function transaction(array $attributes = []): Transaction
    {
        return Transaction::create(array_merge([
            'user_id' => 0,
            'order_id' => 'TXN-' . uniqid(),
            'email' => 'buyer@example.com',
            'status' => 'success',
            'amount' => '500',
            'type' => 'MTN Airtime top up',
            'reference' => 'REF-' . uniqid(),
            'customer' => '08031234567',
            'paid_at' => now()->toDateTimeString(),
            'channel' => 'wallet',
        ], $attributes));
    }

    public function test_guests_can_open_the_status_page_and_see_the_public_feed(): void
    {
        $transaction = $this->transaction([
            'order_id' => 'LIVE-ORDER-0001',
            'email' => 'private@example.com',
            'customer' => '08039998888',
        ]);

        $this->get(route('status'))
            ->assertOk()
            ->assertSee('Check your transaction')
            ->assertSee('Latest transaction activity')
            ->assertSee('MTN Airtime top up')
            // The public feed must not expose the full ID or contact details.
            ->assertDontSee('LIVE-ORDER-0001')
            ->assertDontSee('private@example.com')
            ->assertDontSee('08039998888')
            ->assertSee('LIVE');
    }

    public function test_guests_can_look_up_a_transaction_by_order_id(): void
    {
        $transaction = $this->transaction([
            'order_id' => 'TXN-LOOKUP-123',
            'reference' => 'PROVIDER-REF-777',
            'customer' => '08031234567',
        ]);

        $this->get(route('search', ['transid' => 'TXN-LOOKUP-123']))
            ->assertOk()
            ->assertSee('Results for')
            ->assertSee('TXN-LOOKUP-123')
            ->assertSee('MTN Airtime top up')
            ->assertSee('Successful')
            ->assertSee('PROVIDER-REF-777')
            ->assertSee('08031234567')
            ->assertSee('Transaction timeline');
    }

    public function test_guests_can_look_up_all_transactions_for_an_email(): void
    {
        $this->transaction([
            'order_id' => 'TXN-EMAIL-001',
            'email' => 'same@example.com',
            'type' => 'MTN Airtime top up',
        ]);
        $this->transaction([
            'order_id' => 'TXN-EMAIL-002',
            'email' => 'same@example.com',
            'type' => 'GLO Data top up',
        ]);

        $this->get(route('search', ['transid' => 'same@example.com']))
            ->assertOk()
            ->assertSee('TXN-EMAIL-001')
            ->assertSee('TXN-EMAIL-002')
            ->assertSee('2 transactions found');
    }

    public function test_guests_can_look_up_a_transaction_by_phone_or_meter(): void
    {
        $this->transaction([
            'order_id' => 'TXN-PHONE-001',
            'customer' => '08035554444',
            'type' => 'MTN Data top up',
        ]);

        $this->get(route('search', ['transid' => '08035554444']))
            ->assertOk()
            ->assertSee('TXN-PHONE-001')
            ->assertSee('08035554444');
    }

    public function test_search_requires_a_query_and_handles_unknown_values(): void
    {
        $this->get(route('search'))
            ->assertSessionHasErrors('transid');

        $this->get(route('search', ['transid' => 'DOES-NOT-EXIST']))
            ->assertOk()
            ->assertSee('No transaction found')
            ->assertSee('DOES-NOT-EXIST');
    }

    public function test_signed_in_users_see_their_own_recent_transactions_with_details(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $other = User::factory()->create(['role' => 1, 'status' => 'active']);

        $own = $this->transaction([
            'user_id' => $user->id,
            'order_id' => 'TXN-MINE-0001',
            'email' => $user->email,
            'type' => 'MTN Data top up',
            'status' => 'pending',
        ]);
        $otherTransaction = $this->transaction([
            'user_id' => $other->id,
            'order_id' => 'TXN-OTHER-0002',
            'email' => $other->email,
            'type' => 'Ikeja Electricity top up',
        ]);

        $own->recordEvent('status_changed', 'Status updated to Pending', 'The provider has not confirmed yet.');

        $this->actingAs($user)
            ->get(route('status'))
            ->assertOk()
            ->assertSee('Your recent transactions')
            ->assertSee('TXN-MINE-0001')
            ->assertSee('MTN Data top up')
            ->assertSee('Processing')
            ->assertSee('Status updated to Pending')
            // Full IDs for another user must never appear.
            ->assertDontSee('TXN-OTHER-0002');
    }
}
