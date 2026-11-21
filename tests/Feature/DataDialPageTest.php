<?php

namespace Tests\Feature;

use App\Models\DataDial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DataDialPageTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_datadial_page_and_ownership(): void
    {
        $owner = User::factory()->create(['role' => 1, 'status' => 'active']);
        $other = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($owner)->get(route('account.datadial'))->assertOk();
        $this->actingAs($owner)->get(url('account/profile'))->assertOk();

        $entry = DataDial::create([
            'user_id' => $owner->id,
            'call_number' => '08030000001',
            'data_number' => '08030000002',
            'network' => 'MTN',
            'data_plan' => '1GB',
            'dataservice' => '1',
            'dataproductcode' => 'P1',
        ]);

        $this->actingAs($other)
            ->delete(route('account.datadial.destroy', $entry->id))
            ->assertNotFound();

        $this->assertDatabaseHas('data_dials', ['id' => $entry->id]);

        $this->actingAs($owner)
            ->delete(route('account.datadial.destroy', $entry->id))
            ->assertOk();

        $this->assertDatabaseMissing('data_dials', ['id' => $entry->id]);
    }
}
