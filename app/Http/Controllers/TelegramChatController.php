<?php

namespace App\Http\Controllers;

use App\Models\TelegramConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramChatController extends Controller
{
    public function customerMessages()
    {
        $conversation = $this->customerConversation();

        return response()->json([
            'messages' => $conversation
                ? $conversation->messages()->latest()->limit(200)->get()->reverse()->values()->map(fn ($message) => [
                    'id' => $message->id,
                    'direction' => $message->direction,
                    'body' => $message->body,
                    'attachment_url' => $message->attachment_path ? asset('storage/' . $message->attachment_path) : null,
                    'created_at' => $message->created_at?->toIso8601String(),
                ])
                : [],
        ]);
    }

    public function customerTyping()
    {
        $conversation = $this->customerConversation(create: true);
        \Illuminate\Support\Facades\Cache::put('typing:' . $conversation->id . ':customer', true, 5);

        return response()->json(['ok' => true]);
    }

    public function customerTypingStatus($id)
    {
        $this->authorizeStaff();
        $typing = (bool) \Illuminate\Support\Facades\Cache::get('typing:' . $id . ':customer', false);

        return response()->json(['typing' => $typing]);
    }

    public function customerSend(Request $request)
    {
        $data = $request->validate([
            'message' => 'nullable|string|max:4000',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if (empty($data['message']) && ! $request->hasFile('attachment')) {
            return response()->json(['message' => 'Message or attachment is required.'], 422);
        }

        $conversation = $this->customerConversation(create: true);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'public');
        }

        $message = $conversation->messages()->create([
            'sent_by' => Auth::id(),
            'direction' => 'customer',
            'body' => $data['message'] ?? '',
            'attachment_path' => $attachmentPath,
        ]);
        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'message' => [
                'id' => $message->id,
                'direction' => $message->direction,
                'body' => $message->body,
                'attachment_url' => $attachmentPath ? asset('storage/' . $attachmentPath) : null,
                'created_at' => $message->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function conversations()
    {
        $this->authorizeStaff();

        return response()->json(TelegramConversation::with(['user:id,fName,lName,email', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->limit(100)
            ->get()
            ->map(fn ($conversation) => [
                'id' => $conversation->id,
                'username' => str_starts_with($conversation->chat_id, 'web:g:')
                    ? 'Website guest #' . $conversation->id
                    : ($conversation->username ?: $conversation->user?->email ?: $conversation->chat_id),
                'last_message' => $conversation->latestMessage?->body,
                'last_message_at' => $conversation->last_message_at?->toIso8601String(),
            ]));
    }

    public function messages($id)
    {
        $this->authorizeStaff();
        $conversation = TelegramConversation::with('user:id,fName,lName,email')->findOrFail($id);

        return response()->json([
            'conversation' => [
                'id' => $conversation->id,
                'username' => $conversation->username ?: $conversation->user?->email ?: $conversation->chat_id,
            ],
            'messages' => $conversation->messages()->latest()->limit(200)->get()->reverse()->values()->map(fn ($message) => [
                'id' => $message->id,
                'direction' => $message->direction,
                'body' => $message->body,
                'attachment_url' => $message->attachment_path ? asset('storage/' . $message->attachment_path) : null,
                'created_at' => $message->created_at?->toIso8601String(),
            ]),
        ]);
    }

    public function reply(Request $request, $id)
    {
        $this->authorizeStaff();
        $data = $request->validate(['message' => 'required|string|max:4000']);
        $conversation = TelegramConversation::findOrFail($id);

        if (! str_starts_with($conversation->chat_id, 'web:')) {
            $token = config('services.telegram.bots.Tellarngbot.token');
            abort_if(! $token, 503, 'Telegram bot is not configured.');

            try {
                $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $conversation->chat_id,
                    'text' => $data['message'],
                ]);
                $response->throw();
                if (! $response->json('ok')) {
                    throw new \RuntimeException('Telegram did not accept the reply.');
                }
            } catch (\Throwable $exception) {
                Log::error('Telegram staff reply failed', [
                    'conversation_id' => $conversation->id,
                    'exception' => $exception::class,
                ]);

                return response()->json(['message' => 'Telegram reply was not sent.'], 502);
            }
        }

        $message = $conversation->messages()->create([
            'sent_by' => Auth::id(),
            'direction' => 'staff',
            'body' => $data['message'],
        ]);
        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'message' => [
                'id' => $message->id,
                'direction' => $message->direction,
                'body' => $message->body,
                'attachment_url' => $message->attachment_path ? asset('storage/' . $message->attachment_path) : null,
                'created_at' => $message->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    private function authorizeStaff(): void
    {
        $user = Auth::user();
        abort_unless($user && in_array((int) $user->role, [2, 7], true), 403);
    }

    private function customerConversation(bool $create = false): ?TelegramConversation
    {
        $user = Auth::user();
        $chatId = $user
            ? 'web:' . $user->getKey()
            : 'web:g:' . substr(hash('sha256', request()->session()->getId()), 0, 58);
        $conversation = TelegramConversation::where('chat_id', $chatId)->first();

        if (! $conversation && $create) {
            $conversation = TelegramConversation::firstOrCreate(
                ['chat_id' => $chatId],
                [
                    'username' => $user?->email,
                    'user_id' => $user?->getKey(),
                    'last_message_at' => now(),
                ]
            );
        }

        abort_if(
            $conversation && $user && (int) $conversation->user_id !== (int) $user->getKey(),
            404
        );
        abort_if($conversation && ! $user && $conversation->user_id !== null, 404);

        return $conversation;
    }
}
