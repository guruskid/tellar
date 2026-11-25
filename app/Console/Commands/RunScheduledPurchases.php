<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\ScheduledPurchase;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RunScheduledPurchases extends Command
{
    protected $signature = 'app:run-scheduled-purchases';

    protected $description = 'Run due scheduled purchases';

    public function handle(NotificationService $notifications): int
    {
        ScheduledPurchase::where('status', 'active')
            ->whereNotNull('next_run_at')
            ->where('next_run_at', '<=', now())
            ->orderBy('id')
            ->limit(50)
            ->get()
            ->each(function (ScheduledPurchase $schedule) use ($notifications) {
                $user = $schedule->user;
                if (! $user) {
                    $schedule->update(['status' => 'cancelled']);
                    return;
                }

                $payload = $schedule->payload ?? [];
                $amount = (float) ($payload['amount'] ?? 0);

                if ($amount <= 0) {
                    $notifications->send($user, 'schedule', 'Scheduled purchase failed', 'The scheduled purchase amount is invalid.', url('/account'), ['in_app', 'email']);
                    $this->finishAttempt($schedule, false);
                    return;
                }

                $transaction = DB::transaction(function () use ($user, $schedule, $payload, $amount) {
                    $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                    if (! $wallet || (float) $wallet->current_balance < $amount) {
                        return null;
                    }

                    $wallet->decrement('current_balance', $amount);

                    return Transaction::create([
                        'user_id' => $user->id,
                        'order_id' => Str::upper(Str::random(10)),
                        'email' => $user->email,
                        'status' => 'Processing',
                        'amount' => $amount,
                        'channel' => 'scheduled',
                        'type' => ucfirst($schedule->type) . ' Top Up (Scheduled)',
                        'reference' => null,
                        'customer' => $payload['number'] ?? $payload['meternumber'] ?? null,
                        'paid_at' => now(),
                    ]);
                });

                if (! $transaction) {
                    $notifications->send($user, 'schedule', 'Scheduled purchase skipped', 'Insufficient wallet balance for your scheduled ' . $schedule->type . ' purchase.', url('/account'), ['in_app', 'email']);
                    $this->finishAttempt($schedule, false);
                    return;
                }

                try {
                    $result = $this->runPurchase($schedule->type, $payload);

                    if (! $result['success']) {
                        if ($result['uncertain'] ?? false) {
                            $schedule->update(['status' => 'failed', 'last_run_at' => now(), 'next_run_at' => null]);
                            $notifications->send($user, 'schedule', 'Scheduled purchase needs review', 'We could not confirm the provider result for your scheduled ' . $schedule->type . ' purchase. The reserved amount remains attached to the processing transaction; check your transaction history before trying again.', url('/account'), ['in_app', 'email']);
                            return;
                        }

                        $this->refundReservation($transaction, $user, $amount);
                        $notifications->send($user, 'schedule', 'Scheduled purchase failed', 'Your scheduled ' . $schedule->type . ' purchase failed and the reserved amount was returned to your wallet.', url('/account'), ['in_app', 'email']);
                        $this->finishAttempt($schedule, false);
                        return;
                    }

                    $transaction->forceFill([
                        'status' => $result['status'],
                        'reference' => $result['reference'] ?? null,
                        'tracking' => $result['tracking'] ?? $transaction->tracking,
                    ])->save();

                    $message = $result['status'] === 'Processing'
                        ? 'Your scheduled ' . $schedule->type . ' purchase of NGN ' . number_format($amount, 2) . ' is being processed.'
                        : 'Your scheduled ' . $schedule->type . ' purchase of NGN ' . number_format($amount, 2) . ' was completed.';
                    $notifications->send($user, 'schedule', 'Scheduled purchase ' . strtolower($result['status']), $message, url('/account'), ['in_app', 'email']);
                    $this->finishAttempt($schedule, true);
                } catch (\Throwable $exception) {
                    $schedule->update(['status' => 'failed', 'last_run_at' => now(), 'next_run_at' => null]);
                    $notifications->send($user, 'schedule', 'Scheduled purchase needs review', 'We could not confirm the provider result for your scheduled ' . $schedule->type . ' purchase. The reserved amount remains attached to the processing transaction; check your transaction history before trying again.', url('/account'), ['in_app', 'email']);
                }
            });

        return self::SUCCESS;
    }

    private function runPurchase(string $type, array $payload): array
    {
        if ($type === 'airtime') {
            $data = dataArtime('phoneNumber', $payload['number'], (float) $payload['amount'], $payload['service_id'], $payload['service_type']);
            if (! is_array($data)) {
                return ['success' => false, 'uncertain' => true, 'message' => 'Invalid airtime response'];
            }
            $status = strtolower(trim((string) ($data['details']['status'] ?? '')));
            if (strtolower((string) ($data['message'] ?? '')) !== 'success' || ! in_array($status, ['approved', 'processing'], true)) {
                return [
                    'success' => false,
                    'uncertain' => ! in_array($status, ['failed', 'cancelled', 'canceled'], true)
                        && strtolower((string) ($data['message'] ?? '')) !== 'failure',
                    'message' => 'Airtime provider did not approve the order',
                ];
            }
            return ['success' => true, 'status' => $status === 'processing' ? 'Processing' : 'successful', 'reference' => $data['details']['trans_id'] ?? $data['details']['transactionId'] ?? null];
        }

        if ($type === 'data') {
            $data = getdata($payload['service_id'], $payload['product_code'], $payload['number']);
            if (! is_array($data)) {
                return ['success' => false, 'uncertain' => true, 'message' => 'Invalid data response'];
            }
            if ((string) ($data['statuscode'] ?? '') !== '100') {
                return ['success' => false, 'uncertain' => ! isset($data['statuscode']), 'message' => 'Data purchase failed'];
            }
            return ['success' => true, 'status' => 'successful', 'reference' => $data['orderid'] ?? null];
        }

        if ($type === 'electricity') {
            $requestId = Carbon::now()->timezone('Africa/Lagos')->format('YmdH') . '_tellar_' . Str::random(5);
            $data = payelect($payload['service_id'], $payload['meternumber'], (float) $payload['amount'], $payload['phone'], $requestId);
            if (! is_array($data)) {
                return ['success' => false, 'uncertain' => true, 'message' => 'Invalid electricity response'];
            }
            $transaction = $data['content']['transactions'] ?? [];
            $code = (string) ($data['code'] ?? '');
            $providerStatus = strtolower(trim((string) ($transaction['status'] ?? '')));
            $acceptedElectricityStatuses = [['000', 'delivered'], ['099', 'pending']];
            if (! is_array($transaction) || ! in_array([$code, $providerStatus], $acceptedElectricityStatuses, true)) {
                $uncertain = $code === '' || in_array($code, ['000', '099'], true);

                return ['success' => false, 'uncertain' => $uncertain, 'message' => 'Electricity purchase failed'];
            }
            return [
                'success' => true,
                'status' => $providerStatus === 'pending' ? 'Processing' : 'delivered',
                'reference' => $requestId,
                'tracking' => $transaction['transactionId'] ?? null,
            ];
        }

        return ['success' => false, 'message' => 'Unsupported type'];
    }

    private function advance(ScheduledPurchase $schedule): void
    {
        $next = $schedule->next_run_at ?? now();
        if ($schedule->frequency === 'weekly') {
            $next = $next->addWeek();
        } elseif ($schedule->frequency === 'monthly') {
            $next = $next->addMonth();
        } else {
            $next = $next->addDay();
        }

        $schedule->update(['last_run_at' => now(), 'next_run_at' => $next]);
    }

    private function finishAttempt(ScheduledPurchase $schedule, bool $successful): void
    {
        if ($schedule->frequency === 'once') {
            $schedule->update([
                'status' => $successful ? 'completed' : 'failed',
                'last_run_at' => now(),
                'next_run_at' => null,
            ]);

            return;
        }

        $this->advance($schedule);
    }

    private function refundReservation(Transaction $transaction, User $user, float $amount): void
    {
        DB::transaction(function () use ($transaction, $user, $amount) {
            $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->first();
            if (! $lockedTransaction || $lockedTransaction->status !== 'Processing') {
                return;
            }

            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (! $wallet) {
                return;
            }

            $wallet->increment('current_balance', $amount);
            $lockedTransaction->update(['status' => 'Failed']);
        });
    }
}
