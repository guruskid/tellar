<?php

namespace App\Listeners;

use App\Models\EmailMessage;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mime\Email;

class ArchiveSentEmail
{
    public function handle(MessageSent $event): void
    {
        $message = $event->message;
        if (! $message instanceof Email) {
            return;
        }

        $subject = (string) $message->getSubject();
        $body = $message->getTextBody() ?: strip_tags((string) $message->getHtmlBody());
        if (preg_match('/otp|one.time.password|password reset|verification|verify|link code|security code|reset password/i', $subject)) {
            $body = '[Authentication email content is intentionally not archived.]';
        }

        $sender = ($message->getFrom()[0] ?? null)?->getAddress();
        $envelope = $event->sent->getEnvelope();
        foreach ($envelope->getRecipients() as $recipient) {
            try {
                EmailMessage::create([
                    'direction' => 'outbound',
                    'folder' => 'sent',
                    'sent_by' => Auth::id(),
                    'message_id' => $message->getHeaders()->get('Message-ID')?->getBodyAsString(),
                    'sender' => $sender,
                    'recipient' => $recipient->getAddress(),
                    'subject' => $subject,
                    'body' => $body,
                    'received_at' => now(),
                ]);
            } catch (\Throwable $exception) {
                Log::error('Sent email could not be archived', [
                    'recipient' => $recipient->getAddress(),
                    'exception' => $exception::class,
                ]);
            }
        }
    }
}
