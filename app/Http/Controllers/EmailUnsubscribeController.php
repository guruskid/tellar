<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EmailUnsubscribeController extends Controller
{
    public function show(Request $request, $id)
    {
        abort_unless($request->hasValidSignature(), 403);
        $user = User::findOrFail($id);

        return view('email.unsubscribe', compact('user'));
    }

    public function unsubscribe(Request $request, $id)
    {
        abort_unless($request->hasValidSignature(), 403);
        User::findOrFail($id)->update(['marketing_unsubscribed_at' => now()]);

        return view('email.unsubscribed');
    }
}
