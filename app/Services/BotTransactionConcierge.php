<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;

class BotTransactionConcierge
{
    public function reply(User $user, string $message): ?string
    {
        if (preg_match('/^(\/help|help|\/start|menu|what can you do|commands?)\b/i', trim($message))) {
            return "Tellar assistant help\n\n• Check a payment: send “status ORDER_ID” or “reference REF”.\n• View recent activity: ask “show my latest transactions”.\n• Get a person: send “support” or visit tellar.ng/support.\n• Start a service: type “Hello”.\n\nTransaction details are available only after your WhatsApp or Telegram account is linked and verified.";
        }
        if (preg_match('/\b(support|human|agent|representative|talk to someone)\b/i', $message)) {
            return "Tellar Support can help with this. Open tellar.ng/support and include your transaction/order ID if you have one. Never send your password, PIN code, or one-time login code in chat.";
        }
        if (!preg_match('/\b(transaction|transactions|order|payment|purchase|refund|status|reference|latest|recent)\b/i', $message)) {
            return null;
        }

        $limitKey = 'bot-transaction-concierge:' . $user->id;
        if (RateLimiter::tooManyAttempts($limitKey, 20)) {
            return 'I’m receiving too many transaction questions at once. Please try again in a minute.';
        }
        RateLimiter::hit($limitKey, 60);

        $query = Transaction::where('user_id', $user->id)->orderByDesc('created_at');
        preg_match_all('/\b[A-Z0-9]{6,24}\b/i', $message, $matches);
        $transaction = null;
        $stopWords = ['TRANSACTION', 'TRANSACTIONS', 'PAYMENT', 'PURCHASE', 'REFUND', 'STATUS', 'REFERENCE', 'LATEST', 'RECENT', 'LAST', 'ORDER', 'TELLAR', 'PLEASE', 'CHECK', 'WHAT', 'WHATS', 'SHOW', 'LIST', 'ABOUT', 'ELECTRICITY', 'AIRTIME', 'TOPUP', 'WALLET', 'PROCESSING', 'SUCCESS', 'APPROVED', 'FAILED', 'CANCELLED', 'CANCELED', 'DATA'];
        $explicitCode = preg_match('/\b(?:id|reference|ref|order)\s*[:#-]?\s*([A-Z0-9]{6,24})\b/i', $message, $explicitMatch)
            ? $explicitMatch[1]
            : null;
        $code = $explicitCode ?: collect($matches[0] ?? [])->first(function ($candidate) use ($stopWords) {
            $candidate = Str::upper($candidate);
            return !in_array($candidate, $stopWords, true) && preg_match('/\d/', $candidate);
        });

        if ($code) {
            $code = Str::upper($code);
            $transaction = Transaction::where('user_id', $user->id)
                ->where(function ($matchQuery) use ($code) {
                    $matchQuery->whereRaw('UPPER(order_id) = ?', [$code])
                        ->orWhereRaw('UPPER(reference) = ?', [$code]);
                })->first();

            if (!$transaction) {
                return 'I could not find a transaction with that ID on your linked Tellar account. Check the ID and try again, or visit tellar.ng/support.';
            }
        } else {
            $recent = $query->limit(3)->get();
            if ($recent->isEmpty()) {
                return 'I could not find any transactions on your linked Tellar account yet.';
            }

            return "Here are your latest Tellar transactions:\n" . $recent->map(fn ($item) => $this->format($item))->implode("\n\n");
        }

        return $this->format($transaction);
    }

    private function format(Transaction $transaction): string
    {
        $status = strtolower((string) $transaction->status);
        $nextStep = match ($status) {
            'processing', 'pending' => 'The provider is still processing it. Check again later if the service has not arrived.',
            'success', 'approved', 'completed' => 'The transaction is marked complete.',
            'refunded' => 'This transaction is marked as refunded to your Tellar wallet.',
            'failed', 'failure', 'cancelled', 'canceled' => 'This transaction is marked failed or cancelled. If your wallet balance is not correct, contact Tellar Support.',
            default => 'For help with this status, contact Tellar Support.',
        };

        return "ID: {$transaction->order_id}\nService: {$transaction->type}\nStatus: {$transaction->status}\nAmount: ₦" . number_format((float) $transaction->amount, 2) . "\nDate: " . ($transaction->created_at?->format('M d, Y h:i A') ?? 'Not available') . "\nNext step: {$nextStep}";
    }
}
