<?php

namespace App\Http\Controllers;

use App\Models\ScheduledPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduledPurchaseController extends Controller
{
    public function index()
    {
        $schedules = ScheduledPurchase::where('user_id', Auth::id())->latest()->get();
        return view('account.scheduled-purchases', compact('schedules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:airtime,data,electricity'],
            'frequency' => ['required', 'in:once,weekly,monthly'],
            'next_run_at' => ['required', 'date', 'after:now'],
            'payload' => ['required', 'array'],
        ]);

        ScheduledPurchase::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'payload' => $data['payload'],
            'frequency' => $data['frequency'],
            'next_run_at' => $data['next_run_at'],
            'status' => 'active',
        ]);

        return back()->with('status', 'Scheduled purchase created.');
    }

    public function destroy($id)
    {
        ScheduledPurchase::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('status', 'Scheduled purchase removed.');
    }
}
