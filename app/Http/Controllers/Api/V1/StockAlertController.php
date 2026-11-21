<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Dataprice;
use App\Models\StockAlert;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $alerts = StockAlert::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (StockAlert $alert) => $this->payload($alert))
            ->values();

        $networks = Dataprice::query()
            ->select('network')
            ->distinct()
            ->orderBy('network')
            ->pluck('network')
            ->filter()
            ->values()
            ->all();

        return ApiResponse::success([
            'alerts' => $alerts,
            'networks' => $networks,
        ], 'Stock alerts retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'network' => ['required', 'string', 'max:64'],
        ]);

        $alert = StockAlert::firstOrCreate(
            ['user_id' => $request->user()->id, 'network' => $data['network']],
            ['active' => true]
        );

        return ApiResponse::created($this->payload($alert), 'Back-in-stock alert created successfully');
    }

    public function toggle(Request $request, int $id): JsonResponse
    {
        $alert = StockAlert::where('user_id', $request->user()->id)->find($id);

        if (! $alert) {
            return ApiResponse::error('Stock alert not found.', 404, [], 'stock_alert_not_found');
        }

        $alert->update(['active' => ! $alert->active]);

        return ApiResponse::success(
            $this->payload($alert->fresh()),
            $alert->active ? 'Stock alert resumed' : 'Stock alert paused'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $alert = StockAlert::where('user_id', $request->user()->id)->find($id);

        if (! $alert) {
            return ApiResponse::error('Stock alert not found.', 404, [], 'stock_alert_not_found');
        }

        $alert->delete();

        return ApiResponse::message('Stock alert removed successfully');
    }

    private function payload(StockAlert $alert): array
    {
        return [
            'id' => $alert->id,
            'network' => $alert->network,
            'active' => (bool) $alert->active,
            'last_notified_at' => $alert->last_notified_at?->toIso8601String(),
        ];
    }
}
