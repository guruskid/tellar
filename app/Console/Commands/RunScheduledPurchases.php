<?php

namespace App\Console\Commands;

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

                $wallet = $user->wallet;
                $payload = $schedule->payload ?? [];
                $amount = (float) ($payload['amount'] ?? 0);

                if (! $wallet || (float) $wallet->current_balance < $amount) {
                    $notifications->send($user, 'schedule', 'Scheduled purchase skipped', 'Insufficient wallet balance for your scheduled ' . $schedule->type . ' purchase.', url('/account'), ['in_app', 'email']);
                    $this->advance($schedule);
                    return;
                }

                try {
                    $result = $this->runPurchase($schedule->type, $payload);

                    if (! $result['success']) {
                        throw new \RuntimeException($result['message'] ?? 'Provider failed');
                    }

                    DB::transaction(function () use ($schedule, $user, $wallet, $payload, $amount, $result) {
                        Transaction::create([
                            'user_id' => $user->id,
                            'order_id' => Str::upper(Str::random(10)),
                            'email' => $user->email,
                            'status' => 'successful',
                            'amount' => $amount,
                            'channel' => 'scheduled',
                            'type' => ucfirst($schedule->type) . ' Top Up (Scheduled)',
                            'reference' => $result['reference'] ?? null,
                            'customer' => $payload['number'] ?? $payload['meternumber'] ?? null,
                            'paid_at' => now(),
                        ]);

                        $wallet->decrement('current_balance', $amount);
                    });

                    $notifications->send($user, 'schedule', 'Scheduled purchase completed', 'Your scheduled ' . $schedule->type . ' purchase of NGN ' . number_format($amount, 2) . ' was completed.', url('/account'), ['in_app', 'email']);

                    if ($schedule->frequency === 'once') {
                        $schedule->update(['status' => 'completed', 'last_run_at' => now()]);
                    } else {
                        $this->advance($schedule);
                    }
                } catch (\Throwable $exception) {
                    $notifications->send($user, 'schedule', 'Scheduled purchase failed', 'Your scheduled ' . $schedule->type . ' purchase failed: ' . $exception->getMessage(), url('/account'), ['in_app', 'email']);
                    $this->advance($schedule);
                }
            });

        return self::SUCCESS;
    }

    private function runPurchase(string $type, array $payload): array
    {
        if ($type === 'airtime') {
            $data = dataArtime('phoneNumber', $payload['number'], (float) $payload['amount'], $payload['service_id'], $payload['service_type']);
            if (! isset($data['details']['status'])) {
                return ['success' => false, 'message' => 'Invalid airtime response'];
            }
            return ['success' => true, 'reference' => $data['details']['transactionId'] ?? null];
        }

        if ($type === 'data') {
            $data = getdata($payload['service_id'], $payload['product_code'], $payload['number']);
            if (! is_array($data) || ($data['statuscode'] ?? '') !== '100') {
                return ['success' => false, 'message' => 'Data purchase failed'];
            }
            return ['success' => true, 'reference' => $data['orderid'] ?? null];
        }

        if ($type === 'electricity') {
            $data = payelect($payload['service_id'], $payload['meternumber'], (float) $payload['amount'], $payload['phone']);
            if (! is_array($data) || ($data['code'] ?? '') !== '000') {
                return ['success' => false, 'message' => 'Electricity purchase failed'];
            }
            return ['success' => true, 'reference' => $data['content']['transactions']['transactionId'] ?? null];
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
}
