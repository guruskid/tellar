<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Collection;

class ServiceAvailabilityService
{
    public function summary(): array
    {
        $rows = Transaction::query()
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('LOWER(type) as service_type, LOWER(status) as transaction_status, COUNT(*) as total')
            ->groupBy('service_type', 'transaction_status')
            ->get();

        return collect(['airtime', 'data', 'electricity'])
            ->mapWithKeys(fn (string $service) => [$service => $this->serviceStatus($rows, $service)])
            ->all();
    }

    private function serviceStatus(Collection $rows, string $service): array
    {
        $matching = $rows->filter(fn ($row) => str_contains($row->service_type, $service));
        $total = (int) $matching->sum('total');
        $failed = (int) $matching
            ->filter(fn ($row) => in_array($row->transaction_status, ['failed', 'failure', 'cancelled', 'canceled'], true))
            ->sum('total');

        if ($total < 5 || ($failed / max($total, 1)) < 0.3) {
            return ['status' => 'normal', 'sample_size' => $total];
        }

        return [
            'status' => ($failed / $total) >= 0.7 ? 'outage' : 'degraded',
            'sample_size' => $total,
        ];
    }

    public function providers(int $days = 30, int $limit = 12): Collection
    {
        return Transaction::query()
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('type as service, COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN LOWER(status) IN ('success','successful','approved','completed','delivered') THEN 1 ELSE 0 END) as successful")
            ->selectRaw("SUM(CASE WHEN LOWER(status) IN ('failed','failure','cancelled','canceled') THEN 1 ELSE 0 END) as failed")
            ->groupBy('type')
            ->orderByDesc('total')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $total = (int) $row->total;
                $successful = (int) $row->successful;

                return [
                    'service' => $row->service,
                    'total' => $total,
                    'successful' => $successful,
                    'failed' => (int) $row->failed,
                    'success_rate' => $total > 0 ? round(($successful / $total) * 100, 1) : 0.0,
                ];
            })
            ->sortBy('success_rate')
            ->values();
    }
}
