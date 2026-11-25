<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SquadPaymentVerificationTest extends TestCase
{
    public function test_api_level_success_does_not_fulfil_a_pending_squad_transaction(): void
    {
        config([
            'services.squad.base_url' => 'https://squad.test',
            'services.squad.secret_key' => 'test-secret',
        ]);
        Http::fake([
            'squad.test/transaction/verify/*' => Http::response([
                'status' => 200,
                'success' => true,
                'message' => 'Success',
                'data' => [
                    'transaction_ref' => 'SQ-PENDING-1',
                    'transaction_status' => 'Pending',
                    'transaction_amount' => 10000,
                ],
            ]),
        ]);

        $this->get('/payment/squad?reference=SQ-PENDING-1')
            ->assertOk()
            ->assertViewIs('settle.payment-pending');
    }

    public function test_squad_verification_rejects_a_different_returned_reference(): void
    {
        config([
            'services.squad.base_url' => 'https://squad.test',
            'services.squad.secret_key' => 'test-secret',
        ]);
        Http::fake([
            'squad.test/transaction/verify/*' => Http::response([
                'status' => 200,
                'success' => true,
                'message' => 'Success',
                'data' => [
                    'transaction_ref' => 'SQ-OTHER-2',
                    'transaction_status' => 'Success',
                    'transaction_amount' => 10000,
                ],
            ]),
        ]);

        $this->get('/payment/squad?reference=SQ-REQUESTED-1')
            ->assertOk()
            ->assertViewIs('settle.payment-failure');
    }
}
