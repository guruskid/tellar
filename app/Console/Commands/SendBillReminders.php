<?php

namespace App\Console\Commands;

use App\Mail\Mailer;
use App\Models\BillReminder;
use App\Services\OperationalEventRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBillReminders extends Command
{
    protected $signature = 'app:send-bill-reminders';
    protected $description = 'Send due bill reminder emails';

    public function handle(): int
    {
        BillReminder::where('active', true)->whereNull('sent_at')->where('remind_at', '<=', now())
            ->orderBy('id')->chunkById(100, function ($reminders) {
                foreach ($reminders as $candidate) {
                    // Conditional claim prevents two scheduler processes sending the same reminder.
                    $claimed = BillReminder::whereKey($candidate->id)->where('active', true)->whereNull('sent_at')
                        ->where('remind_at', '<=', now())->update(['sent_at' => now()]);
                    if (!$claimed) continue;

                    $reminder = $candidate->fresh()->load('user');
                    $channel = $reminder->delivery_channel ?: 'email';
                    $wantsEmail = in_array($channel, ['email', 'both'], true);
                    $wantsWhatsapp = in_array($channel, ['whatsapp', 'both'], true);
                    if (($wantsEmail && (!$reminder->user || !$reminder->user->email))
                        || ($wantsWhatsapp && (!$reminder->user || !$reminder->user->is_whatsapp_verified || !$reminder->user->whatsappNumber))) {
                        $reminder->update(['active' => false]);
                        app(OperationalEventRecorder::class)->record('reminder.channel_unavailable', 'A reminder was paused because its selected delivery channel is not verified or available.', [
                            'reminder_id' => $reminder->id, 'delivery_channel' => $channel,
                        ], 'warning', $reminder->user_id);
                        continue;
                    }

                    try {
                        $data = [
                            'name' => trim($reminder->user->fName . ' ' . $reminder->user->lName),
                            'label' => $reminder->label,
                            'service' => ucfirst($reminder->service),
                            'recipient' => $reminder->recipient,
                            'provider' => $reminder->provider ?: 'Not specified',
                            'remindAt' => $reminder->remind_at,
                            'purchaseUrl' => route('account.reminders.purchase', $reminder->id),
                        ];
                        if ($wantsEmail) {
                            Mail::to($reminder->user->email)->send(new Mailer($data, 'template.bill-reminder', 'Tellar bill reminder'));
                        }
                        if ($wantsWhatsapp) {
                            $text = "Tellar reminder: {$reminder->label} ({$reminder->service}) for {$reminder->recipient}" . ($reminder->provider ? " via {$reminder->provider}" : '') . " is due now. This reminder does not make a payment. Review and continue when ready: {$data['purchaseUrl']}";
                            $result = sendWhatsAppMessage($reminder->user->whatsappNumber, $text);
                            if (isset($result['error'])) throw new \RuntimeException('WhatsApp reminder delivery failed');
                        }

                        if ($reminder->frequency === 'weekly') {
                            $reminder->update(['remind_at' => $reminder->remind_at->addWeek(), 'sent_at' => null]);
                        } elseif ($reminder->frequency === 'monthly') {
                            $reminder->update(['remind_at' => $reminder->remind_at->addMonthNoOverflow(), 'sent_at' => null]);
                        } else {
                            $reminder->update(['active' => false]);
                        }

                        app(\App\Services\NotificationService::class)->send(
                            $reminder->user,
                            'reminder',
                            'Bill reminder sent: ' . $reminder->label,
                            ucfirst($reminder->service) . ' for ' . $reminder->recipient . ' is due. Open Tellar to review and pay.',
                            route('account.reminders.purchase', $reminder->id)
                        );
                    } catch (\Throwable $exception) {
                        $reminder->update(['sent_at' => null]);
                        Log::warning('Unable to send bill reminder', ['reminder_id' => $reminder->id, 'exception' => $exception::class]);
                        app(OperationalEventRecorder::class)->record('reminder.delivery_failed', 'A bill reminder email could not be delivered.', [
                            'reminder_id' => $reminder->id,
                            'exception' => $exception::class,
                        ], 'warning', $reminder->user_id);
                    }
                }
            });

        return self::SUCCESS;
    }
}
