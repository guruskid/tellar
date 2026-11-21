<?php

namespace App\Console\Commands;

use App\Mail\Mailer;
use App\Models\Airtimeprice;
use App\Models\BillReminder;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProcessAutopayReminders extends Command
{
    protected $signature = 'app:process-autopay-reminders';

    protected $description = 'Pay due airtime reminders automatically from the customer wallet';

    public function handle(): int
    {
        BillReminder::where('active', true)
            ->where('autopay_enabled', true)
            ->whereNull('sent_at')
            ->where('remind_at', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($reminders) {
                foreach ($reminders as $reminder) {
                    $claimed = BillReminder::whereKey($reminder->id)
                        ->where('active', true)
                        ->where('autopay_enabled', true)
                        ->whereNull('sent_at')
                        ->where('remind_at', '<=', now())
                        ->update(['sent_at' => now(), 'autopay_last_attempt_at' => now()]);

                    if (! $claimed) {
                        continue;
                    }

                    $reminder = $reminder->fresh()->load('user');
                    $this->process($reminder);
                }
            });

        return self::SUCCESS;
    }

    private function process(BillReminder $reminder): void
    {
        $user = $reminder->user;
        $amount = (float) $reminder->autopay_amount;

        if (! $user || $reminder->service !== 'airtime' || $amount <= 0) {
            $this->failAutopay($reminder, 'Autopay is only available for airtime reminders with a valid amount.');

            return;
        }

        $airtime = Airtimeprice::where('network', $reminder->provider)->first();
        if (! $airtime) {
            $this->failAutopay($reminder, 'The selected airtime provider is no longer available.');

            return;
        }

        $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
        if (! $wallet || (float) $wallet->current_balance < $amount) {
            $this->failAutopay($reminder, 'Insufficient wallet balance for automatic payment.');

            return;
        }

        try {
            $response = dataArtime('phoneNumber', $reminder->recipient, $amount, $airtime->service_id, $airtime->service_type);

            if (! is_array($response) || ! isset($response['details']['status'])) {
                throw new \RuntimeException('Invalid provider response.');
            }

            $status = (string) $response['details']['status'];
            $transcriptId = Str::random(10);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'order_id' => $transcriptId,
                'email' => $user->email,
                'status' => $status,
                'amount' => $amount,
                'channel' => 'autopay',
                'type' => $airtime->network . ' Airtime Top Up',
                'reference' => $response['details']['trans_id'] ?? Str::random(10),
                'customer' => $response['details']['details']['phoneNumber'] ?? $reminder->recipient,
                'paid_at' => now(),
            ]);

            if (in_array(strtolower($status), ['approved', 'processing'], true)) {
                $wallet->decrement('current_balance', $amount);

                app(NotificationService::class)->send(
                    $user,
                    'autopay',
                    'Automatic airtime payment completed',
                    'NGN ' . number_format($amount, 2) . ' airtime was sent to ' . $reminder->recipient . '.',
                    route('account.tracker')
                );
            } else {
                $transaction->update(['status' => 'Failed']);
                throw new \RuntimeException('Provider did not approve the payment.');
            }

            if ($reminder->frequency === 'weekly') {
                $reminder->update(['remind_at' => $reminder->remind_at->addWeek(), 'sent_at' => null, 'autopay_last_error' => null]);
            } elseif ($reminder->frequency === 'monthly') {
                $reminder->update(['remind_at' => $reminder->remind_at->addMonthNoOverflow(), 'sent_at' => null, 'autopay_last_error' => null]);
            } else {
                $reminder->update(['active' => false, 'autopay_enabled' => false, 'autopay_last_error' => null]);
            }
        } catch (\Throwable $exception) {
            $reminder->update(['sent_at' => null, 'autopay_last_error' => $exception->getMessage()]);
            Log::warning('Autopay reminder failed', ['reminder_id' => $reminder->id, 'exception' => $exception::class]);
            app(NotificationService::class)->send(
                $user,
                'autopay',
                'Automatic airtime payment failed',
                'We could not complete the automatic payment for ' . $reminder->label . '. ' . $exception->getMessage(),
                route('account.reminders')
            );
        }
    }

    private function failAutopay(BillReminder $reminder, string $message): void
    {
        $reminder->update([
            'sent_at' => null,
            'autopay_enabled' => false,
            'autopay_last_error' => $message,
        ]);

        if ($reminder->user) {
            app(NotificationService::class)->send(
                $reminder->user,
                'autopay',
                'Automatic payment disabled',
                $message . ' You can re-enable autopay after fixing the issue.',
                route('account.reminders')
            );
        }
    }
}
