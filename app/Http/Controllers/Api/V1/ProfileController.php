<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return ApiResponse::success(
            new UserResource($request->user()->load('wallet')),
            'Profile retrieved successfully'
        );
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:50', 'regex:/^[a-zA-Z\s\'-]+$/u'],
            'last_name' => ['sometimes', 'string', 'max:50', 'regex:/^[a-zA-Z\s\'-]+$/u'],
            'phone' => ['sometimes', 'digits:11', Rule::unique('users', 'number')->ignore($user->id)],
            'whatsapp_number' => ['sometimes', 'nullable', 'digits:11'],
            'telegram_username' => ['sometimes', 'nullable', 'string', 'max:50', Rule::unique('users', 'telegram_username')->ignore($user->id)],
            'notify_email' => ['sometimes', 'boolean'],
            'notify_whatsapp' => ['sometimes', 'boolean'],
            'notify_telegram' => ['sometimes', 'boolean'],
            'notify_low_balance' => ['sometimes', 'boolean'],
            'marketing_opt_out' => ['sometimes', 'boolean'],
            'date_of_birth' => ['sometimes', 'nullable', 'date', 'before_or_equal:today', 'after:1900-01-01'],
        ]);

        $attributes = [];
        $map = [
            'first_name' => 'fName',
            'last_name' => 'lName',
            'phone' => 'number',
            'telegram_username' => 'telegram_username',
            'notify_email' => 'notify_email',
            'notify_whatsapp' => 'notify_whatsapp',
            'notify_telegram' => 'notify_telegram',
            'notify_low_balance' => 'notify_low_balance',
            'date_of_birth' => 'date_of_birth',
        ];

        if (array_key_exists('whatsapp_number', $data)) {
            $digits = preg_replace('/\D+/', '', (string) $data['whatsapp_number']);
            $number = str_starts_with($digits, '0')
                ? '234'.substr($digits, 1)
                : $digits;

            if (User::where('whatsappNumber', $number)
                ->where('id', '!=', $user->id)
                ->exists()) {
                return ApiResponse::error(
                    'This WhatsApp number is already linked to another account.',
                    422,
                    [],
                    'whatsapp_number_taken'
                );
            }

            $attributes['whatsappNumber'] = $number;
        }

        foreach ($map as $input => $column) {
            if (array_key_exists($input, $data)) {
                $attributes[$column] = $data[$input];
            }
        }

        if (array_key_exists('marketing_opt_out', $data)) {
            $attributes['marketing_unsubscribed_at'] = $data['marketing_opt_out'] ? now() : null;
        }

        if ($attributes !== []) {
            $user->forceFill($attributes)->save();
        }

        return ApiResponse::success(
            new UserResource($user->fresh()->load('wallet')),
            'Profile updated successfully'
        );
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['password'], $user->password)) {
            return ApiResponse::error('Your password is incorrect.', 422, [], 'invalid_password');
        }

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->forceFill(['status' => 'inactive'])->save();
            $user->delete();
        });

        return ApiResponse::message('Your account has been closed.');
    }
}
