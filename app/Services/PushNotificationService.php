<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PushNotificationService
{
    public function send(User $user, string $title, string $body, array $data = []): void
    {
        if (! $user->notify_push) {
            return;
        }

        $tokens = DeviceToken::where('user_id', $user->id)->pluck('token');

        if ($tokens->isEmpty()) {
            return;
        }

        $credentials = $this->credentials();

        if ($credentials === null) {
            return;
        }

        $accessToken = $this->accessToken($credentials);

        if ($accessToken === null) {
            return;
        }

        $projectId = $credentials['project_id']
            ?? config('services.firebase.project_id')
            ?? env('FIREBASE_PROJECT_ID');

        if (empty($projectId)) {
            return;
        }

        $endpoint = 'https://fcm.googleapis.com/v1/projects/'.$projectId.'/messages:send';
        $payloadData = array_map(static fn ($value) => (string) $value, $data);

        foreach ($tokens as $token) {
            try {
                $response = Http::withToken($accessToken)
                    ->acceptJson()
                    ->post($endpoint, [
                        'message' => [
                            'token' => $token,
                            'notification' => [
                                'title' => $title,
                                'body' => $body,
                            ],
                            'data' => $payloadData,
                            'android' => [
                                'priority' => 'high',
                                'notification' => [
                                    'sound' => 'default',
                                ],
                            ],
                            'apns' => [
                                'payload' => [
                                    'aps' => [
                                        'sound' => 'default',
                                        'badge' => 1,
                                    ],
                                ],
                            ],
                        ],
                    ]);

                if ($response->status() === 404) {
                    DeviceToken::where('token', $token)->delete();
                } elseif (! $response->successful()) {
                    Log::warning('FCM push delivery failed', [
                        'user_id' => $user->id,
                        'status' => $response->status(),
                        'response' => $response->json('error.status'),
                    ]);
                }
            } catch (\Throwable $exception) {
                Log::warning('FCM push request failed', [
                    'user_id' => $user->id,
                    'exception' => $exception::class,
                ]);
            }
        }
    }

    private function credentials(): ?array
    {
        $path = config('services.firebase.credentials') ?: env('FIREBASE_CREDENTIALS');

        if (empty($path) || ! is_readable($path)) {
            return null;
        }

        try {
            $credentials = json_decode((string) file_get_contents($path), true);
        } catch (\Throwable $exception) {
            return null;
        }

        if (! is_array($credentials) || empty($credentials['client_email']) || empty($credentials['private_key'])) {
            return null;
        }

        return $credentials;
    }

    private function accessToken(array $credentials): ?string
    {
        $cached = Cache::get('firebase:access_token');

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $now = time();
        $header = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claims = $this->base64Url(json_encode([
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $signature = '';
        $signed = openssl_sign(
            $header.'.'.$claims,
            $signature,
            $credentials['private_key'],
            OPENSSL_ALGO_SHA256
        );

        if (! $signed) {
            return null;
        }

        $assertion = $header.'.'.$claims.'.'.$this->base64Url($signature);

        try {
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $assertion,
            ]);

            $token = $response->json('access_token');

            if (! $response->successful() || ! is_string($token) || $token === '') {
                Log::warning('Firebase access token request failed', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            Cache::put('firebase:access_token', $token, now()->addMinutes(55));

            return $token;
        } catch (\Throwable $exception) {
            Log::warning('Firebase access token request failed', [
                'exception' => $exception::class,
            ]);

            return null;
        }
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
