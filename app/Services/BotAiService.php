<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class BotAiService
{
    private const MAX_MESSAGE_LENGTH = 800;

    public function reply(string $message, string $channel, string $senderId): ?string
    {
        $message = trim($message);
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if ($message === '' || strlen($message) > self::MAX_MESSAGE_LENGTH || !is_string($apiKey) || $apiKey === '') {
            return null;
        }

        // The scripted bot owns numeric choices and active transaction steps.
        if (preg_match('/^\d+$/', $message)) {
            return null;
        }

        $limitKey = 'bot-ai:' . $channel . ':' . hash('sha256', $senderId);

        if (RateLimiter::tooManyAttempts($limitKey, 5)) {
            return 'I’m getting several messages at once. Please try again in a minute, or type *Hello* to use the menu.';
        }

        RateLimiter::hit($limitKey, 60);

        $instructions = <<<'PROMPT'
You are Tellar's brief support assistant for WhatsApp and Telegram.
Tellar offers airtime, mobile data, electricity payments, and account support.
Answer general questions in a friendly, concise way, using plain text that works in a chat message.
Do not claim to see a user's account, balance, transaction, identity, or private information.
Do not collect passwords, one-time codes, payment card details, or API credentials.
Never initiate, approve, cancel, or promise a transaction. Transactions must go through the bot's existing menu.
Do not invent prices, fees, promotions, service availability, or account policies. For current prices, direct the user to the Tellar app or website. For account-specific help, direct them to tellar.ng/support.
If you do not know, say so briefly and point the user to support.
PROMPT;

        try {
            $response = Http::withHeaders([
                'X-goog-api-key' => $apiKey,
            ])
                ->connectTimeout(3)
                ->timeout(8)
                ->post('https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode((string) $model) . ':generateContent', [
                    'systemInstruction' => [
                        'parts' => [['text' => $instructions]],
                    ],
                    'contents' => [[
                        'role' => 'user',
                        'parts' => [['text' => $message]],
                    ]],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 180,
                    ],
                ]);

            if (!$response->successful()) {
                Log::warning('Bot AI request failed', [
                    'channel' => $channel,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $parts = $response->json('candidates.0.content.parts', []);
            $text = collect($parts)
                ->pluck('text')
                ->filter(fn ($part) => is_string($part))
                ->implode("\n");
            $text = trim($text);

            return $text === '' ? null : mb_substr($text, 0, 1200);
        } catch (\Throwable $exception) {
            Log::warning('Bot AI request threw an exception', [
                'channel' => $channel,
                'exception' => $exception::class,
            ]);

            return null;
        }
    }
}
