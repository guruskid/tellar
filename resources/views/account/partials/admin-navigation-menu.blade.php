@php
    $isAdmin = (int) Auth::user()->role === 2;
    $workspaceActive = in_array($active, ['dashboard', 'notifications', 'transactions', 'tracker', 'history', 'teams'], true);
    $servicesActive = in_array($active, ['datapin', 'datadial', 'esims', 'whatsapp'], true);
    $automationActive = in_array($active, ['reminders', 'scheduled-purchases', 'price-alerts', 'stock-alerts'], true);
    $accountActive = in_array($active, ['profile', 'favorites', 'loyalty', 'referrals', 'promo'], true);
    $administrationActive = in_array($active, ['users', 'operations', 'audit', 'reconciliation', 'slider', 'admin-promo-codes', 'admin-esims', 'admin-esim-plans', 'admin-support-cases', 'emails', 'kyc', 'refunds', 'provider-costs', 'broadcasts'], true);
    $supportActive = in_array($active, ['support-cases', 'canned-responses'], true);
@endphp

<button class="btn btn-sm btn-outline-secondary mb-2 w-100" type="button" onclick="toggleTellarTheme()"><i class="fas fa-moon me-1"></i>Toggle dark mode</button>
<details class="account-nav-group mb-2" {{ $workspaceActive ? 'open' : '' }}>
    <summary class="account-nav-section-label">Workspace</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link {{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('account') }}">
                <span class="me-2"><i class="fa fa-tachometer-alt" aria-hidden="true"></i></span>Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'notifications' ? 'active' : '' }}" href="{{ route('account.notifications') }}">
                <span class="me-2"><i class="fas fa-bell" aria-hidden="true"></i></span>Notifications
                @php($unreadNotificationCount = Auth::user()->unreadNotifications()->count())
                @if ($unreadNotificationCount > 0)
                    <span class="badge bg-danger ms-1">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                @endif
            </a>
        </li>
        @if ($isAdmin)
            <li class="nav-item">
                <a class="nav-link {{ $active === 'transactions' ? 'active' : '' }}" href="{{ route('account.transactions') }}">
                    <span class="me-2"><i class="fas fa-receipt" aria-hidden="true"></i></span>All Transactions
                </a>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link {{ $active === 'tracker' ? 'active' : '' }}" href="{{ route('account.tracker') }}">
                    <span class="me-2"><i class="fas fa-receipt" aria-hidden="true"></i></span>Transaction Tracker
                </a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ $active === 'history' ? 'active' : '' }}" href="{{ url('account/history') }}">
                <span class="me-2"><i class="fas fa-history" aria-hidden="true"></i></span>Orders History
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'teams' ? 'active' : '' }}" href="{{ route('account.teams') }}">
                <span class="me-2"><i class="fas fa-users" aria-hidden="true"></i></span>Teams
            </a>
        </li>
    </ul>
</details>

<details class="account-nav-group mb-2" {{ $servicesActive ? 'open' : '' }}>
    <summary class="account-nav-section-label">Services</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link {{ $active === 'datapin' ? 'active' : '' }}" href="{{ route('account.datapin') }}">
                <span class="me-2"><i class="fas fa-sim-card" aria-hidden="true"></i></span>Data PINs
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'datadial' ? 'active' : '' }}" href="{{ route('account.datadial') }}">
                <span class="me-2"><i class="fas fa-phone-volume" aria-hidden="true"></i></span>DataDial
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'esims' ? 'active' : '' }}" href="{{ route('account.esims') }}">
                <span class="me-2"><i class="fas fa-sim-card" aria-hidden="true"></i></span>My eSIMs
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'whatsapp' ? 'active' : '' }}" href="{{ route('whatsapp') }}">
                <span class="me-2"><i class="fab fa-whatsapp" aria-hidden="true"></i></span>WhatsApp Setup
            </a>
        </li>
    </ul>
</details>

<details class="account-nav-group mb-2" {{ $automationActive ? 'open' : '' }}>
    <summary class="account-nav-section-label">Automation</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link {{ $active === 'reminders' ? 'active' : '' }}" href="{{ route('account.reminders') }}">
                <span class="me-2"><i class="fas fa-bell" aria-hidden="true"></i></span>Bill Reminders
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'scheduled-purchases' ? 'active' : '' }}" href="{{ route('account.scheduled-purchases') }}">
                <span class="me-2"><i class="fas fa-clock" aria-hidden="true"></i></span>Scheduled Purchases
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'price-alerts' ? 'active' : '' }}" href="{{ route('account.price-alerts') }}">
                <span class="me-2"><i class="fas fa-tag" aria-hidden="true"></i></span>Price Alerts
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'stock-alerts' ? 'active' : '' }}" href="{{ route('account.stock-alerts') }}">
                <span class="me-2"><i class="fas fa-box" aria-hidden="true"></i></span>Stock Alerts
            </a>
        </li>
    </ul>
</details>

