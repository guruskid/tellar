<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    private const CACHE_MINUTES = 10;

    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return ApiResponse::success([
            'connected' => $user->whatsappNumber !== null
                && $user->whatsappNumber !== ''
                && $user->is_whatsapp_verified !== null,
            'number' => $user->whatsappNumber,
            'verified_at' => $user->is_whatsapp_verified,
        ], 'WhatsApp status retrieved successfully');
    }

    public function start(Request $request): JsonResponse
    {
        $data = $request->validate([
            'number' => ['required', 'digits:11'],
        ], [
            'number.digits' => 'Enter an 11-digit WhatsApp number.',
        ]);

        $number = $this->normalizeNumber($data['number']);

        if ($number === null) {
            return ApiResponse::error('Enter a valid WhatsApp number.', 422, [], 'invalid_whatsapp_number');
        }

        $user = $request->user();

        if (User::where('whatsappNumber', $number)->where('id', '!=', $user->id)->exists()) {
            return ApiResponse::error(
                'This WhatsApp number is already linked to another Tellar account.',
                422,
                [],
                'whatsapp_number_taken'
            );
        }

        $code = (string) random_int(100000, 999999);

        Cache::put('whatsapp-connect:'.$user->id, [
            'number' => $number,
            'code_hash' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(self::CACHE_MINUTES),
        ], now()->addMinutes(self::CACHE_MINUTES));

        try {
            $response = sendWhatsAppMessage(
                $number,
                "Your Tellar verification code is *{$code}*. It expires in ".self::CACHE_MINUTES.' minutes.'
            );

            if (is_array($response) && isset($response['error'])) {
                throw new \RuntimeException('WhatsApp delivery failed');
            }
        } catch (\Throwable $exception) {
            Cache::forget('whatsapp-connect:'.$user->id);
            Log::warning('WhatsApp verification code failed', [
                'user_id' => $user->id,
                'exception' => $exception::class,
            ]);

            return ApiResponse::error(
                'We could not send the WhatsApp code. Please try again.',
                502,
                [],
                'whatsapp_send_failed'
            );
        }

        return ApiResponse::success([
            'number' => $number,
            'masked_number' => $this->mask($number),
            'expires_in' => self::CACHE_MINUTES * 60,
        ], 'A verification code was sent to your WhatsApp.');
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $payload = Cache::get('whatsapp-connect:'.$user->id);

        if (! is_array($payload) || now()->greaterThan($payload['expires_at'])) {
            Cache::forget('whatsapp-connect:'.$user->id);

            return ApiResponse::error(
                'Your WhatsApp code has expired. Please request a new one.',
                419,
                [],
                'whatsapp_code_expired'
            );
        }

        if (! hash_equals($payload['code_hash'], hash('sha256', (string) $data['code']))) {
            return ApiResponse::error(
                'The WhatsApp code is incorrect.',
                422,
                [],
                'whatsapp_code_invalid'
            );
        }

        $number = (string) $payload['number'];
        Cache::forget('whatsapp-connect:'.$user->id);

        $user->forceFill([
            'whatsappNumber' => $number,
            'is_whatsapp_verified' => now(),
            'notify_whatsapp' => true,
        ])->save();

        try {
            sendWhatsAppMessage(
                $number,
                "You're connected to *Tellar* on WhatsApp. Reply *Hi* to see what you can do."
            );
        } catch (\Throwable $exception) {
            Log::warning('WhatsApp welcome message failed', ['user_id' => $user->id]);
        }

        return ApiResponse::success([
            'connected' => true,
            'number' => $number,
            'verified_at' => $user->is_whatsapp_verified,
        ], 'WhatsApp connected successfully.');
    }

    private function normalizeNumber(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value);

        if (! is_string($digits) || strlen($digits) < 10) {
            return null;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            return '234'.substr($digits, 1);
        }

        if (str_starts_with($digits, '234') && strlen($digits) === 13) {
            return $digits;
        }

        return strlen($digits) >= 10 ? $digits : null;
    }

    private function mask(string $number): string
    {
        if (strlen($number) < 6) {
            return $number;
        }

        return substr($number, 0, 4).'•••'.substr($number, -3);
    }
}
