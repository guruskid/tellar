<?php

namespace App\Http\Controllers;

use App\Models\BillReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillReminderController extends Controller
{
    public function index()
    {
        $reminders = BillReminder::where('user_id', Auth::id())->orderBy('remind_at')->paginate(20);
        return view('account.reminders', compact('reminders'));
    }

    public function purchase($id)
    {
        $reminder = BillReminder::where('user_id', Auth::id())->findOrFail($id);
        session(['saved_purchase' => [
            'service' => $reminder->service,
            'recipient' => $reminder->recipient,
            'provider' => $reminder->provider,
        ]]);

        return redirect()->route('home')->with('status', 'Review the recipient and choose the purchase details before paying.');
    }

    public function store(Request $request)
    {
        if (BillReminder::where('user_id', Auth::id())->where('active', true)->count() >= 50) {
            return back()->withErrors(['reminder' => 'You can have up to 50 active reminders. Delete an old reminder before adding another.']);
        }

        $rules = [
            'service' => 'required|in:airtime,data,electricity',
            'label' => 'required|string|max:80',
            'recipient' => 'required|string|max:20',
            'provider' => 'nullable|string|max:80',
            'frequency' => 'required|in:once,weekly,monthly',
            'delivery_channel' => 'required|in:email,whatsapp,both',
            'autopay_enabled' => 'nullable|boolean',
            'autopay_amount' => 'nullable|numeric|min:50',
            'remind_at' => 'required|date|after:now|before_or_equal:+1 year',
        ];
        $rules['recipient'] .= $request->input('service') === 'electricity' ? '|digits_between:8,20' : '|digits:11';
        $data = $request->validate($rules);

        $data['user_id'] = Auth::id();
        BillReminder::create($data);

        return redirect()->route('account.reminders')->with('status', 'Reminder saved. We will email you on the selected date.');
    }


    public function update(Request $request, $id)
    {
        $reminder = BillReminder::where('user_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'label' => 'required|string|max:80',
            'recipient' => 'required|string|max:20',
            'provider' => 'nullable|string|max:80',
            'frequency' => 'required|in:once,weekly,monthly',
            'delivery_channel' => 'required|in:email,whatsapp,both',
            'autopay_enabled' => 'nullable|boolean',
            'autopay_amount' => 'nullable|numeric|min:50',
            'remind_at' => 'required|date|after:now|before_or_equal:+1 year',
        ]);
        $data['recipient'] = trim($data['recipient']);
        $reminder->update($data + ['sent_at' => null, 'active' => true]);
        return redirect()->route('account.reminders')->with('status', 'Reminder updated.');
    }

    public function toggle($id)
    {
        $reminder = BillReminder::where('user_id', Auth::id())->findOrFail($id);
        $reminder->update(['active' => !$reminder->active, 'sent_at' => null]);
        return redirect()->route('account.reminders')->with('status', $reminder->active ? 'Reminder resumed.' : 'Reminder paused.');
    }

    public function destroy($id)
    {
        $reminder = BillReminder::where('user_id', Auth::id())->findOrFail($id);
        $reminder->delete();
        return redirect()->route('account.reminders')->with('status', 'Reminder deleted.');
    }
}
