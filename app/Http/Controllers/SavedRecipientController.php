<?php

namespace App\Http\Controllers;

use App\Models\SavedRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedRecipientController extends Controller
{
    public function store(Request $request)
    {
        $service = $request->input('service');
        $recipientRule = $service === 'electricity' ? 'digits_between:8,20' : 'digits:11';

        $data = $request->validate([
            'label' => 'required|string|max:80',
            'service' => 'required|in:airtime,data,electricity',
            'recipient' => ['required', 'string', $recipientRule],
            'provider' => 'nullable|string|max:80',
        ]);

        $count = SavedRecipient::where('user_id', Auth::id())->count();
        if ($count >= 50) {
            return back()->withErrors(['recipient' => 'You can save up to 50 recipients.']);
        }

        SavedRecipient::create($data + ['user_id' => Auth::id()]);

        return redirect()->route('account.favorites')->with('status', 'Recipient saved.');
    }

    public function use($id)
    {
        $savedRecipient = SavedRecipient::where('user_id', Auth::id())->findOrFail($id);

        session(['saved_purchase' => $savedRecipient->only([
            'service',
            'recipient',
            'provider',
        ])]);

        return redirect()->route('home')->with('status', 'Review the saved recipient and purchase details before continuing.');
    }

    public function destroy($id)
    {
        SavedRecipient::where('user_id', Auth::id())->findOrFail($id)->delete();

        return redirect()->route('account.favorites')->with('status', 'Saved recipient deleted.');
    }
}
