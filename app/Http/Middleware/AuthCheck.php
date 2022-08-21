<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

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
        if (!session()->has('LogUser') && $request->path() != 'login' && $request->path() != 'signup') {
            return redirect('login')->with('message', 'Please login first');
        }

        if (session()->has('LogUser') && $request->path() == 'login' || $request->path() == 'signup') {
            // return redirect('');
            return back();
        }
        return $next($request)->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0', 'Pragma', 'no-cache', 'Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
    }
}
