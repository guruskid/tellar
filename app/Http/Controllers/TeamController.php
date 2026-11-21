<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamWalletRequest;
use App\Models\User;
use App\Services\OperationalEventRecorder;
use App\Services\TeamWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::where('owner_id', Auth::id())
            ->orWhereHas('members', fn ($query) => $query->where('user_id', Auth::id()))
            ->with([
                'owner',
                'members.user',
                'walletRequests' => fn ($query) => $query->latest()->limit(20),
                'walletEntries' => fn ($query) => $query->latest()->limit(10),
            ])
            ->latest()
            ->get();

        return view('account.teams', compact('teams'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120']);

        $team = DB::transaction(function () use ($data) {
            $team = Team::create([
                'name' => $data['name'],
                'owner_id' => Auth::id(),
                'shared_wallet_enabled' => true,
            ]);
            TeamMember::create([
                'team_id' => $team->id,
                'user_id' => Auth::id(),
                'role' => 'owner',
                'can_spend' => true,
                'use_shared_wallet' => true,
            ]);
            Auth::user()->update(['team_id' => $team->id]);
            Auth::user()->refresh();

            return $team;
        });

        app(OperationalEventRecorder::class)->record(
            'team.created',
            'A team was created.',
            ['team_id' => $team->id, 'owner_id' => Auth::id()],
            'info',
            Auth::id()
        );

        return back()->with('status', 'Team created.');
    }

    public function invite(Request $request, $id)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $data = $request->validate(['email' => 'required|email|max:254']);

        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'No Tellar account found for that email.']);
        }

        TeamMember::firstOrCreate([
            'team_id' => $team->id,
            'user_id' => $user->id,
        ], [
            'role' => 'member',
            'can_spend' => true,
            'use_shared_wallet' => true,
        ]);

        if (! $user->team_id) {
            $user->update(['team_id' => $team->id]);
        }

        return back()->with('status', 'Team member added.');
    }

    public function updateSettings(Request $request, $id)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'shared_wallet_enabled' => 'nullable|boolean',
            'require_approval' => 'nullable|boolean',
            'approval_threshold' => 'nullable|numeric|min:0',
        ]);

        $team->update([
            'shared_wallet_enabled' => $request->boolean('shared_wallet_enabled'),
            'require_approval' => $request->boolean('require_approval'),
            'approval_threshold' => $request->filled('approval_threshold') ? $data['approval_threshold'] : null,
        ]);

        return back()->with('status', 'Team wallet settings updated.');
    }

    public function updateMember(Request $request, $id, $memberId)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $member = TeamMember::where('team_id', $team->id)->whereKey($memberId)->firstOrFail();

        $data = $request->validate([
            'can_spend' => 'nullable|boolean',
            'use_shared_wallet' => 'nullable|boolean',
            'spend_limit' => 'nullable|numeric|min:0',
        ]);

        $member->update([
            'can_spend' => $request->boolean('can_spend'),
            'use_shared_wallet' => $request->boolean('use_shared_wallet'),
            'spend_limit' => $request->filled('spend_limit') ? $data['spend_limit'] : null,
        ]);

        return back()->with('status', 'Team member permissions updated.');
    }

    public function fundWallet(Request $request, $id)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $data = $request->validate(['amount' => 'required|numeric|min:1']);

        try {
            app(TeamWalletService::class)->fund($team, Auth::user(), (float) $data['amount']);
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()]);
        }

        return back()->with('status', 'Funds moved to the team wallet.');
    }

    public function withdrawWallet(Request $request, $id)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $data = $request->validate(['amount' => 'required|numeric|min:1']);

        try {
            app(TeamWalletService::class)->withdraw($team, Auth::user(), (float) $data['amount']);
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()]);
        }

        return back()->with('status', 'Funds moved back to your personal wallet.');
    }

    public function approveRequest($id, $requestId)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $walletRequest = TeamWalletRequest::where('team_id', $team->id)->whereKey($requestId)->firstOrFail();

        abort_unless($walletRequest->status === 'pending', 422);

        app(TeamWalletService::class)->approve($walletRequest, Auth::user());

        return back()->with('status', 'Spend request approved for ' . config('tellar.team_wallet.approval_minutes', 30) . ' minutes.');
    }

    public function rejectRequest(Request $request, $id, $requestId)
    {
        $team = Team::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $walletRequest = TeamWalletRequest::where('team_id', $team->id)->whereKey($requestId)->firstOrFail();

        abort_unless($walletRequest->status === 'pending', 422);

        app(TeamWalletService::class)->reject($walletRequest, Auth::user(), $request->input('note'));

        return back()->with('status', 'Spend request rejected.');
    }
}
