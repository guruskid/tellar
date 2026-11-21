<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\Mailer;

class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        $challenge = (string) $request->query('challenge');
        abort_if($challenge === '' || ! Cache::has('two_factor:' . $challenge), 404);

        return view('auth.two-factor', compact('challenge'));
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'challenge' => 'required|string',
            'code' => 'required|digits:6',
        ]);

        $payload = Cache::get('two_factor:' . $data['challenge']);
        if (! is_array($payload) || now()->greaterThan($payload['expires_at'])) {
            Cache::forget('two_factor:' . $data['challenge']);
            return redirect()->route('signin')->withErrors(['code' => 'Your login code has expired. Please sign in again.']);
        }

        if (! hash_equals($payload['code_hash'], hash('sha256', $data['code']))) {
            return back()->withErrors(['code' => 'The code you entered is incorrect.'])->withInput();
        }

        $user = User::findOrFail($payload['user_id']);
        Auth::login($user, (bool) ($payload['remember'] ?? false));
        Cache::forget('two_factor:' . $data['challenge']);

        return redirect()->intended(route('account'))->with('status', 'Two-factor verification successful.');
    }
}
