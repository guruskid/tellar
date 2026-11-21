<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class ApiTokenController extends Controller
{
    public function index()
    {
        return redirect()->to(route('account.profile') . '#api-tokens');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'abilities' => 'nullable|string|max:500',
        ]);

        $abilities = collect(explode(',', (string) ($data['abilities'] ?? '*')))
            ->map(fn ($ability) => trim($ability))
            ->filter()
            ->values()
            ->all();

        $token = Auth::user()->createToken(
            $data['name'],
            $abilities ?: ['*']
        );

        return redirect()->to(route('account.profile') . '#api-tokens')
            ->with('plain_text_token', $token->plainTextToken)
            ->with('status', 'API token created. Copy it now; it will not be shown again.');
    }

    public function destroy($id)
    {
        $token = Auth::user()->tokens()->whereKey($id)->firstOrFail();
        $token->delete();

        return redirect()->to(route('account.profile') . '#api-tokens')->with('status', 'API token revoked.');
    }

    public function usage()
    {
        return redirect()->to(route('account.profile') . '#api-usage');
    }
}
