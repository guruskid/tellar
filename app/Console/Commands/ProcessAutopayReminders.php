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

        $reservation = DB::transaction(function () use ($user, $reminder, $airtime, $amount) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (! $wallet || (float) $wallet->current_balance < $amount) {
                return null;
            }

            $wallet->decrement('current_balance', $amount);

            return Transaction::create([
                'user_id' => $user->id,
                'order_id' => Str::random(10),
                'email' => $user->email,
                'status' => 'Processing',
                'amount' => $amount,
                'channel' => 'autopay',
                'type' => $airtime->network . ' Airtime Top Up',
                'reference' => null,
                'customer' => $reminder->recipient,
                'paid_at' => now(),
            ]);
        });

        if (! $reservation) {
            $this->failAutopay($reminder, 'Insufficient wallet balance for automatic payment.');

            return;
        }

        try {
            $response = dataArtime('phoneNumber', $reminder->recipient, $amount, $airtime->service_id, $airtime->service_type);

            if (! is_array($response) || ! isset($response['details']['status'])) {
                throw new \RuntimeException('Invalid provider response.');
            }

            $status = (string) $response['details']['status'];
            $accepted = strtolower((string) ($response['message'] ?? '')) === 'success'
                && in_array(strtolower($status), ['approved', 'processing'], true);

            if ($accepted) {
                $isProcessing = strtolower($status) === 'processing';
                $reservation->forceFill([
                    'status' => $isProcessing ? 'Processing' : 'Approved',
                    'reference' => $response['details']['trans_id'] ?? null,
                    'customer' => $response['details']['details']['phoneNumber'] ?? $reminder->recipient,
                ])->save();

                app(NotificationService::class)->send(
                    $user,
                    'autopay',
                    $isProcessing ? 'Automatic airtime payment processing' : 'Automatic airtime payment completed',
                    $isProcessing
                        ? 'Your NGN ' . number_format($amount, 2) . ' airtime purchase for ' . $reminder->recipient . ' is being processed.'
                        : 'NGN ' . number_format($amount, 2) . ' airtime was sent to ' . $reminder->recipient . '.',
                    route('account.tracker')
                );
            } else {
                DB::transaction(function () use ($reservation, $user, $amount) {
                    $lockedTransaction = Transaction::whereKey($reservation->id)->lockForUpdate()->first();
                    if (! $lockedTransaction || $lockedTransaction->status !== 'Processing') {
                        return;
                    }

                    $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                    if ($wallet) {
                        $wallet->increment('current_balance', $amount);
                    }

                    $lockedTransaction->update(['status' => 'Failed']);
                });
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
            $failureMessage = 'The payment outcome could not be confirmed. Autopay was disabled to prevent a duplicate purchase; please check your transaction history.';
            // Keep sent_at claimed: the provider may have completed the purchase before
            // a timeout or local failure occurred, so automatically retrying is unsafe.
            $reminder->update([
                'autopay_enabled' => false,
                'autopay_last_error' => $failureMessage,
            ]);
            Log::warning('Autopay reminder failed', ['reminder_id' => $reminder->id, 'exception' => $exception::class]);
            app(NotificationService::class)->send(
                $user,
                'autopay',
                'Automatic airtime payment needs review',
                'We could not confirm the automatic payment for ' . $reminder->label . '. ' . $failureMessage,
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
