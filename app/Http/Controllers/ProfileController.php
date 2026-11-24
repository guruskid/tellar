<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\BillReminder;
use App\Models\DataPin;
use App\Models\Esim;
use App\Models\PriceAlert;
use App\Models\ScheduledPurchase;
use App\Models\Slider;
use App\Models\StockAlert;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamWalletRequest;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class ProfileController extends Controller
{
    public function apiProfile(Request $request)
    {
        $user = $request->user();

        if (! $user) {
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

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $request->validate([
            'number' => 'nullable|string|max:20|unique:users,number,'.$user->id,
            'whatsapp' => 'nullable|digits:11',
            'telegram' => 'nullable|string|max:50|unique:users,telegram_username,'.$user->id,
            'date_of_birth' => 'nullable|date|before_or_equal:today|after:1900-01-01',
        ], [
            'number.string' => 'Phone number must be a string',
            'number.max' => 'Phone number must not exceed 20 characters',
            'number.unique' => 'Phone number is already taken',
            'whatsapp.string' => 'WhatsApp number must be a string',
            'whatsapp.digits' => 'WhatsApp number must be 11 digits',
            'whatsapp.max' => 'WhatsApp number must not exceed 20 characters',
            'whatsapp.unique' => 'WhatsApp number is already taken',
            'telegram.string' => 'Telegram handle must be a string',
            'telegram.max' => 'Telegram handle must not exceed 50 characters',
            'telegram.unique' => 'Telegram handle is already taken',
        ]);

        $whatsapp = $request->input('whatsapp');
        $whatsappNumber = null;
        if ($whatsapp !== null && $whatsapp !== '') {
            $digits = preg_replace('/\D+/', '', (string) $whatsapp);
            $whatsappNumber = str_starts_with($digits, '0')
                ? '234'.substr($digits, 1)
                : $digits;

            if (User::where('whatsappNumber', $whatsappNumber)
                ->where('id', '!=', $user->id)
                ->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'WhatsApp number is already taken',
                ], 422);
            }
        }

        $user->update(array_filter([
            'number' => $request->input('number'),
            'whatsappNumber' => $whatsappNumber,
            'telegram_username' => $request->input('telegram'),
            'date_of_birth' => $request->input('date_of_birth'),
        ], static fn ($value) => $value !== null));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ], 200);
    }

    public function apiChangePassword(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $request->validate([
            'current_password' => 'required|string',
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

        if (! Hash::check($request->input('current_password'), $user->password)) {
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

        $user->update(['password' => Hash::make($request->input('new_password'))]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ], 200);
    }

    public function apiDeleteProfile(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 401);
        }

        $user->update(['status' => 'inactive']);

        DB::transaction(function () use ($user) {
            // Remove devices and vouchers that could still be used.
            Esim::where('user_id', $user->id)->delete();
            DataPin::where('user_id', $user->id)
                ->where('status', 'unused')
                ->update(['status' => 'cancelled']);

            // Stop anything that would run after deletion.
            ScheduledPurchase::where('user_id', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);
            BillReminder::where('user_id', $user->id)->update(['active' => false]);
            PriceAlert::where('user_id', $user->id)->update(['active' => false]);
            StockAlert::where('user_id', $user->id)->update(['active' => false]);

            TeamWalletRequest::where('user_id', $user->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'note' => 'Account deleted',
                ]);

            // Leave shared teams cleanly: hand ownership to the oldest member,
            // or remove the team when nobody else remains.
            TeamMember::where('user_id', $user->id)->delete();

            Team::where('owner_id', $user->id)->get()->each(function (Team $team) use ($user) {
                $nextOwner = TeamMember::where('team_id', $team->id)
                    ->where('user_id', '!=', $user->id)
                    ->orderBy('id')
                    ->first();

                if ($nextOwner) {
                    $team->update(['owner_id' => $nextOwner->user_id]);
                    $nextOwner->update([
                        'role' => 'owner',
                        'can_spend' => true,
                        'use_shared_wallet' => true,
                    ]);
                    $nextOwner->user?->forceFill(['team_id' => $team->id])->save();
                } else {
                    TeamWalletRequest::where('team_id', $team->id)->delete();
                    $team->delete();
                }
            });

            $user->forceFill(['team_id' => null])->save();
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Your account has been deleted. Your active eSIMs, unused DataPins, schedules and alerts have been closed.',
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
                    'image' => asset('storage/'.$slider->image),
                ];
            });

        // If user is logged in
        if ($user) {
            $walletBalance = $user->wallet->current_balance ?? 0;
            $virtualAccount = Account::where('user_id', $user->id)->first();

            $recentTransactions = $user->transactions()
                ->select('id', 'order_id', 'type', 'amount', 'status', 'created_at')
                ->latest()
                ->take(5)
                ->get();

            $dashboardData = [
                'greeting' => "{$greeting},",
                'user' => [
                    'name' => trim(ucfirst($user->fName).' '.ucfirst($user->lName)),
                    'email' => $user->email,
                    'status' => $user->status,
                    'referral_code' => $user->referral,
                ],
                'wallet' => [
                    'balance' => $walletBalance,
                    'virtual_account' => $virtualAccount ? [
                        'bank_name' => $virtualAccount->bank_name,
                        'account_number' => $virtualAccount->account_number,
                        'account_name' => $virtualAccount->account_name,
                    ] : null,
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

        // If user is NOT logged in (guest): show a small, anonymised live feed.
        // Never expose order IDs, references, emails or customer details.
        $randomTransactions = Transaction::select('type', 'amount', 'status', 'created_at')
            ->whereIn('status', [
                'success',
                'successful',
                'approved',
                'delivered',
                'pending',
                'processing',
            ])
            ->latest()
            ->take(10)
            ->get();

        $dashboardData = [
            'greeting' => "{$greeting},",
            'user' => [
                'name' => 'My Boss 👑',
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

    public function apiSettings(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Settings retrieved successfully',
            'data' => $this->settingsPayload($user),
        ]);
    }

    public function apiUpdateSettings(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'notify_email' => ['nullable', 'boolean'],
            'notify_whatsapp' => ['nullable', 'boolean'],
            'notify_telegram' => ['nullable', 'boolean'],
            'notify_low_balance' => ['nullable', 'boolean'],
            'notify_push' => ['nullable', 'boolean'],
            'two_factor_enabled' => ['nullable', 'boolean'],
        ]);

        if ($request->has('two_factor_enabled')
            && (bool) $request->boolean('two_factor_enabled') !== (bool) $user->two_factor_enabled) {
            $request->validate(['current_password' => ['required', 'string']]);

            if (! Hash::check((string) $request->input('current_password'), $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your current password is incorrect.',
                ], 422);
            }
        }

        $updates = [];

        foreach ([
            'notify_email',
            'notify_whatsapp',
            'notify_telegram',
            'notify_low_balance',
            'notify_push',
        ] as $key) {
            if ($request->has($key)) {
                $updates[$key] = $request->boolean($key);
            }
        }

        if ($request->has('two_factor_enabled')) {
            $updates['two_factor_enabled'] = $request->boolean('two_factor_enabled');
        }

        if ($updates !== []) {
            $user->update($updates);
        }

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully',
            'data' => $this->settingsPayload($user->fresh()),
        ]);
    }

    public function apiLogoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Signed out of all devices',
        ]);
    }

    private function settingsPayload($user): array
    {
        return [
            'notify_email' => (bool) $user->notify_email,
            'notify_whatsapp' => (bool) $user->notify_whatsapp,
            'notify_telegram' => (bool) $user->notify_telegram,
            'notify_low_balance' => (bool) $user->notify_low_balance,
            'notify_push' => (bool) ($user->notify_push ?? true),
            'two_factor_enabled' => (bool) $user->two_factor_enabled,
            'kyc_status' => $user->kyc_status ?: 'unverified',
        ];
    }
}
