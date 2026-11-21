<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ReceiptSharingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_owner_receipt_page_offers_a_signed_share_link(): void
    {
        [$user, $transaction] = $this->createTransaction();

        $response = $this->actingAs($user)->get(route('account.transactions.receipt', $transaction->id));

        $response->assertOk()
            ->assertSee('Copy share link')
            ->assertSee('data-share-url=', false);

        $shareUrl = URL::temporarySignedRoute(
            'account.receipt.shared',
            now()->addMinutes(5),
            ['id' => $transaction->id]
        );

        $this->assertStringContainsString('signature=', $shareUrl);
    }

    public function test_shared_receipt_is_public_with_a_valid_signature_and_masks_the_recipient(): void
    {
        [, $transaction] = $this->createTransaction();

        $url = URL::temporarySignedRoute(
            'account.receipt.shared',
            now()->addMinutes(5),
            ['id' => $transaction->id]
        );

        $this->get($url)
            ->assertOk()
            ->assertSee('Shared receipt')
            ->assertSee('080******78')
            ->assertDontSee('08012345678')
            ->assertDontSee('id="copy-receipt-link"', false);
    }

    public function test_shared_receipt_rejects_requests_without_a_valid_signature(): void
    {
        [, $transaction] = $this->createTransaction();

        $this->get(route('account.receipt.shared', $transaction->id))
            ->assertStatus(403);
    }

    public function test_shared_receipt_rejects_an_expired_signature(): void
    {
        [, $transaction] = $this->createTransaction();

        $url = URL::temporarySignedRoute(
            'account.receipt.shared',
            now()->subMinute(),
            ['id' => $transaction->id]
        );

        $this->get($url)->assertStatus(403);
    }

    public function test_other_users_cannot_open_a_private_receipt(): void
    {
        [$owner, $transaction] = $this->createTransaction();
        $other = User::factory()->create(['role' => 1, 'status' => 1]);

        $this->actingAs($other)
            ->get(route('account.transactions.receipt', $transaction->id))
            ->assertNotFound();
    }

    private function createTransaction(): array
    {
        $user = User::factory()->create(['role' => 1, 'status' => 1]);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'TELLAR-RECEIPT-1',
            'email' => $user->email,
            'status' => 'successful',
            'amount' => 1000,
            'type' => 'MTN Airtime Top Up',
            'reference' => 'PROVIDER-REF-1',
            'customer' => '08012345678',
            'channel' => 'web',
            'paid_at' => now(),
        ]);

        return [$user, $transaction];
    }
}
