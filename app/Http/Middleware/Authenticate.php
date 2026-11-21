<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson() && $request->hasSession()) {
            $request->session()->flash(
                'message',
                'Your session has expired or you need to sign in. Log in to return to the page you were viewing.'
            );
        }

        return $request->expectsJson() ? null : route('signin');
    }
}
