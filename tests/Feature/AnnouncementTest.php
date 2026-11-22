<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    public function test_guests_receive_the_newest_live_announcement_for_their_audience(): void
    {
        Announcement::create([
            'title' => 'Old news',
            'body' => 'This should not be returned.',
            'audience' => 'all',
            'active' => true,
        ]);

        $guest = Announcement::create([
            'title' => 'Guest welcome',
            'body' => 'Welcome to Tellar.',
            'audience' => 'guests',
            'active' => true,
        ]);

        Announcement::create([
            'title' => 'User only',
            'body' => 'Signed-in users only.',
            'audience' => 'users',
            'active' => true,
        ]);

        $this->getJson('/api/announcements/active')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $guest->id)
            ->assertJsonPath('data.title', 'Guest welcome');
    }

    public function test_authenticated_users_receive_user_announcements(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        Announcement::create([
            'title' => 'Guest only',
            'body' => 'Guests only.',
            'audience' => 'guests',
            'active' => true,
        ]);

        $announcement = Announcement::create([
            'title' => 'New feature',
            'body' => 'Try scheduled purchases.',
            'audience' => 'users',
            'active' => true,
        ]);

        $this->actingAs($user)
            ->getJson('/api/announcements/active')
            ->assertOk()
            ->assertJsonPath('data.id', $announcement->id)
            ->assertJsonPath('data.title', 'New feature');
    }

    public function test_paused_scheduled_and_expired_announcements_are_hidden(): void
    {
        Announcement::create([
            'title' => 'Paused',
            'body' => 'Paused.',
            'audience' => 'all',
            'active' => false,
        ]);

        Announcement::create([
            'title' => 'Scheduled',
            'body' => 'Starts later.',
            'audience' => 'all',
            'active' => true,
            'starts_at' => now()->addDay(),
        ]);

        Announcement::create([
            'title' => 'Expired',
            'body' => 'Ended yesterday.',
            'audience' => 'all',
            'active' => true,
            'ends_at' => now()->subDay(),
        ]);

        $this->getJson('/api/announcements/active')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data', null);
    }

    public function test_admin_can_publish_pause_and_delete_announcements(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Holiday hours',
                'body' => 'Support closes at 4pm on Friday.',
                'audience' => 'all',
            ])
            ->assertRedirect();

        $announcement = Announcement::where('title', 'Holiday hours')->firstOrFail();
        $this->assertTrue($announcement->active);
        $this->assertSame($admin->id, $announcement->created_by);

        $this->actingAs($admin)
            ->post(route('admin.announcements.toggle', $announcement->id))
            ->assertRedirect();
        $this->assertFalse($announcement->refresh()->active);

        $this->actingAs($admin)
            ->delete(route('admin.announcements.destroy', $announcement->id))
            ->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_non_admin_users_cannot_manage_announcements(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $announcement = Announcement::create([
            'title' => 'Live',
            'body' => 'Live.',
            'audience' => 'all',
            'active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('admin.announcements'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.announcements.store'), [
                'title' => 'Nope',
                'body' => 'Nope.',
                'audience' => 'all',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.announcements.destroy', $announcement->id))
            ->assertForbidden();
    }
}
