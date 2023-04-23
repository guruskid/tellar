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
        // if (!session()->has('LogUser') && $request->path() != 'signin') {
        //     return redirect('signin')->with('message', 'Please signin first');
        // }
        if (!session()->has('LogUser') and !in_array($request->path(), ['signin', 'signup', 'forget', 'otp', 'reset'])) {
            return redirect('signin')->with('message', 'Please signin first');
        }

        // if (!session()->has('LoggedUser') && ($request->path() != 'auth/signin' && $request->path() != 'auth/register')) {
        //     return redirect('auth/signin')->with('fail', 'You must be logged in');
        // }
        if (session()->has('LogUser') and in_array($request->path(), ['signin', 'signup', 'forget', 'otp', 'reset'])) {
            // return redirect('');
            return redirect('/');
        }
        return $next($request)->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0', 'Pragma', 'no-cache', 'Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
    }
}
