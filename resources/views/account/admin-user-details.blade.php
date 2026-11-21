<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>{{ trim($user->fName . ' ' . $user->lName) }} · User details · Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .user-profile-avatar {
            display: grid;
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            place-items: center;
            border-radius: 50%;
            background: #e8f3fc;
            color: #0071cc;
            font-size: 1.5rem;
            font-weight: 600;
        }
        .user-detail-label { color: #6c757d; font-size: .82rem; margin-bottom: .3rem; }
        .user-detail-value { font-weight: 500; overflow-wrap: anywhere; }
        .user-stat-card { min-height: 112px; }
        .user-stat-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 12px;
            background: #e8f3fc;
            color: #0071cc;
        }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')

    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                @include('account.partials.admin-navigation', ['active' => 'users'])
            </aside>
            <section class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <a class="small text-decoration-none" href="{{ route('account.users') }}"><i class="fas fa-arrow-left me-1"></i>All users</a>
                        <h1 class="h3 mt-2 mb-1">User profile</h1>
                        <p class="text-muted mb-0">Account overview, activity and support history.</p>
                    </div>
                    <a class="btn btn-outline-primary" href="{{ route('account.users') }}">Back to user list</a>
                </div>

                <article class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="user-profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->fName ?: $user->email ?: 'U', 0, 1)) }}{{ strtoupper(substr($user->lName ?: '', 0, 1)) }}</div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h2 class="h4 mb-0">{{ trim($user->fName . ' ' . $user->lName) ?: 'Tellar user' }}</h2>
                                <span class="badge rounded-pill bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($user->status ?? 'unknown') }}</span>
                            </div>
                            <p class="text-muted mb-1">{{ $user->email ?: 'No email address' }}</p>
                            <span class="small text-muted">Customer ID #{{ $user->id }} <span class="mx-1">·</span> Joined {{ $user->created_at?->format('d M Y') ?: '—' }}</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($user->email)
                                <a class="btn btn-sm btn-outline-primary" href="mailto:{{ $user->email }}"><i class="fas fa-envelope me-1"></i>Email</a>
                            @endif
                            @if ($user->number)
                                <a class="btn btn-sm btn-outline-primary" href="tel:{{ $user->number }}"><i class="fas fa-phone me-1"></i>Call</a>
                            @endif
                        </div>
                    </div>
                </article>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-white shadow-sm rounded p-3 user-stat-card d-flex align-items-center gap-3">
                            <span class="user-stat-icon"><i class="fas fa-wallet" aria-hidden="true"></i></span>
                            <div><p class="user-detail-label mb-1">Wallet balance</p><p class="h5 mb-0">&#8358;{{ number_format((float) ($user->wallet?->current_balance ?? 0), 2) }}</p></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-white shadow-sm rounded p-3 user-stat-card d-flex align-items-center gap-3">
                            <span class="user-stat-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                            <div><p class="user-detail-label mb-1">Transactions</p><p class="h5 mb-0">{{ number_format($transactions->total()) }}</p></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-white shadow-sm rounded p-3 user-stat-card d-flex align-items-center gap-3">
                            <span class="user-stat-icon"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
                            <div><p class="user-detail-label mb-1">Support cases</p><p class="h5 mb-0">{{ number_format($supportCases->total()) }}</p></div>
                        </div>
                    </div>
                </div>

                <section class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="user-stat-icon"><i class="fas fa-address-card" aria-hidden="true"></i></span>
                        <div><h2 class="h5 mb-0">Account information</h2><p class="small text-muted mb-0">Contact details and linked services</p></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">Email address</p><div class="user-detail-value">{{ $user->email ?: 'Not provided' }}</div><span class="badge bg-{{ $user->email_verified_at ? 'success' : 'light text-dark' }} mt-2">{{ $user->email_verified_at ? 'Verified' : 'Not verified' }}</span></div>
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">Phone number</p><div class="user-detail-value">{{ $user->number ?: 'Not provided' }}</div></div>
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">WhatsApp</p><div class="user-detail-value">{{ $user->whatsappNumber ?: 'Not connected' }}</div><span class="badge bg-{{ $user->is_whatsapp_verified ? 'success' : 'light text-dark' }} mt-2">{{ $user->is_whatsapp_verified ? 'Verified' : 'Not verified' }}</span></div>
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">Telegram</p><div class="user-detail-value">{{ $user->telegram_username ? '@' . ltrim($user->telegram_username, '@') : ($user->telegram_id ?: 'Not connected') }}</div><span class="badge bg-{{ $user->is_telegram_verified ? 'success' : 'light text-dark' }} mt-2">{{ $user->is_telegram_verified ? 'Verified' : 'Not verified' }}</span></div>
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">Account role</p><div class="user-detail-value">{{ (int) $user->role === 2 ? 'Administrator' : ((int) $user->role === 7 ? 'Support agent' : 'Customer') }}</div></div>
                        <div class="col-sm-6 col-xl-4"><p class="user-detail-label">Campaign email preference</p><div class="user-detail-value">{{ $user->marketing_unsubscribed_at ? 'Unsubscribed' : 'Subscribed' }}</div></div>
                        <div class="col-sm-6 col-xl-4">
                            <p class="user-detail-label">Reseller pricing</p>
                            <form method="POST" action="{{ route('account.users.reseller', $user->id) }}">
                                @csrf
                                <button class="btn btn-sm {{ $user->is_reseller ? 'btn-success' : 'btn-outline-secondary' }}" type="submit">
                                    {{ $user->is_reseller ? 'Reseller enabled' : 'Enable reseller pricing' }}
                                </button>
                            </form>
                        </div>
                        <div class="col-sm-6 col-xl-4">
                            <p class="user-detail-label">KYC status</p>
                            <div class="mb-2">{{ ucfirst($user->kyc_status ?? 'unverified') }}</div>
                            <form method="POST" action="{{ route('account.users.kyc', $user->id) }}">
                                @csrf
                                <button class="btn btn-sm {{ $user->kyc_status === 'verified' ? 'btn-success' : 'btn-outline-secondary' }}" type="submit">
                                    {{ $user->kyc_status === 'verified' ? 'Mark unverified' : 'Mark verified' }}
                                </button>
                            </form>
                        </div>
                        <div class="col-sm-6 col-xl-4">
                            <p class="user-detail-label">Admin permissions</p>
                            <form method="POST" action="{{ route('account.users.permissions', $user->id) }}">
                                @csrf
                                <input class="form-control form-control-sm mb-2" name="permissions" value="{{ implode(', ', $user->admin_permissions ?? []) }}" placeholder="* or comma-separated permissions">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Save permissions</button>
                            </form>
                        </div>
                    </div>
                </section>

                <section class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="user-stat-icon"><i class="fas fa-wallet" aria-hidden="true"></i></span>
                            <div><h2 class="h5 mb-0">Wallet &amp; deposit account</h2><p class="small text-muted mb-0">Wallet and funding details</p></div>
                        </div>
                        <span class="badge bg-light text-dark">{{ $user->wallet ? 'Wallet active' : 'No wallet' }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6"><p class="user-detail-label">Available balance</p><p class="h4 mb-0">&#8358;{{ number_format((float) ($user->wallet?->current_balance ?? 0), 2) }}</p></div>
                        <div class="col-sm-6"><p class="user-detail-label">Deposit account number</p><div class="user-detail-value">{{ $user->account?->account_number ?: 'Not created' }}</div></div>
                    </div>
                </section>

                <section class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="user-stat-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                            <div><h2 class="h5 mb-0">Recent transactions</h2><p class="small text-muted mb-0">Latest {{ $transactions->count() }} of {{ number_format($transactions->total()) }}</p></div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Date</th><th>Order</th><th>Service</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                            @forelse ($transactions as $transaction)
                                @php
                                    $transactionStatus = strtolower((string) $transaction->status);
                                    $transactionBadge = in_array($transactionStatus, ['success', 'successful', 'approved', 'completed', 'delivered'], true)
                                        ? 'success'
                                        : (in_array($transactionStatus, ['pending', 'processing'], true) ? 'warning text-dark' : 'secondary');
                                @endphp
                                <tr>
                                    <td class="text-nowrap">{{ $transaction->created_at?->format('d M Y, H:i') ?: '—' }}</td>
                                    <td class="text-break">{{ $transaction->order_id ?: '—' }}</td>
                                    <td>{{ ucfirst((string) $transaction->type) }}</td>
                                    <td><span class="badge bg-{{ $transactionBadge }}">{{ ucfirst($transactionStatus ?: 'unknown') }}</span></td>
                                    <td class="text-end text-nowrap">&#8358;{{ number_format((float) $transaction->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No transactions recorded for this user.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($transactions->hasPages())<div class="mt-3">{{ $transactions->links() }}</div>@endif
                </section>

                <section class="bg-white shadow-md rounded p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="user-stat-icon"><i class="fas fa-life-ring" aria-hidden="true"></i></span>
                        <div><h2 class="h5 mb-0">Support history</h2><p class="small text-muted mb-0">Customer requests and their latest status</p></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Case</th><th>Subject</th><th>Status</th><th>Opened</th><th>Latest response</th></tr></thead>
                            <tbody>
                            @forelse ($supportCases as $case)
                                @php
                                    $caseBadge = match ($case->status) {
                                        'resolved' => 'success',
                                        'in_progress' => 'warning text-dark',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>#{{ $case->id }}</td>
                                    <td><strong>{{ $case->subject }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($case->message, 100) }}</div></td>
                                    <td><span class="badge bg-{{ $caseBadge }}">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</span></td>
                                    <td class="text-nowrap">{{ $case->created_at?->format('d M Y') ?: '—' }}</td>
                                    <td>{{ $case->admin_note ?: 'No response yet' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No support cases recorded for this user.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($supportCases->hasPages())<div class="mt-3">{{ $supportCases->links() }}</div>@endif
                </section>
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
