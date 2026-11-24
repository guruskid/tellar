<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class TransactionPinService
{
    public const MAX_ATTEMPTS = 5;

    public const DECAY_SECONDS = 300;

    public function isSet(User $user): bool
    {
        return ! empty($user->transaction_pin_hash);
    }

    public function set(User $user, string $pin): void
    {
        $user->forceFill([
            'transaction_pin_hash' => Hash::make($pin),
            'transaction_pin_set_at' => now(),
        ])->save();

        $this->clearFailures($user);
    }

    /**
     * @return array{ok: bool, status: int, code: string|null, message: string}
     */
    public function verify(User $user, string $pin): array
    {
        if (! $this->isSet($user)) {
            return [
                'ok' => false,
                'status' => 428,
                'code' => 'transaction_pin_not_set',
                'message' => 'Create a transaction PIN to continue.',
            ];
        }

        if ($this->lockedOut($user)) {
            return [
                'ok' => false,
                'status' => 429,
                'code' => 'transaction_pin_locked',
                'message' => 'Too many incorrect attempts. Try again in a few minutes.',
            ];
        }

        if (! Hash::check($pin, $user->transaction_pin_hash)) {
            RateLimiter::hit($this->key($user), self::DECAY_SECONDS);

            return [
                'ok' => false,
                'status' => 403,
                'code' => 'invalid_transaction_pin',
                'message' => 'Incorrect transaction PIN.',
            ];
        }

        $this->clearFailures($user);

        return [
            'ok' => true,
            'status' => 200,
            'code' => null,
            'message' => 'Transaction PIN verified.',
        ];
    }

    public function lockedOut(User $user): bool
    {
        return RateLimiter::tooManyAttempts($this->key($user), self::MAX_ATTEMPTS);
    }

    public function clearFailures(User $user): void
    {
        RateLimiter::clear($this->key($user));
    }

    private function key(User $user): string
    {
        return 'transaction-pin:'.$user->id;
    }
}
