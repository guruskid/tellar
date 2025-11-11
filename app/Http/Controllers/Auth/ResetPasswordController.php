<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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

        $user = User::find(Crypt::decryptString($request->id));

        if ($user && Hash::check($request->input('password'), $user->password)) {
            return redirect()->back()->with('error', 'New password cannot be the same as old password');
        } else {
            $user->password = Hash::make($request->input('password'));
            $user->save();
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
            // Decrypt the token to get user id
            $userId = Crypt::decryptString($request->reset_token);
            $payload = json_decode($userId, true);

            if (!$payload || !isset($payload['id'])) {
                throw new \Exception('Invalid payload format');
            }

            $Id = Crypt::decryptString($payload['id']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token',
            ], 400);
        }

        $user = User::find($Id);


        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        // Check if new password is same as old password
        if (Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password cannot be the same as old password',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->password)], ['updated_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully',
        ], 200);
    }
}
