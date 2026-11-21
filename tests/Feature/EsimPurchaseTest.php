<?php

namespace Tests\Feature;

use App\Models\EsimPlan;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EsimPurchaseTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_purchase_esim_and_receive_number(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $user = User::factory()->create(['role' => 1, 'status' => 1]);
        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => 100,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 100,
        ]);

        $plan = EsimPlan::firstOrFail();

        $this->actingAs($user)
            ->post(route('esim.purchase', $plan->id))
            ->assertRedirect();

        $esim = \App\Models\Esim::where('user_id', $user->id)->latest('id')->firstOrFail();

        $this->assertSame('active', $esim->status);
        $this->assertNotEmpty($esim->msisdn);
        $this->assertNotEmpty($esim->iccid);
        $this->assertNotEmpty($esim->qr_code_url);
        $this->assertSame($plan->id, $esim->esim_plan_id);
        $this->assertEqualsWithDelta((float) $plan->price, (float) $esim->price, 0.001);

        $this->assertLessThan(100, (float) $user->wallet->fresh()->current_balance);
    }

    public function test_esim_catalog_page_lists_plans(): void
    {
        $response = $this->get(route('esim'));
        $response->assertOk()->assertSee('Available eSIM plans');
    }

    public function test_user_can_view_own_esim_details(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 1]);
        Wallet::create([
            'user_id' => $user->id,
            'current_balance' => 100,
            'previous_balance' => 0,
            'first_deposit' => 0,
            'last_deposit' => 0,
            'last_withdrawal' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
            'total_earnings' => 0,
            'total_balance' => 100,
        ]);

        $plan = EsimPlan::firstOrFail();
        $esim = app(\App\Services\EsimService::class)->purchase($user, $plan);

        $this->actingAs($user)
            ->get(route('account.esims.show', $esim->id))
            ->assertOk()
            ->assertSee($esim->msisdn)
            ->assertSee('Install your eSIM');
    }
}
