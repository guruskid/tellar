<?php

namespace App\Http\Controllers;

use App\Models\StockAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockAlertController extends Controller
{
    public function index()
    {
        $alerts = StockAlert::where('user_id', Auth::id())->latest()->get();
        $networks = \App\Models\Dataprice::distinct()->orderBy('network')->pluck('network');

        return view('account.stock-alerts', compact('alerts', 'networks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'network' => ['required', 'string', 'max:64'],
        ]);

        StockAlert::create([
            'user_id' => Auth::id(),
            'network' => $data['network'],
            'active' => true,
        ]);

        return back()->with('status', 'Back-in-stock alert created.');
    }

    public function destroy($id)
    {
        StockAlert::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('status', 'Alert removed.');
    }
}
