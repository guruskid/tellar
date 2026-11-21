<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TransactionResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\WalletResource;
use App\Models\Slider;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user('sanctum');

        $sliders = Slider::where('status', 'active')
            ->where('type', 'app')
            ->select('title', 'sub_title', 'description', 'image')
            ->get()
            ->map(fn (Slider $slider) => [
                'title' => $slider->title,
                'subtitle' => $slider->sub_title,
                'description' => $slider->description,
                'image' => asset('storage/'.$slider->image),
            ])
            ->values();

        $hour = (int) Carbon::now()->format('H');
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        if (! $user) {
            return ApiResponse::success([
                'greeting' => $greeting,
                'user' => [
                    'name' => 'Guest',
                    'authenticated' => false,
                ],
                'wallet' => null,
                'sliders' => $sliders,
                // Never expose other customers' transactions to a guest.
                'transactions' => [],
                'unread_notifications' => 0,
                'stats' => [
                    'transactions' => 0,
                    'successful' => 0,
                    'pending' => 0,
                ],
            ], 'Dashboard retrieved successfully');
        }

        $user->load('wallet');
        $transactions = $user->transactions()->latest()->take(5)->get();

        $counts = $user->transactions()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as successful, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending', ['successful', 'delivered', 'pending'])
            ->first();

        return ApiResponse::success([
            'greeting' => $greeting.', '.ucfirst((string) $user->fName),
            'user' => new UserResource($user),
            'wallet' => $user->wallet ? new WalletResource($user->wallet) : null,
            'sliders' => $sliders,
            'transactions' => TransactionResource::collection($transactions)->resolve(),
            'unread_notifications' => $user->unreadNotifications()->count(),
            'stats' => [
                'transactions' => (int) ($counts->total ?? 0),
                'successful' => (int) ($counts->successful ?? 0),
                'pending' => (int) ($counts->pending ?? 0),
            ],
        ], 'Dashboard retrieved successfully');
    }

    public function onboarding(): JsonResponse
    {
        $sliders = Slider::where('type', 'onboard')
            ->where('status', 'active')
            ->select('sub_title', 'title', 'description', 'image')
            ->get()
            ->map(fn (Slider $slider) => [
                'title' => $slider->title,
                'subtitle' => $slider->sub_title,
                'description' => $slider->description,
                'image' => asset('storage/'.$slider->image),
            ])
            ->values();

        return ApiResponse::success($sliders, 'Onboarding slides retrieved successfully');
    }
}
