<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamWalletRequest;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\TeamWalletService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $teams = Team::where('owner_id', $user->id)
            ->orWhereHas('members', fn ($query) => $query->where('user_id', $user->id))
            ->with([
                'owner',
                'members.user',
                'walletRequests' => fn ($query) => $query->latest()->limit(25),
            ])
            ->latest()
            ->get()
            ->map(fn (Team $team) => $this->teamPayload($team, $user))
            ->values();

        return ApiResponse::success($teams, 'Teams retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $user = $request->user();

        $team = DB::transaction(function () use ($data, $user) {
            $team = Team::create([
                'name' => $data['name'],
                'owner_id' => $user->id,
                'shared_wallet_enabled' => true,
            ]);

            TeamMember::create([
                'team_id' => $team->id,
                'user_id' => $user->id,
                'role' => 'owner',
                'can_spend' => true,
                'use_shared_wallet' => true,
            ]);

            $user->forceFill(['team_id' => $team->id])->save();

            return $team;
        });

        return ApiResponse::created(
            $this->teamPayload($team->load(['owner', 'members.user']), $user),
            'Team created successfully'
        );
    }

    public function invite(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $data = $request->validate(['email' => ['required', 'email', 'max:254']]);
        $member = User::where('email', $data['email'])->first();

        if (! $member) {
            return ApiResponse::error('No Tellar account found for that email.', 422, [], 'member_not_found');
        }

        TeamMember::firstOrCreate(
            ['team_id' => $team->id, 'user_id' => $member->id],
            [
                'role' => 'member',
                'can_spend' => true,
                'use_shared_wallet' => true,
            ]
        );

        if (! $member->team_id) {
            $member->forceFill(['team_id' => $team->id])->save();
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Team member added successfully'
        );
    }

    public function fund(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1']]);

        try {
            app(TeamWalletService::class)->fund($team, $user, (float) $data['amount']);
        } catch (\RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422, [], 'team_funding_failed');
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Team wallet funded successfully'
        );
    }

    public function withdraw(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1']]);

        try {
            app(TeamWalletService::class)->withdraw($team, $user, (float) $data['amount']);
        } catch (\RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422, [], 'team_withdrawal_failed');
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Funds moved to your personal wallet'
        );
    }

    public function updateSettings(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $data = $request->validate([
            'shared_wallet_enabled' => ['nullable', 'boolean'],
            'require_approval' => ['nullable', 'boolean'],
            'approval_threshold' => ['nullable', 'numeric', 'min:0'],
        ]);

        $team->update([
            'shared_wallet_enabled' => $request->boolean('shared_wallet_enabled'),
            'require_approval' => $request->boolean('require_approval'),
            'approval_threshold' => $request->filled('approval_threshold')
                ? $data['approval_threshold']
                : null,
        ]);

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Team settings updated successfully'
        );
    }

    public function updateMember(Request $request, int $id, int $memberId): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $member = TeamMember::where('team_id', $team->id)->whereKey($memberId)->first();

        if (! $member) {
            return ApiResponse::error('Team member not found.', 404, [], 'member_not_found');
        }

        $data = $request->validate([
            'can_spend' => ['nullable', 'boolean'],
            'use_shared_wallet' => ['nullable', 'boolean'],
            'spend_limit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $member->update([
            'can_spend' => $request->boolean('can_spend'),
            'use_shared_wallet' => $request->boolean('use_shared_wallet'),
            'spend_limit' => $request->filled('spend_limit') ? $data['spend_limit'] : null,
        ]);

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Team member permissions updated successfully'
        );
    }

    public function removeMember(Request $request, int $id, int $memberId): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $member = TeamMember::where('team_id', $team->id)->whereKey($memberId)->first();

        if (! $member) {
            return ApiResponse::error('Team member not found.', 404, [], 'member_not_found');
        }

        if ((int) $member->user_id === (int) $team->owner_id) {
            return ApiResponse::error('The team owner cannot be removed.', 422, [], 'owner_remove_denied');
        }

        $memberUser = $member->user;
        $member->delete();

        if ($memberUser && (int) $memberUser->team_id === (int) $team->id) {
            $memberUser->forceFill(['team_id' => null])->save();
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Team member removed successfully'
        );
    }

    public function approveRequest(Request $request, int $id, int $requestId): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $walletRequest = TeamWalletRequest::where('team_id', $team->id)
            ->whereKey($requestId)
            ->first();

        if (! $walletRequest) {
            return ApiResponse::error('Spend request not found.', 404, [], 'request_not_found');
        }

        if ($walletRequest->status !== 'pending') {
            return ApiResponse::error('This request has already been handled.', 422, [], 'request_handled');
        }

        app(TeamWalletService::class)->approve($walletRequest, $user);

        if ($walletRequest->user) {
            app(NotificationService::class)->send(
                $walletRequest->user,
                'team',
                'Team spend request approved',
                'Your '.$walletRequest->service.' spend request for NGN '.number_format((float) $walletRequest->amount, 2).' was approved. Retry the purchase within the approval window.',
                url('/account/teams')
            );
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Spend request approved'
        );
    }

    public function rejectRequest(Request $request, int $id, int $requestId): JsonResponse
    {
        $user = $request->user();
        $team = Team::where('id', $id)->where('owner_id', $user->id)->first();

        if (! $team) {
            return ApiResponse::error('Team not found.', 404, [], 'team_not_found');
        }

        $walletRequest = TeamWalletRequest::where('team_id', $team->id)
            ->whereKey($requestId)
            ->first();

        if (! $walletRequest) {
            return ApiResponse::error('Spend request not found.', 404, [], 'request_not_found');
        }

        if ($walletRequest->status !== 'pending') {
            return ApiResponse::error('This request has already been handled.', 422, [], 'request_handled');
        }

        app(TeamWalletService::class)->reject($walletRequest, $user, $request->input('note'));

        if ($walletRequest->user) {
            app(NotificationService::class)->send(
                $walletRequest->user,
                'team',
                'Team spend request declined',
                'Your '.$walletRequest->service.' spend request for NGN '.number_format((float) $walletRequest->amount, 2).' was declined.',
                url('/account/teams')
            );
        }

        return ApiResponse::success(
            $this->teamPayload($team->fresh(['owner', 'members.user', 'walletRequests']), $user),
            'Spend request rejected'
        );
    }

    private function canPayFromTeam(Team $team, User $currentUser): bool
    {
        if (! $team->shared_wallet_enabled) {
            return false;
        }

        $member = $team->members->firstWhere('user_id', $currentUser->id);

        return $member
            && (bool) $member->can_spend
            && (bool) $member->use_shared_wallet;
    }

    private function teamPayload(Team $team, User $currentUser): array
    {
        return [
            'id' => $team->id,
            'name' => $team->name,
            'owner_id' => $team->owner_id,
            'owner_name' => $team->owner
                ? trim(($team->owner->fName ?? '').' '.($team->owner->lName ?? ''))
                : null,
            'is_owner' => (int) $team->owner_id === (int) $currentUser->id,
            'shared_wallet_enabled' => (bool) $team->shared_wallet_enabled,
            'wallet_balance' => (float) $team->wallet_balance,
            'require_approval' => (bool) $team->require_approval,
            'approval_threshold' => (float) ($team->approval_threshold ?? 0),
            'can_pay_from_team' => $this->canPayFromTeam($team, $currentUser),
            'my_requests' => $team->relationLoaded('walletRequests')
                ? $team->walletRequests
                    ->where('user_id', $currentUser->id)
                    ->take(5)
                    ->map(fn ($request) => [
                        'id' => $request->id,
                        'service' => $request->service,
                        'amount' => (float) $request->amount,
                        'status' => $request->status,
                        'note' => $request->note,
                        'created_at' => $request->created_at?->toIso8601String(),
                        'approved_at' => $request->approved_at?->toIso8601String(),
                        'expires_at' => $request->expires_at?->toIso8601String(),
                    ])->values()
                : [],
            'pending_requests' => $team->relationLoaded('walletRequests')
                ? $team->walletRequests->where('status', 'pending')->count()
                : $team->walletRequests()->where('status', 'pending')->count(),
            'requests' => $team->relationLoaded('walletRequests')
                ? $team->walletRequests->take(10)->map(fn ($request) => [
                    'id' => $request->id,
                    'user_id' => $request->user_id,
                    'member_name' => $request->user
                        ? trim(($request->user->fName ?? '').' '.($request->user->lName ?? ''))
                        : 'Member',
                    'service' => $request->service,
                    'amount' => (float) $request->amount,
                    'status' => $request->status,
                    'note' => $request->note,
                    'created_at' => $request->created_at?->toIso8601String(),
                    'approved_at' => $request->approved_at?->toIso8601String(),
                    'expires_at' => $request->expires_at?->toIso8601String(),
                ])->values()
                : [],
            'members' => $team->members->map(fn (TeamMember $member) => [
                'id' => $member->id,
                'user_id' => $member->user_id,
                'name' => $member->user
                    ? trim(($member->user->fName ?? '').' '.($member->user->lName ?? ''))
                    : 'Member',
                'email' => $member->user?->email,
                'role' => $member->role,
                'can_spend' => (bool) $member->can_spend,
                'use_shared_wallet' => (bool) $member->use_shared_wallet,
                'spend_limit' => (float) ($member->spend_limit ?? 0),
            ])->values(),
        ];
    }
}
