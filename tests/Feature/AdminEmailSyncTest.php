<?php

namespace Tests\Feature;

use App\Console\Commands\SyncSupportMailbox;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AdminEmailSyncTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_html_bodies_are_converted_to_readable_plain_text(): void
    {
        $command = app(SyncSupportMailbox::class);
        $method = new \ReflectionMethod($command, 'htmlToText');
        $method->setAccessible(true);

        $text = $method->invoke($command, <<<'HTML'
            <html>
            <head><style>.card { color: #0071cc; } body { background: #f4f8ff; }</style></head>
            <body>
                <h1>New Support Request</h1>
                <p>I'm trying to buy eSIM but it's not processing.</p>
                <ul><li>Name: Sunday</li><li>Email: sunday@example.com</li></ul>
            </body>
            </html>
            HTML);

        $this->assertStringNotContainsString('background', $text);
        $this->assertStringNotContainsString('color:', $text);
        $this->assertStringContainsString('New Support Request', $text);
        $this->assertStringContainsString("I'm trying to buy eSIM but it's not processing.", $text);
        $this->assertStringContainsString('• Name: Sunday', $text);
    }

    public function test_non_admins_cannot_trigger_a_mailbox_sync(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($user)
            ->post(route('admin.emails.sync'))
            ->assertForbidden();
    }

    public function test_admin_email_center_shows_the_sync_control(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);

        $this->actingAs($admin)
            ->get(route('admin.emails'))
            ->assertOk()
            ->assertSee('Sync mailbox')
            ->assertSee('Mailbox');
    }

    public function test_admin_can_trigger_a_mailbox_sync(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);

        Artisan::shouldReceive('call')
            ->once()
            ->with('app:sync-support-mailbox')
            ->andReturn(0);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('Synced [INBOX]: scanned 3, imported 2 new message(s).');

        $this->actingAs($admin)
            ->post(route('admin.emails.sync'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Synced [INBOX]: scanned 3, imported 2 new message(s).');
    }
}
