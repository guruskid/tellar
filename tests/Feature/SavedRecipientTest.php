<?php

namespace Tests\Feature;

use App\Models\SavedRecipient;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SavedRecipientTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    private function user(): User
    {
        return User::factory()->create(['role' => 1, 'status' => 'active']);
    }

    public function test_guests_cannot_manage_favourites(): void
    {
        $this->get(route('account.favorites'))->assertRedirect();
        $this->post(route('account.favorites.store'), [
            'label' => 'Home',
            'service' => 'airtime',
            'recipient' => '08031234567',
        ])->assertRedirect();
    }

    public function test_user_can_save_and_see_a_favourite(): void
    {
        $user = $this->user();

        $this->actingAs($user)->post(route('account.favorites.store'), [
            'label' => 'Home line',
            'service' => 'airtime',
            'recipient' => '08031234567',
            'provider' => 'MTN',
        ])->assertRedirect(route('account.favorites'));

        $this->assertDatabaseHas('saved_recipients', [
            'user_id' => $user->id,
            'label' => 'Home line',
            'service' => 'airtime',
            'recipient' => '08031234567',
            'provider' => 'MTN',
        ]);

        $this->actingAs($user)->get(route('account.favorites'))
            ->assertOk()
            ->assertSee('Home line')
            ->assertSee('08031234567');
    }

    public function test_favourite_validation_rejects_a_bad_service_or_number(): void
    {
        $user = $this->user();

        $this->actingAs($user)->post(route('account.favorites.store'), [
            'label' => 'Bad',
            'service' => 'cable',
            'recipient' => 'abc',
        ])->assertSessionHasErrors(['service', 'recipient']);

        $this->actingAs($user)->post(route('account.favorites.store'), [
            'label' => 'Short meter',
            'service' => 'electricity',
            'recipient' => '123',
        ])->assertSessionHasErrors(['recipient']);

        $this->assertSame(0, SavedRecipient::where('user_id', $user->id)->count());
    }

    public function test_favourites_are_private_to_their_owner(): void
    {
        $owner = $this->user();
        $other = $this->user();

        $favourite = SavedRecipient::create([
            'user_id' => $owner->id,
            'label' => 'Owner only',
            'service' => 'data',
            'recipient' => '08031234567',
            'provider' => 'MTN',
        ]);

        $this->actingAs($other)->get(route('account.favorites.use', $favourite->id))->assertNotFound();
        $this->actingAs($other)->delete(route('account.favorites.destroy', $favourite->id))->assertNotFound();

        $this->assertDatabaseHas('saved_recipients', ['id' => $favourite->id]);
    }

    public function test_buy_again_loads_the_recipient_for_the_purchase_pages(): void
    {
        $user = $this->user();
        $favourite = SavedRecipient::create([
            'user_id' => $user->id,
            'label' => 'Home',
            'service' => 'data',
            'recipient' => '08031234567',
            'provider' => '9mobile',
        ]);

        $this->actingAs($user)->get(route('account.favorites.use', $favourite->id))
            ->assertRedirect(route('home'))
            ->assertSessionHas('saved_purchase', [
                'service' => 'data',
                'recipient' => '08031234567',
                'provider' => '9mobile',
            ]);

        // The home page pulls the saved purchase and prefills the correct form.
        $this->actingAs($user)->withSession(['saved_purchase' => [
            'service' => 'data',
            'recipient' => '08031234567',
            'provider' => '9mobile',
        ]])->get(route('home'))
            ->assertOk()
            ->assertSee('08031234567');
    }

    public function test_user_can_delete_their_own_favourite(): void
    {
        $user = $this->user();
        $favourite = SavedRecipient::create([
            'user_id' => $user->id,
            'label' => 'Old number',
            'service' => 'airtime',
            'recipient' => '08031234567',
        ]);

        $this->actingAs($user)->delete(route('account.favorites.destroy', $favourite->id))
            ->assertRedirect(route('account.favorites'));

        $this->assertDatabaseMissing('saved_recipients', ['id' => $favourite->id]);
    }
}
