<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\NotificationResource;
use App\Models\UserNotification;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'unread' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = UserNotification::where('user_id', $request->user()->id)
            ->when($request->boolean('unread'), fn ($query) => $query->whereNull('read_at'))
            ->latest();

        $paginator = $query->paginate((int) ($data['per_page'] ?? 20));

        return ApiResponse::paginated($paginator, NotificationResource::class, 'Notifications retrieved successfully', [
            'unread_count' => UserNotification::where('user_id', $request->user()->id)->whereNull('read_at')->count(),
        ]);
    }

    public function markRead(Request $request, int $id): JsonResponse
    {
        $notification = UserNotification::where('user_id', $request->user()->id)->find($id);

        if (! $notification) {
            return ApiResponse::error('Notification not found.', 404, [], 'notification_not_found');
        }

        if ($notification->read_at === null) {
            $notification->forceFill(['read_at' => now()])->save();
        }

        return ApiResponse::success(
            new NotificationResource($notification->fresh()),
            'Notification marked as read'
        );
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $updated = UserNotification::where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return ApiResponse::success(['updated' => $updated], 'All notifications marked as read');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $notification = UserNotification::where('user_id', $request->user()->id)->find($id);

        if (! $notification) {
            return ApiResponse::error('Notification not found.', 404, [], 'notification_not_found');
        }

        $notification->delete();

        return ApiResponse::message('Notification deleted');
    }
}
