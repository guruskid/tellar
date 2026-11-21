<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class NavPageSmokeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sidebar_pages_render_for_admin_and_user(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $paths = [
            '/account',
            '/account/profile',
            '/account/notifications',
            '/account/transactions',
            '/account/history',
            '/account/datapin',
            '/account/datadial',
            '/account/esims',
            '/account/whatsapp',
            '/account/reminders',
            '/account/scheduled-purchases',
            '/account/price-alerts',
            '/account/stock-alerts',
            '/account/canned-responses',
            '/account/favorites',
            '/account/loyalty',
            '/account/referrals',
            '/account/promo',
            '/account/teams',
            '/account/support-cases',
            '/account/users',
            '/account/operations',
            '/account/audit',
            '/account/reconciliation',
            '/account/slider',
            '/account/promo-codes',
            '/account/esims/admin',
            '/account/esim-plans/admin',
            '/account/support-cases/all',
            '/account/emails',
            '/account/kyc/admin',
            '/account/refunds',
            '/account/provider-costs',
            '/account/broadcasts',
        ];

        $failures = [];

        foreach ([$admin, $user] as $actor) {
            foreach ($paths as $path) {
                $response = $this->actingAs($actor)->get($path);
                if ($response->getStatusCode() >= 500) {
                    $failures[] = $actor->role . ' ' . $path . ' => ' . $response->getStatusCode();
                }
            }
        }

        $this->assertSame([], $failures, implode("\n", $failures));
    }
}
