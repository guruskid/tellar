<?php

namespace Tests\Feature;

use App\Mail\Mailer;
use App\Models\EmailMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminEmailReadTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    private function emailMessage(array $attributes = []): EmailMessage
    {
        return EmailMessage::create(array_merge([
            'direction' => 'inbound',
            'folder' => 'INBOX',
            'remote_id' => 'test:'.uniqid(),
            'message_id' => '<'.uniqid().'@example.com>',
            'sender' => 'customer@example.com',
            'recipient' => 'support@tellar.ng',
            'subject' => 'Refund request for my order',
            'body' => "Hello support,\n\nPlease check my order.\n\nThanks,\nCustomer",
            'received_at' => now(),
        ], $attributes));
    }

    public function test_admin_can_open_and_read_an_email_on_its_own_page(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage();

        $this->actingAs($admin)
            ->get(route('admin.emails.show', $email->id))
            ->assertOk()
            ->assertSee('Refund request for my order')
            ->assertSee('customer@example.com')
            ->assertSee('support@tellar.ng')
            ->assertSee('Hello support,')
            ->assertSee('Please check my order.')
            ->assertSee('Reply to customer@example.com')
            ->assertSee('Back to inbox');
    }

    public function test_email_list_links_to_the_reading_page(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage(['subject' => 'A linked message']);

        $this->actingAs($admin)
            ->get(route('admin.emails'))
            ->assertOk()
            ->assertSee('A linked message')
            ->assertSee('Read email')
            ->assertSee(route('admin.emails.show', $email->id));
    }

    public function test_non_admins_cannot_read_support_email(): void
    {
        $user = User::factory()->create(['role' => 1, 'status' => 'active']);
        $email = $this->emailMessage();

        $this->actingAs($user)
            ->get(route('admin.emails.show', $email->id))
            ->assertForbidden();
    }

    public function test_guests_cannot_read_support_email(): void
    {
        $email = $this->emailMessage();

        $this->get(route('admin.emails.show', $email->id))
            ->assertRedirect();
    }

    public function test_html_email_body_is_rendered_in_a_sandboxed_frame(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage([
            'subject' => 'New Support Request',
            'body' => 'New Support Request',
            'body_html' => '<html><head><style>.card{color:#0071cc}</style></head><body><div class="card"><h1>New Support Request</h1><p>I am trying to buy eSIM but it is not processing.</p></div></body></html>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.emails.show', $email->id));

        $response->assertOk()
            ->assertSee('New Support Request')
            ->assertSee('I am trying to buy eSIM but it is not processing.')
            ->assertSee('data-mail-frame', false)
            ->assertSee('sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox"', false)
            ->assertSee('HTML email is shown in a sandboxed frame.');
    }

    public function test_plain_text_email_body_is_shown_when_there_is_no_html_version(): void
    {
        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage([
            'body' => "Line one.\nLine two.",
            'body_html' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.emails.show', $email->id))
            ->assertOk()
            ->assertSee('Line one.')
            ->assertSee('Line two.')
            ->assertDontSee('srcdoc', false);
    }

    public function test_admin_can_reply_without_selecting_a_template(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage();

        $this->actingAs($admin)
            ->post(route('admin.emails.reply', $email->id), [
                'email' => 'customer@example.com',
                'name' => 'Customer',
                'subject' => 'Re: Refund request for my order',
                'body' => 'We have started your refund.',
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Reply sent.');

        Mail::assertSent(Mailer::class, function (Mailer $mail) {
            return $mail->subject === 'Re: Refund request for my order'
                && str_contains($mail->mailData['body'], 'We have started your refund.');
        });
    }

    public function test_reply_requires_a_message_or_template(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 2, 'status' => 'active']);
        $email = $this->emailMessage();

        $this->actingAs($admin)
            ->post(route('admin.emails.reply', $email->id), [
                'email' => 'customer@example.com',
                'name' => 'Customer',
                'subject' => 'Re: Refund request for my order',
                'body' => '',
            ])
            ->assertSessionHasErrors('body');

        Mail::assertNothingSent();
    }
}
