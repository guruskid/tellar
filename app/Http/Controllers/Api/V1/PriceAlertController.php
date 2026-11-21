<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Dataprice;
use App\Models\PriceAlert;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriceAlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $alerts = PriceAlert::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (PriceAlert $alert) => $this->payload($alert))
            ->values();

        return ApiResponse::success([
            'alerts' => $alerts,
            'networks' => $this->networks(),
        ], 'Price alerts retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'network' => ['required', 'string', 'max:64'],
            'threshold_price' => ['required', 'numeric', 'min:1'],
        ]);

        $alert = PriceAlert::create([
            'user_id' => $request->user()->id,
            'network' => $data['network'],
            'threshold_price' => $data['threshold_price'],
            'active' => true,
        ]);

        return ApiResponse::created($this->payload($alert), 'Price alert created successfully');
    }

    public function toggle(Request $request, int $id): JsonResponse
    {
        $alert = PriceAlert::where('user_id', $request->user()->id)->find($id);

        if (! $alert) {
            return ApiResponse::error('Price alert not found.', 404, [], 'price_alert_not_found');
        }

        $alert->update(['active' => ! $alert->active]);

        return ApiResponse::success(
            $this->payload($alert->fresh()),
            $alert->active ? 'Price alert resumed' : 'Price alert paused'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $alert = PriceAlert::where('user_id', $request->user()->id)->find($id);

        if (! $alert) {
            return ApiResponse::error('Price alert not found.', 404, [], 'price_alert_not_found');
        }

        $alert->delete();

        return ApiResponse::message('Price alert removed successfully');
    }

    private function payload(PriceAlert $alert): array
    {
        return [
            'id' => $alert->id,
            'network' => $alert->network,
            'threshold_price' => (float) $alert->threshold_price,
            'active' => (bool) $alert->active,
            'last_notified_at' => $alert->last_notified_at?->toIso8601String(),
        ];
    }

    private function networks(): array
    {
        return Dataprice::query()
            ->select('network')
            ->distinct()
            ->orderBy('network')
            ->pluck('network')
            ->filter()
            ->values()
            ->all();
    }
}
