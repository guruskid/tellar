<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Teams - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .teams-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .teams-hero h1 { color: #fff !important; }
        .teams-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .teams-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .teams-panel, .team-card { border: 1px solid #e6ebf2; }
        .team-balance { background: #f3f7fd; border: 1px solid #e2ebf8; border-radius: .75rem; }
        .team-section { border-top: 1px solid #e9edf3; padding-top: 1.25rem; margin-top: 1.25rem; }
        .team-section-title { display: flex; align-items: center; gap: .55rem; margin-bottom: 1rem; }
        .team-section-title i { color: #2254a2; }
        .teams-table { min-width: 700px; }
        .teams-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        @media (max-width: 575.98px) { .team-balance { width: 100%; } }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'teams'])</aside>
            <section class="col-lg-9">
                <div class="teams-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="teams-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                            <div>
                                <h1 class="h2 mb-1">Teams &amp; shared wallets</h1>
                                <p class="text-muted mb-0">Manage members, control shared spending, and track wallet activity.</p>
                            </div>
                        </div>
                        <a href="#create-team" class="btn btn-light text-primary fw-semibold"><i class="fas fa-plus me-1" aria-hidden="true"></i>Create a team</a>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div id="create-team" class="teams-panel bg-white shadow-md rounded p-4 mb-4">
                    <div class="team-section-title">
                        <span class="teams-icon bg-light text-primary"><i class="fas fa-user-group" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Create a team</h2>
                            <p class="small text-muted mb-0">Start a shared workspace and invite your members.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('account.teams.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" for="team-name">Team name</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="team-name" name="name" required maxlength="120" value="{{ old('name') }}" placeholder="e.g. Operations team">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100" type="submit"><i class="fas fa-plus me-1" aria-hidden="true"></i>Create team</button>
                        </div>
                    </form>
                </div>

                @forelse ($teams as $team)
                    @php
                        $isOwner = (int) $team->owner_id === (int) Auth::id();
                        $pendingRequests = $team->walletRequests->where('status', 'pending');
                    @endphp
                    <article class="team-card bg-white shadow-md rounded p-4 mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="teams-icon bg-light text-primary"><i class="fas fa-users" aria-hidden="true"></i></span>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <h2 class="h5 mb-0">{{ $team->name }}</h2>
                                        <span class="badge {{ $isOwner ? 'bg-primary' : 'bg-secondary' }}">{{ $isOwner ? 'Owner' : 'Member' }}</span>
                                    </div>
                                    <p class="small text-muted mb-0">Owner: {{ $team->owner?->email ?: 'Unknown' }}</p>
                                </div>
                            </div>
                            <div class="team-balance px-3 py-2 text-sm-end">
                                @if ($team->shared_wallet_enabled)
                                    <span class="badge bg-success"><i class="fas fa-check me-1" aria-hidden="true"></i>Wallet enabled</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-lock me-1" aria-hidden="true"></i>Wallet disabled</span>
                                @endif
                                <div class="small text-muted mt-1">Available balance</div>
                                <strong class="fs-5">@currency($team->wallet_balance)</strong>
                            </div>
                        </div>

                        @if ($isOwner)
                            <div class="team-section">
                                <h3 class="team-section-title h6"><i class="fas fa-sliders" aria-hidden="true"></i>Wallet settings</h3>
                                <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="rounded border p-3 h-100">
                                    <form method="POST" action="{{ route('account.teams.settings', $team->id) }}">
                                        @csrf
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" role="switch" id="shared-wallet-{{ $team->id }}"
                                                name="shared_wallet_enabled" value="1" @checked($team->shared_wallet_enabled)>
                                            <label class="form-check-label" for="shared-wallet-{{ $team->id }}">Enable shared wallet</label>
                                        </div>
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" role="switch" id="approval-{{ $team->id }}"
                                                name="require_approval" value="1" @checked($team->require_approval)>
                                            <label class="form-check-label" for="approval-{{ $team->id }}">Owner approval above threshold</label>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="threshold-{{ $team->id }}">Approval threshold (NGN)</label>
                                            <input class="form-control" id="threshold-{{ $team->id }}" type="number" min="0" step="0.01"
                                                name="approval_threshold" value="{{ $team->approval_threshold }}">
                                            <div class="form-text">Leave blank to require approval for every team purchase.</div>
                                        </div>
                                        <button class="btn btn-outline-primary btn-sm" type="submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Save settings</button>
                                    </form>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="rounded border p-3 h-100">
                                    <h4 class="h6 mb-3">Move funds</h4>
                                    <form method="POST" action="{{ route('account.teams.wallet.fund', $team->id) }}" class="mb-2">
                                        @csrf
                                        <label class="form-label" for="fund-{{ $team->id }}">From your personal wallet</label>
                                        <div class="input-group">
                                            <input class="form-control" id="fund-{{ $team->id }}" type="number" min="1" step="0.01"
                                                name="amount" placeholder="Amount" required>
                                            <button class="btn btn-primary" type="submit"><i class="fas fa-arrow-down me-1" aria-hidden="true"></i>Fund</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('account.teams.wallet.withdraw', $team->id) }}">
                                        @csrf
                                        <label class="form-label" for="withdraw-{{ $team->id }}">Back to your personal wallet</label>
                                        <div class="input-group">
                                            <input class="form-control" id="withdraw-{{ $team->id }}" type="number" min="1" step="0.01"
                                                name="amount" placeholder="Amount" required>
                                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-arrow-up me-1" aria-hidden="true"></i>Withdraw</button>
                                        </div>
                                    </form>
                                    <div class="form-text mt-2">Personal wallet balance: <strong>@currency(Auth::user()->wallet->current_balance ?? 0)</strong></div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div class="team-section">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                    <div>
                                        <h3 class="h6 mb-1"><i class="fas fa-user-plus text-primary me-1" aria-hidden="true"></i>Invite a member</h3>
                                        <p class="small text-muted mb-0">Add an existing Tellar account by email.</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('account.teams.invite', $team->id) }}" class="row g-2">
                                    @csrf
                                    <div class="col-md-8">
                                        <label class="visually-hidden" for="invite-email-{{ $team->id }}">Member email address</label>
                                        <input class="form-control" id="invite-email-{{ $team->id }}" type="email" name="email" required maxlength="254" placeholder="member@example.com">
                                    </div>
                                    <div class="col-md-4">
                                        <button class="btn btn-outline-primary w-100" type="submit"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Add member</button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <div class="team-section">
                        <h3 class="team-section-title h6"><i class="fas fa-users" aria-hidden="true"></i>Members <span class="badge bg-light text-dark">{{ $team->members->count() }}</span></h3>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle teams-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Member</th>
                                        <th>Role</th>
                                        <th>Spend limit</th>
                                        <th>Wallet access</th>
                                        @if ($isOwner)<th class="text-end">Controls</th>@endif
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($team->members as $member)
                                    <tr>
                                        <td>
                                            {{ $member->user?->email ?: 'Unknown user' }}
                                            <div class="small text-muted">Joined {{ $member->created_at?->format('M d, Y') }}</div>
                                        </td>
                                        <td>{{ ucfirst($member->role) }}</td>
                                        <td>{{ $member->spend_limit !== null ? 'NGN ' . number_format((float) $member->spend_limit, 2) : 'No limit' }}</td>
                                        <td>
                                            @if ($member->use_shared_wallet && $member->can_spend)
                                                <span class="badge bg-success">Can spend</span>
                                            @else
                                                <span class="badge bg-secondary">Disabled</span>
                                            @endif
                                        </td>
                                        @if ($isOwner)
                                            <td class="text-end">
                                                <form method="POST" action="{{ route('account.teams.members.update', [$team->id, $member->id]) }}"
                                                    class="d-flex flex-wrap gap-2 justify-content-end align-items-center">
                                                    @csrf
                                                    <div class="form-check form-switch mb-0">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="member-spend-{{ $member->id }}" name="can_spend" value="1" @checked($member->can_spend)>
                                                        <label class="form-check-label small" for="member-spend-{{ $member->id }}">Spend</label>
                                                    </div>
                                                    <div class="form-check form-switch mb-0">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="member-wallet-{{ $member->id }}" name="use_shared_wallet" value="1" @checked($member->use_shared_wallet)>
                                                        <label class="form-check-label small" for="member-wallet-{{ $member->id }}">Wallet</label>
                                                    </div>
                                                    <input class="form-control form-control-sm" style="max-width: 100px" type="number" min="0" step="0.01"
                                                        name="spend_limit" value="{{ $member->spend_limit }}" placeholder="Limit" aria-label="Spend limit">
                                                    <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        </div>

                        @if ($isOwner)
                            <div class="team-section">
                            <h3 class="team-section-title h6"><i class="fas fa-hourglass-half" aria-hidden="true"></i>Pending spend requests <span class="badge bg-warning text-dark">{{ $pendingRequests->count() }}</span></h3>
                            @if ($pendingRequests->isEmpty())
                                <div class="rounded border bg-light p-3 small text-muted">There are no pending spend requests for this team.</div>
                            @else
                                <div class="table-responsive mb-4">
                                    <table class="table table-hover align-middle teams-table mb-0">
                                        <thead><tr><th>Member</th><th>Service</th><th>Amount</th><th>Requested</th><th class="text-end">Action</th></tr></thead>
                                        <tbody>
                                        @foreach ($pendingRequests as $request)
                                            <tr>
                                                <td>{{ $request->user?->email ?: 'Unknown user' }}</td>
                                                <td>{{ ucfirst($request->service) }}</td>
                                                <td>@currency($request->amount)</td>
                                                <td class="text-nowrap">{{ $request->created_at?->diffForHumans() }}</td>
                                                <td class="text-end">
                                                    <div class="d-flex gap-2 justify-content-end">
                                                        <form method="POST" action="{{ route('account.teams.requests.approve', [$team->id, $request->id]) }}">
                                                            @csrf
                                                            <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                                        </form>
                                                        <form method="POST" action="{{ route('account.teams.requests.reject', [$team->id, $request->id]) }}">
                                                            @csrf
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <div class="team-section">
                            <h3 class="team-section-title h6"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i>Recent wallet activity</h3>
                            @if ($team->walletEntries->isEmpty())
                                <div class="rounded border bg-light p-3 small text-muted">Wallet transactions will appear here when the team wallet is used.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle teams-table mb-0">
                                        <thead><tr><th>Date</th><th>Description</th><th>Direction</th><th class="text-end">Amount</th><th class="text-end">Balance</th></tr></thead>
                                        <tbody>
                                        @foreach ($team->walletEntries as $entry)
                                            <tr>
                                                <td class="text-nowrap">{{ $entry->created_at?->format('M d, H:i') }}</td>
                                                <td>
                                                    {{ $entry->description }}
                                                    @if ($entry->user)<div class="small text-muted">{{ $entry->user->email }}</div>@endif
                                                </td>
                                                <td>
                                                    <span class="badge {{ $entry->direction === 'credit' ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ ucfirst($entry->direction) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">@currency($entry->amount)</td>
                                                <td class="text-end">@currency($entry->balance_after)</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            </div>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="bg-white shadow-md rounded p-5 text-center">
                        <span class="teams-icon bg-light text-primary mb-3"><i class="fas fa-users fa-lg" aria-hidden="true"></i></span>
                        <h2 class="h5">No teams yet</h2>
                        <p class="text-muted mb-3">Create a team to organize shared spending and manage member access.</p>
                        <a href="#create-team" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>Create your first team</a>
                    </div>
                @endforelse
            </section>
        </div>
    </main>
    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
</body>
</html>
