<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ServiceOrderGuard
{
    public function claim(string $provider, ?string $orderId): bool
    {
        $orderId = trim((string) $orderId);
        if ($orderId === '') {
            $this->events()->record('service.order_missing_id', 'Paid service callback did not include an order ID; fulfillment was stopped.', [
                'provider' => $provider,
            ], 'critical');
            return false;
        }

        $hash = hash('sha256', strtolower($provider) . ':' . $orderId);
        $inserted = DB::table('service_order_claims')->insertOrIgnore([
            'order_hash' => $hash,
            'provider' => strtolower($provider),
            'order_id' => $orderId,
            'status' => 'processing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted !== 1) {
            $this->events()->recordOnce('service.duplicate_callback', 'Repeated paid service callback was stopped before vendor fulfillment.', [
                'order_id' => $orderId, 'provider' => strtolower($provider),
            ], 'warning');
            return false;
        }

        return true;
    }

    private function events(): OperationalEventRecorder
    {
        return app(OperationalEventRecorder::class);
    }
}
