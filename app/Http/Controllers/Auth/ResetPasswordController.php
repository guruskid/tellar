<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
// use App\Providers\RouteServiceProvider;
// use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    // use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    // protected $redirectTo = RouteServiceProvider::HOME;

    public function showResetForm($id)
    {
        try {
            $userId = (int) Crypt::decryptString($id);
        } catch (\Throwable) {
            return redirect()->route('forget')->with('error', 'This reset request is invalid. Please request a new code.');
        }

        if ($userId !== (int) Session::get('password_reset_user_id')
            || ! Session::get('password_reset_expires_at')
            || now()->greaterThan(Session::get('password_reset_expires_at'))) {
            return redirect()->route('forget')->with('error', 'Your password reset verification has expired. Please request a new code.');
        }

        return view('auth.reset')->with('id', $id);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|same:passwordConfirm',
            'passwordConfirm' => 'required|string|min:6|same:password',
        ], [
            'password.required' => 'Password is required',
            'password.string' => 'Password must be a string',
            'password.min' => 'Password must be at least 6 characters',
            'password.same' => 'Password does not match',
            'passwordConfirm.required' => 'Confirm Password is required',
            'passwordConfirm.string' => 'Confirm Password must be a string',
            'passwordConfirm.min' => 'Confirm Password must be at least 6 characters',
            'passwordConfirm.same' => 'Confirm Password does not match',
        ]);

        try {
            $userId = (int) Crypt::decryptString((string) $request->input('id'));
        } catch (\Throwable) {
            return redirect()->route('forget')->with('error', 'This reset request is invalid. Please request a new code.');
        }

        if ($userId !== (int) Session::get('password_reset_user_id')
            || ! Session::get('password_reset_expires_at')
            || now()->greaterThan(Session::get('password_reset_expires_at'))) {
            return redirect()->route('forget')->with('error', 'Your password reset verification has expired. Please request a new code.');
        }

        $user = User::find($userId);

        if (! $user) {
            Session::forget(['password_reset_user_id', 'password_reset_expires_at']);

            return redirect()->route('forget')->with('error', 'This account is no longer available.');
        }

        if (Hash::check($request->input('password'), $user->password)) {
            return redirect()->back()->with('error', 'New password cannot be the same as old password');
        } else {
            $user->password = Hash::make($request->input('password'));
            $user->save();

            $user->tokens()->delete();
            Session::forget(['password_reset_user_id', 'password_reset_expires_at']);

            return redirect()->route('signin')->with('success', 'Password reset successfully');
        }
    }

    public function apiReset(Request $request)
    {
        $request->validate([
            'reset_token'      => 'required|string', // this is the encrypted user id from OTP verify
            'password'         => 'required|string|min:6|same:passwordConfirm',
            'passwordConfirm'  => 'required|string|min:6|same:password',
        ], [
            'password.required'        => 'Password is required',
            'password.string'          => 'Password must be a string',
            'password.min'             => 'Password must be at least 6 characters',
            'password.same'            => 'Password does not match',
            'passwordConfirm.required' => 'Confirm Password is required',
            'passwordConfirm.string'   => 'Confirm Password must be a string',
            'passwordConfirm.min'      => 'Confirm Password must be at least 6 characters',
            'passwordConfirm.same'     => 'Confirm Password does not match',
        ]);

        try {
            $payload = json_decode(Crypt::decryptString($request->reset_token), true);

            if (! is_array($payload)
                || ($payload['purpose'] ?? null) !== 'reset_password'
                || empty($payload['id'])
                || empty($payload['completion_id'])
                || empty($payload['expires_at'])
                || Carbon::parse($payload['expires_at'])->isPast()) {
                throw new \Exception('Invalid payload format');
            }

            $userId = Crypt::decryptString($payload['id']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token',
            ], 400);
        }

        $user = User::find($userId);


        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        $completion = Cache::get('otp_completion:'.$payload['completion_id']);
        if (! is_array($completion)
            || (int) ($completion['user_id'] ?? 0) !== (int) $user->id
            || ($completion['purpose'] ?? null) !== 'reset_password') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token',
            ], 400);
        }

        // Check if new password is same as old password
        if (Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password cannot be the same as old password',
            ], 422);
        }

        if (! Cache::add(
            'otp_completion_used:'.$payload['completion_id'],
            true,
            Carbon::parse($payload['expires_at'])
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token',
            ], 400);
        }

        $user->update(['password' => Hash::make($request->password)], ['updated_at' => now()]);
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully',
        ], 200);
    }
}
