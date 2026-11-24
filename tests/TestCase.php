<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setTransactionPin(User $user, string $pin = '1234'): User
    {
        $user->forceFill([
            'transaction_pin_hash' => Hash::make($pin),
            'transaction_pin_set_at' => now(),
        ])->save();

        return $user;
    }

    protected function transactAs(
        User $user,
        string $token,
        string $pin = '1234'
    ): static {
        $this->setTransactionPin($user, $pin);
        $this->app['auth']->forgetGuards();

        return $this->withToken($token)->withHeader('X-Transaction-PIN', $pin);
    }
}
