<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('LogUser') && $request->path() != 'login') {
            return redirect('login')->with('message', 'Please login first');
        }

        if (session()->has('LogUser') && $request->path() == 'login' || $request->path() == 'signup' || $request->path() == 'forget' || $request->path() == 'otp' || $request->path() == 'reset') {
            // return redirect('');
            return redirect('/');
        }
        return $next($request)->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0', 'Pragma', 'no-cache', 'Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
    }
}
