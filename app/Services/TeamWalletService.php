<?php

namespace App\Services;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamWalletEntry;
use App\Models\TeamWalletRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TeamWalletService
{
    public const STATUS_OK = 'ok';
    public const STATUS_NO_TEAM = 'no_team';
    public const STATUS_DISABLED = 'disabled';
    public const STATUS_INSUFFICIENT = 'insufficient';
    public const STATUS_APPROVAL = 'approval_required';

    public function membership(User $user): ?TeamMember
    {
        $member = TeamMember::with('team')
            ->where('user_id', $user->id)
            ->whereHas('team', fn ($query) => $query->where('shared_wallet_enabled', true))
            ->first();

        return $member && $member->team ? $member : null;
    }

    /**
     * @return array{status: string, team: Team|null, member: TeamMember|null, request: TeamWalletRequest|null, message: string|null}
     */
    public function evaluate(User $user, float $amount, string $service): array
    {
        $member = $this->membership($user);

        if (! $member) {
            return $this->result(self::STATUS_NO_TEAM, null, null, null, 'You are not a member of a team with a shared wallet.');
        }

        $team = $member->team;

        if (! $member->can_spend || ! $member->use_shared_wallet) {
            return $this->result(self::STATUS_DISABLED, $team, $member, null, 'Your team wallet access has been disabled by the team owner.');
        }

        if ((float) $team->wallet_balance < $amount) {
            return $this->result(self::STATUS_INSUFFICIENT, $team, $member, null, 'The team wallet does not have enough balance for this purchase.');
        }

        $approved = $this->approvedRequest($user, $team, $service, $amount);

        if ($approved) {
            return $this->result(self::STATUS_OK, $team, $member, $approved, null);
        }

        $limitExceeded = $member->spend_limit !== null && $amount > (float) $member->spend_limit;
        $needsApproval = $team->require_approval
            && ($team->approval_threshold === null || $amount > (float) $team->approval_threshold);

        if ($limitExceeded || $needsApproval) {
            $message = $limitExceeded
                ? 'This purchase is above your NGN ' . number_format((float) $member->spend_limit, 2) . ' team spend limit.'
                : 'This purchase needs approval from the team owner.';

            return $this->result(self::STATUS_APPROVAL, $team, $member, null, $message);
        }

        return $this->result(self::STATUS_OK, $team, $member, null, null);
    }

    public function createApprovalRequest(User $user, Team $team, string $service, float $amount, ?string $note = null): TeamWalletRequest
    {
        return TeamWalletRequest::firstOrCreate(
            [
                'team_id' => $team->id,
                'user_id' => $user->id,
                'service' => $service,
                'amount' => $amount,
                'status' => 'pending',
            ],
            ['note' => $note]
        );
    }

    public function approve(TeamWalletRequest $request, User $approver): TeamWalletRequest
    {
        $minutes = max(1, (int) config('tellar.team_wallet.approval_minutes', 30));

        $request->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'expires_at' => now()->addMinutes($minutes),
        ]);

        app(OperationalEventRecorder::class)->record(
            'team.wallet_request_approved',
            'A team wallet spend request was approved.',
            [
                'request_id' => $request->id,
                'team_id' => $request->team_id,
                'member_id' => $request->user_id,
                'amount' => (float) $request->amount,
                'service' => $request->service,
                'approved_by' => $approver->id,
            ],
            'info',
            $approver->id
        );

        return $request->fresh(['team', 'user']);
    }

    public function reject(TeamWalletRequest $request, User $approver, ?string $note = null): TeamWalletRequest
    {
        $request->update([
            'status' => 'rejected',
            'approved_by' => $approver->id,
            'note' => $note ?: $request->note,
        ]);

        app(OperationalEventRecorder::class)->record(
            'team.wallet_request_rejected',
            'A team wallet spend request was rejected.',
            [
                'request_id' => $request->id,
                'team_id' => $request->team_id,
                'member_id' => $request->user_id,
                'amount' => (float) $request->amount,
                'rejected_by' => $approver->id,
            ],
            'info',
            $approver->id
        );

        return $request->fresh(['team', 'user']);
    }

    public function fund(Team $team, User $user, float $amount): TeamWalletEntry
    {
        if (! $team->isOwnedBy($user)) {
            throw new RuntimeException('Only the team owner can fund the team wallet.');
        }

        return DB::transaction(function () use ($team, $user, $amount) {
            $lockedTeam = Team::whereKey($team->id)->lockForUpdate()->firstOrFail();
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

            if (! $wallet) {
                throw new RuntimeException('Your personal wallet could not be found.');
            }

            if ((float) $wallet->current_balance < $amount) {
                throw new RuntimeException('Your personal wallet does not have enough balance for this transfer.');
            }

            $wallet->decrement('current_balance', $amount);
            $lockedTeam->increment('wallet_balance', $amount);

            $entry = $this->recordEntry($lockedTeam->fresh(), $user, 'credit', $amount, 'Transfer from personal wallet');

            Transaction::create([
                'user_id' => $user->id,
                'team_id' => $lockedTeam->id,
                'order_id' => 'TEAMF-' . Str::upper(Str::random(8)),
                'email' => $user->email,
                'status' => 'success',
                'amount' => $amount,
                'channel' => 'wallet',
                'type' => 'Team wallet funding',
                'reference' => $entry->reference,
                'customer' => $team->name,
                'paid_at' => now(),
            ]);

            return $entry;
        });
    }

    public function withdraw(Team $team, User $user, float $amount): TeamWalletEntry
    {
        if (! $team->isOwnedBy($user)) {
            throw new RuntimeException('Only the team owner can withdraw from the team wallet.');
        }

        return DB::transaction(function () use ($team, $user, $amount) {
            $lockedTeam = Team::whereKey($team->id)->lockForUpdate()->firstOrFail();

            if ((float) $lockedTeam->wallet_balance < $amount) {
                throw new RuntimeException('The team wallet does not have enough balance for this withdrawal.');
            }

            $wallet = Wallet::firstOrCreate(['user_id' => $user->id], [
                'current_balance' => 0,
                'previous_balance' => 0,
                'first_deposit' => 0,
                'last_deposit' => 0,
                'last_withdrawal' => 0,
                'total_deposits' => 0,
                'total_withdrawals' => 0,
                'total_earnings' => 0,
                'total_balance' => 0,
            ]);

            $lockedTeam->decrement('wallet_balance', $amount);
            $wallet->increment('current_balance', $amount);

            $entry = $this->recordEntry($lockedTeam->fresh(), $user, 'debit', $amount, 'Transfer to personal wallet');

            Transaction::create([
                'user_id' => $user->id,
                'team_id' => $lockedTeam->id,
                'order_id' => 'TEAMW-' . Str::upper(Str::random(8)),
                'email' => $user->email,
                'status' => 'success',
                'amount' => $amount,
                'channel' => 'team',
                'type' => 'Team wallet withdrawal',
                'reference' => $entry->reference,
                'customer' => $team->name,
                'paid_at' => now(),
            ]);

            return $entry;
        });
    }

    public function debit(Team $team, User $user, float $amount, string $description, ?string $reference = null, array $metadata = []): TeamWalletEntry
    {
        return DB::transaction(function () use ($team, $user, $amount, $description, $reference, $metadata) {
            $lockedTeam = Team::whereKey($team->id)->lockForUpdate()->firstOrFail();

            if ((float) $lockedTeam->wallet_balance < $amount) {
                throw new RuntimeException('The team wallet balance changed before this purchase could be completed.');
            }

            $lockedTeam->decrement('wallet_balance', $amount);

            $entry = $this->recordEntry(
                $lockedTeam->fresh(),
                $user,
                'debit',
                $amount,
                $description,
                $reference,
                $metadata
            );

            $request = $this->approvedRequest($user, $lockedTeam, $metadata['service'] ?? 'all', $amount);
            if ($request) {
                $request->update(['status' => 'used', 'consumed_at' => now()]);
            }

            return $entry;
        });
    }

    public function approvedRequest(User $user, Team $team, string $service, float $amount): ?TeamWalletRequest
    {
        return TeamWalletRequest::query()
            ->where('team_id', $team->id)
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereNull('consumed_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($query) use ($service) {
                $query->where('service', 'all')->orWhere('service', $service);
            })
            ->where('amount', '>=', $amount)
            ->latest()
            ->first();
    }

    public function hasApprovedRequest(User $user, Team $team, string $service, float $amount): bool
    {
        return $this->approvedRequest($user, $team, $service, $amount) !== null;
    }

    private function recordEntry(
        Team $team,
        ?User $user,
        string $direction,
        float $amount,
        string $description,
        ?string $reference = null,
        array $metadata = []
    ): TeamWalletEntry {
        return TeamWalletEntry::create([
            'team_id' => $team->id,
            'user_id' => $user?->id,
            'direction' => $direction,
            'amount' => $amount,
            'balance_after' => (float) $team->wallet_balance,
            'description' => $description,
            'reference' => $reference ?: 'TW-' . Str::upper(Str::random(10)),
            'metadata' => $metadata ?: null,
        ]);
    }

    private function result(string $status, ?Team $team, ?TeamMember $member, ?TeamWalletRequest $request, ?string $message): array
    {
        return compact('status', 'team', 'member', 'request', 'message');
    }
}
