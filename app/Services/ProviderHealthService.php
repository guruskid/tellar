<?php

namespace App\Services;

use App\Exceptions\ProviderUnavailableException;
use App\Models\ProviderHealth;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ProviderHealthService
{
    public function isAvailable(string $provider, string $service): bool
    {
        $health = $this->health($provider, $service);

        if (! $health || $health->status !== 'down') {
            return true;
        }

        // The cooldown has elapsed: allow a single half-open probe.
        return $health->cooldown_until !== null && $health->cooldown_until->isPast();
    }

    public function isCircuitOpen(string $provider, string $service): bool
    {
        return ! $this->isAvailable($provider, $service);
    }

    public function recordSuccess(string $provider, string $service): void
    {
        ProviderHealth::updateOrCreate(
            ['provider' => $provider, 'service' => $service],
            [
                'status' => 'healthy',
                'failure_count' => 0,
                'last_success_at' => now(),
                'cooldown_until' => null,
                'last_error' => null,
            ]
        );
    }

    public function recordFailure(string $provider, string $service, ?string $error = null): void
    {
        $health = $this->health($provider, $service);
        $failureCount = (int) ($health?->failure_count ?? 0) + 1;
        $threshold = max(1, (int) config('tellar.provider_circuit.failure_threshold', 3));
        $cooldownMinutes = max(1, (int) config('tellar.provider_circuit.cooldown_minutes', 10));
        $down = $failureCount >= $threshold;

        ProviderHealth::updateOrCreate(
            ['provider' => $provider, 'service' => $service],
            [
                'status' => $down ? 'down' : 'degraded',
                'failure_count' => $failureCount,
                'last_failure_at' => now(),
                'cooldown_until' => $down ? now()->addMinutes($cooldownMinutes) : null,
                'last_error' => $error ? mb_substr($error, 0, 2000) : null,
            ]
        );

        if ($down) {
            Log::warning('Provider circuit opened', [
                'provider' => $provider,
                'service' => $service,
                'failure_count' => $failureCount,
                'cooldown_minutes' => $cooldownMinutes,
                'error' => $error,
            ]);
        }
    }

    public function reset(string $provider, string $service): void
    {
        ProviderHealth::updateOrCreate(
            ['provider' => $provider, 'service' => $service],
            [
                'status' => 'healthy',
                'failure_count' => 0,
                'cooldown_until' => null,
                'last_error' => null,
            ]
        );
    }

    /**
     * Run a provider call behind a circuit breaker, with an optional fallback.
     *
     * @template T
     * @param  callable():T  $primary
     * @param  callable():T|null  $fallback
     * @return T
     */
    public function run(
        string $provider,
        string $service,
        callable $primary,
        ?string $fallbackProvider = null,
        ?callable $fallback = null
    ) {
        if ($this->isAvailable($provider, $service)) {
            try {
                return $this->execute($provider, $service, $primary);
            } catch (\Throwable $exception) {
                if (! $fallback || ! $fallbackProvider || ! $this->isAvailable($fallbackProvider, $service)) {
                    throw $exception;
                }

                Log::warning('Provider failed, trying fallback', [
                    'provider' => $provider,
                    'fallback' => $fallbackProvider,
                    'service' => $service,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        if ($fallback && $fallbackProvider && $this->isAvailable($fallbackProvider, $service)) {
            return $this->execute($fallbackProvider, $service, $fallback);
        }

        throw new ProviderUnavailableException($provider, $service);
    }

    /**
     * @template T
     * @param  callable():T  $callback
     * @return T
     */
    private function execute(string $provider, string $service, callable $callback)
    {
        try {
            $result = $callback();
            $this->recordSuccess($provider, $service);

            return $result;
        } catch (\Throwable $exception) {
            $this->recordFailure($provider, $service, $exception->getMessage());
            throw $exception;
        }
    }

    public function statuses(): Collection
    {
        return ProviderHealth::query()
            ->orderByRaw("CASE status WHEN 'down' THEN 0 WHEN 'degraded' THEN 1 ELSE 2 END")
            ->orderBy('provider')
            ->get();
    }

    private function health(string $provider, string $service): ?ProviderHealth
    {
        return ProviderHealth::where('provider', $provider)->where('service', $service)->first();
    }
}
