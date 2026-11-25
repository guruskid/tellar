<?php

namespace App\Http\Controllers;

use App\Models\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use InvalidArgumentException;

class WebhookController extends Controller
{
    public function index()
    {
        return redirect()->to(route('account.profile') . '#webhooks');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
            'events' => ['nullable', 'array'],
            'events.*' => ['string', 'max:80'],
        ]);

        try {
            app(\App\Services\WebhookUrlGuard::class)->resolvePublicDestination($data['url']);
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['url' => $exception->getMessage()])->withInput();
        }

        Webhook::create([
            'user_id' => Auth::id(),
            'url' => $data['url'],
            'secret' => Str::random(40),
            'events' => $data['events'] ?? ['transaction.status_changed'],
            'active' => true,
        ]);

        return redirect()->to(route('account.profile') . '#webhooks')->with('status', 'Webhook created.');
    }

    public function destroy($id)
    {
        Webhook::where('user_id', Auth::id())->findOrFail($id)->delete();
        return redirect()->to(route('account.profile') . '#webhooks')->with('status', 'Webhook removed.');
    }
}
