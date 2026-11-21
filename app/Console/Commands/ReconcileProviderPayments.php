<?php

namespace App\Console\Commands;

use App\Models\PaymentReceipt;
use App\Services\OperationalEventRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReconcileProviderPayments extends Command
{
    protected $signature = 'app:reconcile-provider-payments {--limit=100}';
    protected $description = 'Compare recent Tellar payment receipts with Paystack and Squad';

    public function handle(): int
    {
        $limit = max(1, min(250, (int) $this->option('limit')));
        $receipts = PaymentReceipt::where('status', 'credited')->where('created_at', '>=', now()->subDays(7))
            ->latest()->limit($limit)->get();
        $events = app(OperationalEventRecorder::class);

        foreach ($receipts as $receipt) {
            try {
                $provider = strtolower($receipt->provider);
                if ($provider === 'paystack') {
                    $base = rtrim((string) config('services.paystack.base_url'), '/');
                    $key = config('services.paystack.secret_key');
                    if (!$base || !$key) continue;
                    $response = Http::withToken($key)->connectTimeout(4)->timeout(10)
                        ->get($base . '/transaction/verify/' . rawurlencode($receipt->external_reference));
                    $data = $response->json('data');
                    $paid = $response->successful() && ($data['status'] ?? null) === 'success';
                    $providerAmount = isset($data['amount']) ? ((float) $data['amount'] / 100) : null;
                } elseif ($provider === 'squad') {
                    $base = rtrim((string) config('services.squad.base_url'), '/');
                    $key = config('services.squad.secret_key');
                    if (!$base || !$key) continue;
                    $response = Http::withToken($key)->connectTimeout(4)->timeout(10)
                        ->get($base . '/transaction/verify/' . rawurlencode($receipt->external_reference));
                    $data = $response->json('data');
                    $paid = $response->successful() && strtolower((string) $response->json('message')) === 'success';
                    $providerAmount = isset($data['merchant_amount']) ? ((float) $data['merchant_amount'] / 100) : null;
                } else {
                    continue;
                }

                $amountMatches = $providerAmount !== null && abs($providerAmount - (float) $receipt->amount) < 0.01;
                if (!$paid || !$amountMatches) {
                    $events->recordOnce('payment.provider_mismatch', 'Tellar payment receipt differs from the provider verification result.', [
                        'receipt_id' => $receipt->id, 'provider' => $provider,
                        'reference' => $receipt->external_reference, 'tellar_amount' => (float) $receipt->amount,
                        'provider_amount' => $providerAmount, 'provider_paid' => $paid,
                        'http_status' => $response->status(),
                    ], 'critical', $receipt->user_id);
                }
            } catch (\Throwable $exception) {
                Log::warning('Provider payment reconciliation request failed', [
                    'receipt_id' => $receipt->id, 'provider' => $receipt->provider,
                    'exception' => $exception::class,
                ]);
            }
        }

        $this->info('Provider verification completed for ' . $receipts->count() . ' recent receipts.');
        return self::SUCCESS;
    }
}
