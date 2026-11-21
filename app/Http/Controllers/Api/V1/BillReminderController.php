<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BillReminder;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillReminderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $reminders = BillReminder::where('user_id', $request->user()->id)
            ->orderBy('remind_at')
            ->get()
            ->map(fn (BillReminder $reminder) => $this->payload($reminder))
            ->values();

        return ApiResponse::success($reminders, 'Reminders retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (BillReminder::where('user_id', $user->id)->where('active', true)->count() >= 50) {
            return ApiResponse::error(
                'You can have up to 50 active reminders. Delete an old reminder before adding another.',
                422,
                [],
                'reminder_limit_reached'
            );
        }

        $data = $this->validateReminder($request);

        $reminder = BillReminder::create($data + [
            'user_id' => $user->id,
            'active' => true,
        ]);

        return ApiResponse::created($this->payload($reminder), 'Reminder saved successfully');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $reminder = BillReminder::where('user_id', $request->user()->id)->find($id);

        if (! $reminder) {
            return ApiResponse::error('Reminder not found.', 404, [], 'reminder_not_found');
        }

        $reminder->update($this->validateReminder($request) + [
            'sent_at' => null,
            'active' => true,
        ]);

        return ApiResponse::success($this->payload($reminder->fresh()), 'Reminder updated successfully');
    }

    public function toggle(Request $request, int $id): JsonResponse
    {
        $reminder = BillReminder::where('user_id', $request->user()->id)->find($id);

        if (! $reminder) {
            return ApiResponse::error('Reminder not found.', 404, [], 'reminder_not_found');
        }

        $reminder->update(['active' => ! $reminder->active, 'sent_at' => null]);

        return ApiResponse::success(
            $this->payload($reminder->fresh()),
            $reminder->active ? 'Reminder resumed.' : 'Reminder paused.'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $reminder = BillReminder::where('user_id', $request->user()->id)->find($id);

        if (! $reminder) {
            return ApiResponse::error('Reminder not found.', 404, [], 'reminder_not_found');
        }

        $reminder->delete();

        return ApiResponse::message('Reminder deleted successfully');
    }

    private function validateReminder(Request $request): array
    {
        $rules = [
            'service' => ['required', 'in:airtime,data,electricity'],
            'label' => ['required', 'string', 'max:80'],
            'recipient' => ['required', 'string', 'max:20'],
            'provider' => ['nullable', 'string', 'max:80'],
            'frequency' => ['required', 'in:once,weekly,monthly'],
            'delivery_channel' => ['required', 'in:email,whatsapp,both'],
            'autopay_enabled' => ['nullable', 'boolean'],
            'autopay_amount' => ['nullable', 'numeric', 'min:50'],
            'remind_at' => ['required', 'date', 'after:now', 'before_or_equal:+1 year'],
        ];

        $rules['recipient'][] = $request->input('service') === 'electricity'
            ? 'digits_between:8,20'
            : 'digits:11';

        return $request->validate($rules);
    }

    private function payload(BillReminder $reminder): array
    {
        return [
            'id' => $reminder->id,
            'service' => $reminder->service,
            'label' => $reminder->label,
            'recipient' => $reminder->recipient,
            'provider' => $reminder->provider,
            'frequency' => $reminder->frequency,
            'delivery_channel' => $reminder->delivery_channel,
            'autopay_enabled' => (bool) $reminder->autopay_enabled,
            'autopay_amount' => (float) ($reminder->autopay_amount ?? 0),
            'autopay_last_error' => $reminder->autopay_last_error,
            'remind_at' => $reminder->remind_at?->toIso8601String(),
            'sent_at' => $reminder->sent_at?->toIso8601String(),
            'active' => (bool) $reminder->active,
        ];
    }
}
