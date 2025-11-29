<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;
use App\Models\Slider;

class ProfileController extends Controller
{
    public function apiProfile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => $user,
        ], 200);
    }

    public function apiUpdateProfile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $request->validate([
            'number' => 'nullable|string|max:20|unique:users,number,' . $user->id,
            'whatsapp' => 'nullable|string|max:20|unique:users,whatsapp,' . $user->id,
            'telegram' => 'nullable|string|max:50|unique:users,telegram,' . $user->id,
        ], [
            'number.string' => 'Phone number must be a string',
            'number.max' => 'Phone number must not exceed 20 characters',
            'number.unique' => 'Phone number is already taken',
            'whatsapp.string' => 'WhatsApp number must be a string',
            'whatsapp.max' => 'WhatsApp number must not exceed 20 characters',
            'whatsapp.unique' => 'WhatsApp number is already taken',
            'telegram.string' => 'Telegram handle must be a string',
            'telegram.max' => 'Telegram handle must not exceed 50 characters',
            'telegram.unique' => 'Telegram handle is already taken',
        ]);

        $user->update($request->only(['number', 'whatsapp', 'telegram'], ['updated_at' => now()]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ], 200);
    }

    public function apiChangePassword(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $request->validate([
            'new_password' => 'required|string|min:6|same:new_password_confirm',
            'new_password_confirm' => 'required|string|min:6|same:new_password',
        ], [
            'new_password.required' => 'New password is required',
            'new_password.string' => 'New password must be a string',
            'new_password.min' => 'New password must be at least 6 characters',
            'new_password.same' => 'New password does not match confirmation',
            'new_password_confirm.required' => 'New password confirmation is required',
            'new_password_confirm.string' => 'New password confirmation must be a string',
            'new_password_confirm.min' => 'New password confirmation must be at least 6 characters',
            'new_password_confirm.same' => 'New password confirmation does not match new password',
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        if (Hash::check($request->input('new_password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password cannot be the same as current password',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->input('new_password'))], ['updated_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ], 200);
    }

    public function apiDeleteProfile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $user->update(['status' => 'inactive']);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Profile deleted successfully',
        ], 200);
    }

    public function apiRestoreProfile($id)
    {
        $user = User::withTrashed()->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        $user->restore();

        return response()->json([
            'success' => true,
            'message' => 'Profile restored successfully',
        ], 200);
    }

    public function apiDashboard(Request $request)
    {
        $token = $request->bearerToken();
        $user = null;

        if ($token) {
            $accessToken = PersonalAccessToken::findToken($token);
            if ($accessToken) {
                $user = $accessToken->tokenable;
            }
        }

        // Determine greeting based on current timef
        $hour = Carbon::now()->format('H');
        if ($hour < 12) {
            $greeting = 'Good morning 🌅 ';
        } elseif ($hour < 17) {
            $greeting = 'Good afternoon 🌞';
        } else {
            $greeting = 'Good evening 🌙';
        }

        // Load slider images only
        $sliders = Slider::where('status', 'active')
            ->where('type', 'app')
            ->select('image')
            ->get()
            ->map(function ($slider) {
                return [
                    'image' => asset('storage/' . $slider->image),
                ];
            });

        // If user is logged in
        if ($user) {
            $walletBalance = $user->wallet->current_balance ?? 0;

            $recentTransactions = $user->transactions()
                ->select('id', 'order_id', 'type', 'amount', 'status', 'created_at')
                ->latest()
                ->take(5)
                ->get();

            $dashboardData = [
                'greeting' => "{$greeting},",
                'user' => [
                    'name' => trim(ucfirst($user->fName) . ' ' . ucfirst($user->lName)),
                    'email' => $user->email,
                    'status' => $user->status,
                    'referral_code' => $user->referral_code,
                ],
                'wallet' => [
                    'balance' => $walletBalance,
                ],
                'sliders' => $sliders,
                'transactions' => $recentTransactions,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Dashboard data retrieved successfully',
                'data' => $dashboardData,
            ], 200);
        }

        // If user is NOT logged in (guest)
        $randomTransactions = Transaction::select('id', 'order_id', 'type', 'amount', 'status', 'created_at')
            ->inRandomOrder()
            ->get();

        $dashboardData = [
            'greeting' => "{$greeting},",
            'user' => [
                'name' => 'My Boss 👑'
            ],
            'wallet' => [
                'balance' => null,
            ],
            'sliders' => $sliders,
            'transactions' => $randomTransactions,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Guest dashboard data retrieved successfully',
            'data' => $dashboardData,
        ], 200);
    }
}
