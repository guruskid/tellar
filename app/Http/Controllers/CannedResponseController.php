<?php

namespace App\Http\Controllers;

use App\Models\CannedResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CannedResponseController extends Controller
{
    public function index()
    {
        $responses = CannedResponse::where('user_id', Auth::id())->latest()->get();
        return view('account.canned-responses', compact('responses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shortcut' => ['required', 'string', 'max:64'],
            'body' => ['required', 'string', 'max:4000'],
        ]);

        CannedResponse::updateOrCreate(
            ['user_id' => Auth::id(), 'shortcut' => $data['shortcut']],
            ['body' => $data['body']]
        );

        return back()->with('status', 'Canned response saved.');
    }

    public function destroy($id)
    {
        CannedResponse::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('status', 'Canned response removed.');
    }
}
