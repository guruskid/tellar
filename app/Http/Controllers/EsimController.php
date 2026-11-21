<?php

namespace App\Http\Controllers;

use App\Models\Esim;
use App\Models\EsimPlan;
use App\Models\Transaction;
use App\Services\EsimService;
use App\Services\OperationalEventRecorder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EsimController extends Controller
{
    public function catalog()
    {
        $plans = EsimPlan::where('active', true)->orderBy('country')->orderBy('price')->get();

        return view('esim', compact('plans'));
    }

    public function show(EsimPlan $plan)
    {
        abort_unless($plan->active, 404);

        return view('esim-plan', compact('plan'));
    }

    public function purchase(Request $request, EsimPlan $plan)
    {
        abort_unless(Auth::check(), 401);
        abort_unless($plan->active, 404);

        $user = Auth::user();

        try {
            $esim = app(EsimService::class)->purchase($user, $plan);
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['esim' => $exception->getMessage()]);
        }

        app(OperationalEventRecorder::class)->record(
            'esim.issued',
            'An eSIM was issued to a user.',
            ['esim_id' => $esim->id, 'plan_id' => $plan->id, 'user_id' => $user->id],
            'info',
            $user->id
        );

        return redirect()->route('account.esims.show', $esim->id)
            ->with('status', 'Your eSIM has been issued successfully.');
    }

    public function myEsims()
    {
        abort_unless(Auth::check(), 401);

        $esims = Esim::with('plan')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('account.esims', compact('esims'));
    }

    public function showMyEsim(Esim $esim)
    {
        abort_unless(Auth::check() && (int) $esim->user_id === (int) Auth::id(), 403);

        $esim->load('plan');

        return view('account.esim-show', compact('esim'));
    }

    public function suspend(Esim $esim)
    {
        abort_unless(Auth::check() && (int) $esim->user_id === (int) Auth::id(), 403);
        abort_unless($esim->status === 'active', 422);

        $esim->update(['status' => 'suspended']);

        return back()->with('status', 'eSIM suspended. You can resume it at any time.');
    }

    public function resume(Esim $esim)
    {
        abort_unless(Auth::check() && (int) $esim->user_id === (int) Auth::id(), 403);
        abort_unless($esim->status === 'suspended', 422);

        $esim->update(['status' => 'active']);

        return back()->with('status', 'eSIM resumed and ready to use.');
    }

    public function renew(Request $request, Esim $esim)
    {
        abort_unless(Auth::check() && (int) $esim->user_id === (int) Auth::id(), 403);

        $user = Auth::user();
        $plan = $esim->plan;
        abort_unless($plan, 404);

        $wallet = $user->wallet;
        if (! $wallet || (float) $wallet->current_balance < (float) $plan->price) {
            return back()->withErrors(['esim' => 'Insufficient wallet balance to renew this eSIM.']);
        }

        $wallet->decrement('current_balance', $plan->price);

        Transaction::create([
            'user_id' => $user->id,
            'order_id' => 'ESIMR-' . Str::upper(Str::random(8)),
            'email' => $user->email,
            'status' => 'success',
            'amount' => $plan->price,
            'channel' => 'wallet',
            'type' => 'eSIM renewal - ' . $plan->name,
            'customer' => $user->email,
            'paid_at' => now(),
        ]);

        $esim->update([
            'status' => 'active',
            'expires_at' => ($esim->expires_at && $esim->expires_at->isFuture() ? $esim->expires_at : now())->addDays($plan->validity_days),
        ]);

        return back()->with('status', 'eSIM renewed for another ' . $plan->validity_days . ' days.');
    }
}
