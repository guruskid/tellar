<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ScheduledPurchase;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScheduledPurchaseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $schedules = ScheduledPurchase::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (ScheduledPurchase $schedule) => $this->payload($schedule))
            ->values();

        return ApiResponse::success($schedules, 'Scheduled purchases retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:airtime,data,electricity'],
            'frequency' => ['required', 'in:once,weekly,monthly'],
            'next_run_at' => ['required', 'date', 'after:now'],
            'payload' => ['required', 'array'],
        ]);

        $payload = (array) $request->input('payload', []);
        $payloadValidator = Validator::make($payload, $this->payloadRules($data['type']));

        if ($payloadValidator->fails()) {
            return ApiResponse::error(
                'The purchase details are incomplete.',
                422,
                $payloadValidator->errors()->toArray(),
                'invalid_payload'
            );
        }

        if (ScheduledPurchase::where('user_id', $request->user()->id)->where('status', 'active')->count() >= 30) {
            return ApiResponse::error(
                'You can have up to 30 active scheduled purchases.',
                422,
                [],
                'schedule_limit_reached'
            );
        }

        $schedule = ScheduledPurchase::create([
            'user_id' => $request->user()->id,
            'type' => $data['type'],
            'payload' => $payload,
            'frequency' => $data['frequency'],
            'next_run_at' => $data['next_run_at'],
            'status' => 'active',
        ]);

        return ApiResponse::created($this->payload($schedule), 'Scheduled purchase created successfully');
    }

    private function payloadRules(string $type): array
    {
        $rules = ['amount' => ['required', 'numeric', 'min:50']];

        return match ($type) {
            'data' => $rules + [
                'number' => ['required', 'digits:11'],
                'service_id' => ['required', 'string', 'max:64'],
                'product_code' => ['required', 'string', 'max:64'],
            ],
            'electricity' => $rules + [
                'meternumber' => ['required', 'string', 'max:64'],
                'service_id' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'digits:11'],
            ],
            default => $rules + [
                'number' => ['required', 'digits:11'],
                'service_id' => ['required', 'string', 'max:64'],
                'service_type' => ['nullable', 'string', 'max:32'],
            ],
        };
    }

    public function toggle(Request $request, int $id): JsonResponse
    {
        $schedule = ScheduledPurchase::where('user_id', $request->user()->id)->find($id);

        if (! $schedule) {
            return ApiResponse::error('Scheduled purchase not found.', 404, [], 'schedule_not_found');
        }

        if (! in_array($schedule->status, ['active', 'paused'], true)) {
            return ApiResponse::error('This scheduled purchase can no longer be paused or resumed.', 422, [], 'schedule_not_toggleable');
        }

        $status = $schedule->status === 'active' ? 'paused' : 'active';
        $schedule->update(['status' => $status]);

        return ApiResponse::success(
            $this->payload($schedule->fresh()),
            $status === 'active' ? 'Scheduled purchase resumed.' : 'Scheduled purchase paused.'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $schedule = ScheduledPurchase::where('user_id', $request->user()->id)->find($id);

        if (! $schedule) {
            return ApiResponse::error('Scheduled purchase not found.', 404, [], 'schedule_not_found');
        }

        $schedule->delete();

        return ApiResponse::message('Scheduled purchase deleted successfully');
    }

    private function payload(ScheduledPurchase $schedule): array
    {
        return [
            'id' => $schedule->id,
            'type' => $schedule->type,
            'payload' => $schedule->payload ?? [],
            'frequency' => $schedule->frequency,
            'next_run_at' => $schedule->next_run_at?->toIso8601String(),
            'last_run_at' => $schedule->last_run_at?->toIso8601String(),
            'status' => $schedule->status,
        ];
    }
}
