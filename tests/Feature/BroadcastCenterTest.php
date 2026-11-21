<?php

namespace Tests\Feature;

use App\Models\BroadcastCampaign;
use App\Models\BroadcastRecipient;
use App\Models\BroadcastTemplate;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BroadcastCenterTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        config([
            'tellar.broadcast.quiet_hours.enabled' => false,
            'tellar.broadcast.channels.email.delay_min_ms' => 0,
            'tellar.broadcast.channels.email.delay_max_ms' => 0,
            'tellar.broadcast.channels.whatsapp.delay_min_ms' => 0,
            'tellar.broadcast.channels.whatsapp.delay_max_ms' => 0,
            'tellar.broadcast.channels.telegram.delay_min_ms' => 0,
            'tellar.broadcast.channels.telegram.delay_max_ms' => 0,
        ]);
    }

    public function test_admin_can_create_an_email_broadcast_with_recipients(): void
    {
        $admin = $this->createAdmin();
        $recipient = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'email_verified_at' => now(),
            'notify_email' => true,
            'marketing_unsubscribed_at' => null,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.broadcasts.store'), [
            'name' => 'Welcome broadcast',
            'channel' => 'email',
            'subject' => 'Hello {{first_name}}',
            'body' => 'Hi {{name}}, welcome to Tellar.',
            'audience' => 'all_contacts',
        ]);

        $response->assertRedirect(route('admin.broadcasts'));

        $campaign = BroadcastCampaign::where('name', 'Welcome broadcast')->firstOrFail();
        $this->assertSame('queued', $campaign->status);
        $this->assertGreaterThanOrEqual(1, $campaign->total_recipients);
        $this->assertContains($recipient->email, BroadcastRecipient::where('campaign_id', $campaign->id)->pluck('destination')->all());
    }

    public function test_email_broadcast_command_sends_and_marks_recipients_sent(): void
    {
        Mail::fake();
        $admin = $this->createAdmin();

        $recipient = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'email_verified_at' => now(),
            'notify_email' => true,
            'marketing_unsubscribed_at' => null,
        ]);

        $campaign = $this->serviceCreate($admin, 'email', 'email body');

        $this->artisan('app:send-broadcasts')->assertExitCode(0);

        $recipientRow = BroadcastRecipient::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertSame('sent', $recipientRow->status);
        $this->assertNotNull($recipientRow->sent_at);

        Mail::assertSent(\App\Mail\Mailer::class, function ($mail) use ($recipient) {
            return $mail->hasTo($recipient->email);
        });

        $campaign->refresh();
        $this->assertSame('completed', $campaign->status);
        $this->assertSame($campaign->total_recipients, $campaign->sent_count);
        $this->assertGreaterThanOrEqual(1, $campaign->sent_count);
    }

    public function test_whatsapp_broadcast_uses_plain_text_gateway(): void
    {
        Http::fake([
            '*' => Http::response(['status' => 'success'], 200),
        ]);

        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'whatsappNumber' => '08012345678',
            'notify_whatsapp' => true,
        ]);

        $campaign = $this->serviceCreate($admin, 'whatsapp', 'Hello {{first_name}}');

        $this->artisan('app:send-broadcasts')->assertExitCode(0);

        $row = BroadcastRecipient::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertSame('sent', $row->status);
        $this->assertSame('2348012345678', $row->destination);
    }

    public function test_telegram_broadcast_sends_plain_text(): void
    {
        Http::fake([
            '*' => Http::response(['ok' => true], 200),
        ]);

        $admin = $this->createAdmin();

        User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'telegram_id' => '998877',
            'notify_telegram' => true,
        ]);

        $campaign = $this->serviceCreate($admin, 'telegram', 'Telegram hello');

        $this->artisan('app:send-broadcasts')->assertExitCode(0);

        $row = BroadcastRecipient::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertSame('sent', $row->status);
        $this->assertSame('998877', $row->destination);
    }

    public function test_non_admin_cannot_access_broadcast_center(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);

        $this->actingAs($user)->get(route('admin.broadcasts'))->assertForbidden();
    }

    public function test_pause_resume_and_cancel_broadcast(): void
    {
        $admin = $this->createAdmin();

        User::factory()->create([
            'role' => 1,
            'status' => 'active',
            'email_verified_at' => now(),
            'notify_email' => true,
        ]);

        $campaign = $this->serviceCreate($admin, 'email', 'body');

        $this->actingAs($admin)->post(route('admin.broadcasts.pause', $campaign->id))->assertRedirect();
        $this->assertSame('paused', $campaign->fresh()->status);

        $this->actingAs($admin)->post(route('admin.broadcasts.resume', $campaign->id))->assertRedirect();
        $this->assertSame('queued', $campaign->fresh()->status);

        $this->actingAs($admin)->post(route('admin.broadcasts.cancel', $campaign->id))->assertRedirect();
        $this->assertSame('cancelled', $campaign->fresh()->status);
        $this->assertSame('skipped', BroadcastRecipient::where('campaign_id', $campaign->id)->first()->status);
    }

    public function test_template_can_be_saved(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('admin.broadcasts.templates.store'), [
            'name' => 'Greeting',
            'channel' => 'email',
            'subject' => 'Hi',
            'body' => 'Hello {{name}}',
            'active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('broadcast_templates', [
            'name' => 'Greeting',
            'channel' => 'email',
        ]);
    }

    public function test_uploaded_csv_contacts_are_imported(): void
    {
        $admin = $this->createAdmin();

        $csv = "name,email\nAlice,alice@example.com\nBob,bob@example.com\n";
        $relative = 'broadcasts/test-contacts.csv';
        \Illuminate\Support\Facades\Storage::disk('local')->put($relative, $csv);

        $campaign = $this->serviceCreateUploaded($admin, 'email', 'email body', $relative);

        $this->artisan('app:import-broadcast-contacts')->assertExitCode(0);

        $campaign->refresh();
        $this->assertSame('queued', $campaign->status);
        $this->assertSame(2, $campaign->total_recipients);
        $this->assertDatabaseHas('broadcast_recipients', [
            'campaign_id' => $campaign->id,
            'destination' => 'alice@example.com',
            'name' => 'Alice',
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 2, 'status' => 'active']);
    }

    private function serviceCreate(User $admin, string $channel, string $body): BroadcastCampaign
    {
        $service = app(\App\Services\BroadcastService::class);

        return $service->createCampaign([
            'name' => 'Test ' . $channel,
            'channel' => $channel,
            'subject' => 'Subject',
            'body' => $body,
            'audience' => 'all_contacts',
            'batch_size' => 25,
            'delay_min_ms' => 0,
            'delay_max_ms' => 0,
        ], $admin);
    }

    private function serviceCreateUploaded(User $admin, string $channel, string $body, string $file): BroadcastCampaign
    {
        $service = app(\App\Services\BroadcastService::class);

        return $service->createCampaign([
            'name' => 'Uploaded ' . $channel,
            'channel' => $channel,
            'subject' => 'Subject',
            'body' => $body,
            'audience' => 'uploaded',
            'contacts_file' => $file,
            'batch_size' => 25,
            'delay_min_ms' => 0,
            'delay_max_ms' => 0,
        ], $admin);
    }
}
