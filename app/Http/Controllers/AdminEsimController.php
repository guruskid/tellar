<?php

namespace App\Http\Controllers;

use App\Models\Esim;
use App\Models\EsimPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminEsimController extends Controller
{
    public function esims(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $query = Esim::with(['user', 'plan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';
            $query->where(function ($query) use ($search) {
                $query->where('msisdn', 'like', $search)
                    ->orWhere('iccid', 'like', $search)
                    ->orWhereHas('user', fn ($q) => $q->where('email', 'like', $search));
            });
        }

        $esims = $query->paginate(30)->withQueryString();

        return view('account.admin-esims', compact('esims'));
    }

    public function updateStatus(Request $request, Esim $esim)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate(['status' => 'required|in:active,suspended,expired,cancelled']);

        $esim->update(['status' => $data['status']]);

        return back()->with('status', 'eSIM status updated to ' . $data['status'] . '.');
    }

    public function plans()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $plans = EsimPlan::latest()->paginate(30);

        return view('account.admin-esim-plans', compact('plans'));
    }

    public function storePlan(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'code' => 'required|string|max:60|unique:esim_plans,code',
            'name' => 'required|string|max:120',
            'country' => 'required|string|max:80',
            'region' => 'nullable|string|max:80',
            'data_mb' => 'required|integer|min:0',
            'voice_minutes' => 'required|integer|min:0',
            'sms_count' => 'required|integer|min:0',
            'validity_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0.01',
            'provider' => 'nullable|string|max:40',
        ]);

        EsimPlan::create($data + ['active' => true]);

        return back()->with('status', 'eSIM plan created.');
    }

    public function togglePlan(EsimPlan $plan)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $plan->update(['active' => ! $plan->active]);

        return back()->with('status', 'eSIM plan ' . ($plan->active ? 'activated' : 'deactivated') . '.');
    }
}
