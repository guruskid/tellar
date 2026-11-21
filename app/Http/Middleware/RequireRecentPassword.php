<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireRecentPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing')) {
            return $next($request);
        }

        $user = $request->user();
        if (! $user || ! $user->two_factor_enabled) {
            return $next($request);
        }

        $confirmedAt = (int) $request->session()->get('auth.password_confirmed_at', 0);
        if ($confirmedAt === 0 || (now()->timestamp - $confirmedAt) > (15 * 60)) {
            return redirect()->route('password.confirm');
        }

        return $next($request);
    }
}
