<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function active(Request $request): JsonResponse
    {
        $user = Auth::guard('sanctum')->user();
        $audiences = $user ? ['all', 'users'] : ['all', 'guests'];

        $announcement = Announcement::live()
            ->whereIn('audience', $audiences)
            ->latest('id')
            ->first();

        return ApiResponse::success(
            $announcement ? $this->payload($announcement) : null,
            $announcement ? 'Announcement retrieved' : 'No announcement available'
        );
    }

    private function payload(Announcement $announcement): array
    {
        return [
            'id' => $announcement->id,
            'title' => $announcement->title,
            'body' => $announcement->body,
            'image_url' => $announcement->image_url,
            'action_label' => $announcement->action_label,
            'action_route' => $announcement->action_route,
            'starts_at' => $announcement->starts_at?->toIso8601String(),
            'ends_at' => $announcement->ends_at?->toIso8601String(),
        ];
    }
}
