<?php

namespace App\Services;

use App\Models\OperationalEvent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OperationalEventRecorder
{
    public function recordOnce(string $type, string $message, array $context = [], string $severity = 'warning', ?int $userId = null): void
    {
        $fingerprintField = isset($context['receipt_id']) ? 'receipt_id' : (isset($context['reference']) ? 'reference' : (isset($context['order_id']) ? 'order_id' : null));
        if ($fingerprintField && DB::table('operational_events')->where('event_type', $type)->whereNull('resolved_at')->where('context->' . $fingerprintField, $context[$fingerprintField])->exists()) {
            return;
        }
        $this->record($type, $message, $context, $severity, $userId);
    }

    public function record(string $type, string $message, array $context = [], string $severity = 'warning', ?int $userId = null): void
    {
        try {
            OperationalEvent::create([
                'user_id' => $userId,
                'severity' => $severity,
                'event_type' => $type,
                'message' => $message,
                'context' => $context ?: null,
                'occurred_at' => now(),
                // Informational audit records are complete at creation time; only
                // warning and critical events need an operator to resolve them.
                'resolved_at' => $severity === 'info' ? now() : null,
            ]);
        } catch (\Throwable $exception) {
            Log::error('Could not persist operational event', ['event_type' => $type, 'exception' => $exception::class]);
        }
    }
}
