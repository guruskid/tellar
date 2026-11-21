<?php

namespace App\Http\Controllers;

use App\Models\PriceAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PriceAlertController extends Controller
{
    public function index()
    {
        $alerts = PriceAlert::where('user_id', Auth::id())->latest()->get();
        $networks = \App\Models\Dataprice::distinct()->orderBy('network')->pluck('network');

        return view('account.price-alerts', compact('alerts', 'networks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'network' => ['required', 'string', 'max:64'],
            'threshold_price' => ['required', 'numeric', 'min:1'],
        ]);

        PriceAlert::create([
            'user_id' => Auth::id(),
            'network' => $data['network'],
            'threshold_price' => $data['threshold_price'],
            'active' => true,
        ]);

        return back()->with('status', 'Price alert created.');
    }

    public function destroy($id)
    {
        PriceAlert::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('status', 'Price alert removed.');
    }
}