<details class="account-nav-group mb-2" {{ $accountActive ? 'open' : '' }}>
    <summary class="account-nav-section-label">My account</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link {{ $active === 'profile' ? 'active' : '' }}" href="{{ route('account.profile') }}">
                <span class="me-2"><i class="fas fa-user" aria-hidden="true"></i></span>Personal Information
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'favorites' ? 'active' : '' }}" href="{{ route('account.favorites') }}">
                <span class="me-2"><i class="fas fa-bookmark" aria-hidden="true"></i></span>Favourites
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'loyalty' ? 'active' : '' }}" href="{{ route('account.loyalty') }}">
                <span class="me-2"><i class="fas fa-star" aria-hidden="true"></i></span>Loyalty Points
            </a>
        </li>
        @if ($isAdmin)
            <li class="nav-item">
                <a class="nav-link {{ $active === 'referrals' ? 'active' : '' }}" href="{{ route('account.referrals') }}">
                    <span class="me-2"><i class="fas fa-users" aria-hidden="true"></i></span>Referral Leaderboard
                </a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ $active === 'promo' ? 'active' : '' }}" href="{{ route('account.promo') }}">
                <span class="me-2"><i class="fas fa-gift" aria-hidden="true"></i></span>Promo Codes
            </a>
        </li>
    </ul>
</details>

@if ($isAdmin)
    <details class="account-nav-group mb-2" {{ $administrationActive ? 'open' : '' }}>
        <summary class="account-nav-section-label">Administration</summary>
        <ul class="nav nav-pills alternate flex-lg-column mb-2">
            <li class="nav-item">
                <a class="nav-link {{ $active === 'users' ? 'active' : '' }}" href="{{ route('account.users') }}">
                    <span class="me-2"><i class="fas fa-users" aria-hidden="true"></i></span>All Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'operations' ? 'active' : '' }}" href="{{ route('admin.operations') }}">
                    <span class="me-2"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>Operations &amp; Recovery
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'audit' ? 'active' : '' }}" href="{{ route('admin.audit') }}">
                    <span class="me-2"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span>Audit Log
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'reconciliation' ? 'active' : '' }}" href="{{ route('admin.reconciliation') }}">
                    <span class="me-2"><i class="fas fa-balance-scale" aria-hidden="true"></i></span>Reconciliation
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'slider' ? 'active' : '' }}" href="{{ route('slider.index') }}">
                    <span class="me-2"><i class="fas fa-images" aria-hidden="true"></i></span>Slider Management
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'admin-promo-codes' ? 'active' : '' }}" href="{{ route('admin.promo-codes') }}">
                    <span class="me-2"><i class="fas fa-gift" aria-hidden="true"></i></span>Promo Campaigns
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'admin-esims' ? 'active' : '' }}" href="{{ route('admin.esims') }}">
                    <span class="me-2"><i class="fas fa-sim-card" aria-hidden="true"></i></span>eSIMs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'admin-esim-plans' ? 'active' : '' }}" href="{{ route('admin.esim-plans') }}">
                    <span class="me-2"><i class="fas fa-list" aria-hidden="true"></i></span>eSIM Plans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'admin-support-cases' ? 'active' : '' }}" href="{{ route('admin.support-cases') }}">
                    <span class="me-2"><i class="fas fa-inbox" aria-hidden="true"></i></span>Support Queue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'emails' ? 'active' : '' }}" href="{{ route('admin.emails') }}">
                    <span class="me-2"><i class="fas fa-envelope" aria-hidden="true"></i></span>Email Center
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'kyc' ? 'active' : '' }}" href="{{ route('admin.kyc') }}">
                    <span class="me-2"><i class="fas fa-id-card" aria-hidden="true"></i></span>KYC Review
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'refunds' ? 'active' : '' }}" href="{{ route('admin.refunds') }}">
                    <span class="me-2"><i class="fas fa-undo" aria-hidden="true"></i></span>Refund Queue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'provider-costs' ? 'active' : '' }}" href="{{ route('admin.provider-costs') }}">
                    <span class="me-2"><i class="fas fa-chart-line" aria-hidden="true"></i></span>Provider Costs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $active === 'broadcasts' ? 'active' : '' }}" href="{{ route('admin.broadcasts') }}">
                    <span class="me-2"><i class="fas fa-bullhorn" aria-hidden="true"></i></span>Broadcast Center
                </a>
            </li>
        </ul>
    </details>
@endif

<details class="account-nav-group mb-2" {{ $supportActive ? 'open' : '' }}>
    <summary class="account-nav-section-label">Help &amp; support</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link {{ $active === 'support-cases' ? 'active' : '' }}" href="{{ route('account.support-cases') }}">
                <span class="me-2"><i class="fas fa-life-ring" aria-hidden="true"></i></span>My Support Cases
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $active === 'canned-responses' ? 'active' : '' }}" href="{{ route('account.canned-responses') }}">
                <span class="me-2"><i class="fas fa-comment-dots" aria-hidden="true"></i></span>Canned Responses
            </a>
        </li>
    </ul>
</details>

<details class="account-nav-group mb-2">
    <summary class="account-nav-section-label">Session</summary>
    <ul class="nav nav-pills alternate flex-lg-column mb-2">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('signout') }}">
                <span class="me-2"><i class="fas fa-sign-out-alt" aria-hidden="true"></i></span>Sign Out
            </a>
        </li>
    </ul>
</details>
