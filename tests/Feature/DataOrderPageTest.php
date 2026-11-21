<?php

namespace Tests\Feature;

use App\Models\Dataprice;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class DataOrderPageTest extends TestCase
{
    use DatabaseTransactions;

    public function test_data_order_page_loads_with_a_valid_data_plan(): void
    {
        Dataprice::create([
            'network' => 'MTN',
            'price' => 500,
            'originalPrice' => 500,
            'agentPrice' => 450,
            'productCode' => 'mtn-1gb',
            'datasize' => '1GB',
            'service_id' => 'mtn-1gb-service',
            'requestType' => 'data',
            'validity' => '30 Days',
        ]);

        $response = $this->call('GET', '/data', [
            'datanumber' => '08031234567',
            'datanetwork' => urlencode(Crypt::encrypt('mtn-1gb')),
            'dataservice' => 'mtn-1gb-service',
            'dataamount' => 500,
            'dataemail' => 'user@example.com',
        ]);

        $response->assertStatus(200)
            ->assertSee('1GB');
    }
}
