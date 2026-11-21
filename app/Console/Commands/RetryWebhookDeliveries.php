<?php

namespace App\Console\Commands;

use App\Models\WebhookDelivery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RetryWebhookDeliveries extends Command
{
    protected $signature = 'app:retry-webhook-deliveries';

    protected $description = 'Retry failed webhook deliveries';

    public function handle(): int
    {
        WebhookDelivery::whereNull('delivered_at')
            ->whereNotNull('next_retry_at')
            ->where('next_retry_at', '<=', now())
            ->limit(50)
            ->get()
            ->each(function (WebhookDelivery $delivery) {
                $webhook = $delivery->webhook;
                if (! $webhook || ! $webhook->active) {
                    return;
                }

                $payload = $delivery->payload ?? [];
                $signature = $webhook->secret ? hash_hmac('sha256', json_encode($payload), $webhook->secret) : null;

                try {
                    $response = Http::timeout(5)->withHeaders(array_filter([
                        'Content-Type' => 'application/json',
                        'X-Tellar-Signature' => $signature,
                    ]))->post($webhook->url, $payload);

                    if ($response->successful()) {
                        $delivery->update([
                            'status_code' => $response->getStatusCode(),
                            'delivered_at' => now(),
                            'next_retry_at' => null,
                            'error' => null,
                            'attempts' => $delivery->attempts + 1,
                        ]);
                        $webhook->update(['last_triggered_at' => now()]);
                    } else {
                        $delivery->update([
                            'status_code' => $response->getStatusCode(),
                            'error' => $response->body(),
                            'attempts' => $delivery->attempts + 1,
                            'next_retry_at' => now()->addMinutes(30),
                        ]);
                    }
                } catch (\Throwable $exception) {
                    $delivery->update([
                        'error' => $exception->getMessage(),
                        'attempts' => $delivery->attempts + 1,
                        'next_retry_at' => now()->addMinutes(30),
                    ]);
                }
            });

        return self::SUCCESS;
    }
}
