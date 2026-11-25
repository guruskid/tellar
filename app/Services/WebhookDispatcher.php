<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Webhook;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookDispatcher
{
    public function dispatchTransactionStatus(Transaction $transaction): void
    {
        $user = $transaction->user_id ? \App\Models\User::find($transaction->user_id) : null;
        $webhooks = Webhook::where('active', true)
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->get();

        if ($webhooks->isEmpty()) {
            // Fall back to admin webhooks
            $webhooks = Webhook::where('active', true)
                ->whereHas('user', fn ($q) => $q->where('role', 2))
                ->get();
        }

        $payload = [
            'event' => 'transaction.status_changed',
            'transaction' => [
                'id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'status' => $transaction->status,
                'amount' => $transaction->amount,
                'type' => $transaction->type,
                'updated_at' => $transaction->updated_at?->toIso8601String(),
            ],
        ];

        foreach ($webhooks as $webhook) {
            if (! in_array('transaction.status_changed', $webhook->events ?? [], true) && ! empty($webhook->events)) {
                continue;
            }

            try {
                $destination = app(WebhookUrlGuard::class)->resolvePublicDestination($webhook->url);
            } catch (\Throwable $exception) {
                Log::warning('Webhook delivery blocked for a non-public destination', [
                    'webhook_id' => $webhook->id,
                    'exception' => $exception::class,
                ]);

                continue;
            }

            $delivery = \App\Models\WebhookDelivery::create([
                'webhook_id' => $webhook->id,
                'event' => 'transaction.status_changed',
                'payload' => $payload,
                'attempts' => 0,
            ]);

            $signature = $webhook->secret ? hash_hmac('sha256', json_encode($payload), $webhook->secret) : null;

            $attempts = 0;
            $delivered = false;
            $lastError = null;
            $statusCode = null;

            while ($attempts < 3 && ! $delivered) {
                $attempts++;
                try {
                    $response = Http::timeout(5)
                        ->withoutRedirecting()
                        ->withOptions(['curl' => [CURLOPT_RESOLVE => [$destination['curl_resolve']]]])
                        ->withHeaders(array_filter([
                            'Content-Type' => 'application/json',
                            'X-Tellar-Signature' => $signature,
                        ]))
                        ->post($webhook->url, $payload);

                    $statusCode = $response->getStatusCode();
                    if ($response->successful()) {
                        $delivered = true;
                    } else {
                        $lastError = 'Webhook endpoint returned HTTP '.$statusCode.'.';
                    }
                } catch (\Throwable $exception) {
                    $lastError = 'Webhook request failed ('.$exception::class.').';
                }

                if (! $delivered) {
                    usleep(200000);
                }
            }

            $delivery->update([
                'attempts' => $attempts,
                'status_code' => $statusCode,
                'error' => $lastError,
                'delivered_at' => $delivered ? now() : null,
                'next_retry_at' => $delivered ? null : now()->addMinutes(15),
            ]);

            if ($delivered) {
                $webhook->update(['last_triggered_at' => now()]);
            } else {
                Log::warning('Webhook delivery failed', [
                    'webhook_id' => $webhook->id,
                    'status_code' => $statusCode,
                    'error' => $lastError,
                ]);
            }
        }
    }
}
