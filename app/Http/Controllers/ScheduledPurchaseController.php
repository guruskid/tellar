<?php

namespace App\Http\Controllers;

use App\Models\ScheduledPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        ]);

        $rawPayload = $request->input('payload');
        $payload = $rawPayload;
        if (is_string($rawPayload)) {
            try {
                $payload = json_decode($rawPayload, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                $payload = null;
            }
        }

        if (! is_array($payload)) {
            return back()->withErrors(['payload' => 'Enter purchase details as a valid JSON object.'])->withInput();
        }

        $payloadRules = [
            'amount' => ['required', 'numeric', 'min:50'],
        ];

        if ($data['type'] === 'data') {
            $payloadRules += [
                'number' => ['required', 'digits:11'],
                'service_id' => ['required', 'string', 'max:64'],
                'product_code' => ['required', 'string', 'max:64'],
            ];
        } elseif ($data['type'] === 'electricity') {
            $payloadRules += [
                'meternumber' => ['required', 'string', 'max:64'],
                'service_id' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'digits:11'],
            ];
        } else {
            $payloadRules += [
                'number' => ['required', 'digits:11'],
                'service_id' => ['required', 'string', 'max:64'],
                'service_type' => ['nullable', 'string', 'max:32'],
            ];
        }

        $payloadValidator = Validator::make($payload, $payloadRules);
        if ($payloadValidator->fails()) {
            return back()->withErrors($payloadValidator)->withInput(['payload' => is_string($rawPayload) ? $rawPayload : json_encode($rawPayload)]);
        }

        if (ScheduledPurchase::where('user_id', Auth::id())->where('status', 'active')->count() >= 30) {
            return back()->withErrors(['frequency' => 'You can have up to 30 active scheduled purchases.'])->withInput();
        }

        ScheduledPurchase::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'payload' => $payload,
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
