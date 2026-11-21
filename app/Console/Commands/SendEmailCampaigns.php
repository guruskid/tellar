<?php

namespace App\Console\Commands;

use App\Mail\Mailer;
use App\Models\EmailCampaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class SendEmailCampaigns extends Command
{
    protected $signature = 'app:send-email-campaigns';

    protected $description = 'Deliver queued email campaigns to verified, non-unsubscribed recipients';

    public function handle(): int
    {
        EmailCampaign::where('status', 'queued')->orderBy('id')->limit(10)->get()->each(function ($campaign) {
            $campaign->update(['status' => 'sending']);
            $campaign->recipients()->where('status', 'pending')->orderBy('id')->limit(100)->get()->each(function ($recipient) use ($campaign) {
                $user = $recipient->user;
                if (! $user || ! $user->email_verified_at || $user->marketing_unsubscribed_at || mb_strtolower($user->email) !== mb_strtolower($recipient->email)) {
                    $recipient->update(['status' => 'skipped']);

                    return;
                }

                $unsubscribeUrl = URL::temporarySignedRoute('email.unsubscribe', now()->addYears(5), ['id' => $user->id]);
                $values = [
                    'name' => preg_replace('/[\r\n]+/', ' ', trim($user->fName.' '.$user->lName)),
                    'email' => $user->email,
                    'subject' => $campaign->name,
                    'unsubscribe_url' => $unsubscribeUrl,
                ];
                $render = fn (string $content) => preg_replace_callback(
                    '/\{\{\s*([a-z_]+)\s*\}\}/',
                    fn ($match) => $values[$match[1]] ?? '',
                    $content
                );
                $subject = $render($campaign->template->subject);
                $body = $render($campaign->template->body);

                try {
                    Mail::to($user->email)->send(new Mailer([
                        'subject' => $subject,
                        'body' => $body,
                        'unsubscribeUrl' => $unsubscribeUrl,
                    ], 'template.admin-email', $subject));
                    $recipient->update(['status' => 'sent', 'sent_at' => now()]);
                } catch (\Throwable $exception) {
                    $recipient->update(['status' => 'failed']);
                    Log::error('Campaign email delivery failed', [
                        'campaign_id' => $campaign->id,
                        'recipient_id' => $recipient->id,
                        'exception' => $exception::class,
                    ]);
                }
            });

            $pending = $campaign->recipients()->where('status', 'pending')->exists();
            if (! $pending) {
                $campaign->update(['status' => 'completed', 'completed_at' => now()]);
            } else {
                $campaign->update(['status' => 'queued']);
            }
        });

        return self::SUCCESS;
    }
}
