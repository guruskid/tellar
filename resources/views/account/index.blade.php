<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Dashboard - Tellar</title>
    <meta name="description" content="Tellar - Recharge &amp; Bill Payment">

    <!-- Web Fonts
============================================= -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.carousel.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .dashboard-transactions-scroll {
            max-height: 24rem;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #c8d6e6 transparent;
        }
        .dashboard-transactions-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff;
            box-shadow: inset 0 -1px 0 #dee2e6;
        }
        .dashboard-transactions-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .dashboard-transactions-scroll::-webkit-scrollbar-thumb {
            border-radius: 999px;
            background: #c8d6e6;
        }
        .dashboard-transactions-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        @media (max-width: 575.98px) {
            .dashboard-transactions-scroll {
                max-height: 20rem;
            }
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner-chase">
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
            </div>
        </div>
    </div>
    <!-- Preloader End -->

    @php
        $authUser = Auth::user();
        $isAdmin  = (int) $authUser->role === 2;
        $account  = $authUser->account;

        // "3 minutes ago", or a dash when there is no date.
        $ago = fn ($value) => $value ? \Carbon\Carbon::parse($value)->diffForHumans() : '—';

        // Status -> [colour, label]
        $statusMeta = function ($status) {
            $s = strtolower((string) $status);
            if (in_array($s, ['success', 'successful', 'approved', 'completed', 'delivered'], true)) {
                return ['success', 'Successful'];
            }
            if (in_array($s, ['pending', 'processing'], true)) {
                return ['info', ucfirst($s)];
            }
            return ['danger', $s === '' ? 'Failed' : ucfirst($s)];
        };

        if ($isAdmin) {
            // Case-insensitive status counting for the admin cards.
            $countStatus = fn (array $list) => $alltransactions
                ->filter(fn ($t) => in_array(strtolower((string) $t->status), $list, true))
                ->count();
            $successStatuses = ['success', 'successful', 'approved', 'completed', 'delivered'];
            $revenueRows = $alltransactions->filter(
                fn ($t) => in_array(strtolower((string) $t->status), $successStatuses, true)
            );
            $todayRevenue = $revenueRows
                ->filter(fn ($t) => \Carbon\Carbon::parse($t->created_at)->gte(today()))
                ->sum('amount');
            $lastUpdated = $alltransactions->max('updated_at');
        }
    @endphp

    <!-- Document Wrapper
============================================= -->
    <div id="main-wrapper">

        <!-- Header
  ============================================= -->
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">

                        <!-- Logo -->
                        <div class="logo">
                            <a href="{{ URL('/') }}"><img src="{{ URL('/images/logo.png') }}" alt="Tellar"
                                    width="120" /></a>
                        </div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation -->
                        @include('partials.public-navigation')
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span>
                        </button>
                        <div class="vr mx-2 h-25 my-auto"></div>

                        <!-- Login Signup -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li class="profile dropdown active">
                                    <a class="pe-0 dropdown-toggle" href="#" title="My Profile">
                                        <span class="d-none d-sm-inline-block">{{ ucfirst($authUser->fName) }}
                                            {{ ucfirst($authUser->lName) }}</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ ucfirst($authUser->fName) }}
                                            {{ ucfirst($authUser->lName) }}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/profile') }}"><i
                                                    class="fas fa-user"></i>Personal Information</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/favorites') }}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/history') }}"><i
                                                    class="fas fa-history"></i>Orders History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('/support') }}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('signout') }}"><i
                                                    class="fas fa-sign-out-alt"></i>Sign Out</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header end -->

        <!-- Content
============================================= -->
        <div id="content">
            <div class="container mt-4">
                <div class="row">
                    <div class="col-lg-3">
                        <!-- Nav Link -->
                        @include('account.partials.admin-navigation', ['active' => 'dashboard'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">
                        @if (Auth::user()->kyc_status === 'pending' || Auth::user()->kyc_status === 'submitted')
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>KYC required:</strong> A recent deposit above NGN 50,000 requires identity verification.
                                Please contact support or visit your profile to complete KYC.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Auth::user()->role == 2 && !Auth::user()->two_factor_enabled)
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>Security:</strong> Enable two-factor authentication in your profile for high-risk admin actions.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ Session::get('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (Session::has('info'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                {{ Session::get('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="bg-white shadow-md rounded p-4">

                            {{-- ============ WELCOME + REFERRAL ============ --}}
                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-12 {{ !$isAdmin && $authUser->referral ? 'col-xl-6' : '' }}">
                                    <p class="text-muted mb-1">{{ $isAdmin ? 'Administrator dashboard' : 'Dashboard' }}</p>
                                    <h2 class="h3 mb-2">Welcome, {{ ucfirst($authUser->fName) }} {{ ucfirst($authUser->lName) }}!</h2>
                                    <p class="text-muted mb-0">
                                        {{ $isAdmin ? 'Monitor platform activity and manage Tellar operations.' : 'Manage your wallet and track your recent services.' }}
                                    </p>
                                </div>
                                @if (!$isAdmin && $authUser->referral)
                                    <div class="col-12 col-xl-6">
                                        <div class="bg-light rounded p-3">
                                            <label for="referral_link_input" class="form-label fw-semibold">Your Referral Link</label>
                                            <div class="input-group">
                                                <input id="referral_link_input" type="text" class="form-control" readonly
                                                    value="{{ url('/auth/signup/' . $authUser->referral) }}" />
                                                <button id="referral_link_copy_btn" type="button" class="btn btn-outline-primary"
                                                    aria-label="Copy referral link">
                                                    <i class="fas fa-clipboard" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @unless ($isAdmin)
                            @unless ($account)
                                <div class="alert alert-primary d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                                    <div>
                                        <h3 class="h5 mb-1">Set up your deposit account</h3>
                                        <p class="mb-0">Generate a unique account number to fund your Tellar wallet by bank transfer.</p>
                                    </div>
                                    <form method="POST" action="{{ route('unique') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary flex-shrink-0">Generate Account</button>
                                    </form>
                                </div>
                            @endunless

                            {{-- ============ WALLET BALANCE ============ --}}
                            <section class="mb-4" aria-label="Wallet balance">
                                <div class="card border-start border-primary border-4 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                                    style="width: 52px; height: 52px;">
                                                    <i class="fas fa-wallet fa-lg" aria-hidden="true"></i>
                                                </div>
                                                <div>
                                                    <h3 class="small text-muted mb-1">Available balance</h3>
                                                    <p class="h2 fw-bold text-dark mb-0 text-break" style="overflow-wrap: anywhere;">
                                                        @currency($walletData->current_balance ?? 0)
                                                    </p>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-primary px-4 flex-shrink-0"
                                                data-bs-target="#top-up" data-bs-toggle="modal">
                                                <i class="fas fa-plus me-1" aria-hidden="true"></i>Top up
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            @endunless

                            @if ($isAdmin)
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
                                    <div>
                                        <p class="text-primary small fw-semibold text-uppercase mb-1">Platform overview</p>
                                        <h3 class="h5 mb-0">Key metrics</h3>
                                    </div>
                                    <span class="text-muted small">A snapshot of activity and balances</span>
                                </div>

                                {{-- ============ ADMIN SUMMARY CARDS ============ --}}
                                <div class="row g-3 mb-4">
                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <article class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center gap-2 mb-3">
                                                    <span class="rounded bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                        <i class="fas fa-users" aria-hidden="true"></i>
                                                    </span>
                                                    <p class="small text-muted fw-semibold mb-0">Total users</p>
                                                </div>
                                                <p class="h3 fw-bold text-dark mb-1">{{ number_format($allusers->count()) }}</p>
                                                <small class="text-muted">Latest signup {{ $ago($allusers->max('created_at')) }}</small>
                                                <div class="d-flex flex-wrap gap-3 border-top mt-3 pt-2">
                                                    <span class="small"><span class="text-success fw-semibold">{{ number_format($allusers->where('status', 'active')->count()) }}</span> active</span>
                                                    <span class="small"><span class="text-secondary fw-semibold">{{ number_format($allusers->where('status', 'inactive')->count()) }}</span> inactive</span>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <article class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center gap-2 mb-3">
                                                    <span class="rounded bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                        <i class="fas fa-receipt" aria-hidden="true"></i>
                                                    </span>
                                                    <p class="small text-muted fw-semibold mb-0">Total transactions</p>
                                                </div>
                                                <p class="h3 fw-bold text-dark mb-1">{{ number_format($alltransactions->count()) }}</p>
                                                <small class="text-muted">Latest activity {{ $ago($alltransactions->max('created_at')) }}</small>
                                                <div class="d-flex flex-wrap gap-3 border-top mt-3 pt-2">
                                                    <span class="small"><span class="text-warning fw-semibold">{{ number_format($countStatus(['processing', 'pending'])) }}</span> pending</span>
                                                    <span class="small"><span class="text-danger fw-semibold">{{ number_format($countStatus(['cancelled', 'canceled', 'failure', 'failed'])) }}</span> unsuccessful</span>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <article class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center gap-2 mb-3">
                                                    <span class="rounded bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                        <i class="fas fa-wallet" aria-hidden="true"></i>
                                                    </span>
                                                    <p class="small text-muted fw-semibold mb-0">Users' wallet balance</p>
                                                </div>
                                                <p class="h3 fw-bold text-dark mb-1 text-break">@currency($allwallets->sum('current_balance'))</p>
                                                <small class="text-muted d-block">Latest wallet update {{ $ago($allwallets->max('updated_at')) }}</small>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <article class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center gap-2 mb-3">
                                                    <span class="rounded bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                                                    </span>
                                                    <p class="small text-muted fw-semibold mb-0">Today's revenue</p>
                                                </div>
                                                <p class="h3 fw-bold text-dark mb-1 text-break">@currency($todayRevenue)</p>
                                                <small class="text-muted">From successful transactions</small>
                                            </div>
                                        </article>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-12 col-lg-7">
                                        <section class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-4">
                                                <h4 class="h6 fw-semibold mb-3">Service wallet balances</h4>
                                                <div class="row g-3">
                                                    <div class="col-12 col-sm-4">
                                                        <small class="text-muted d-block mb-1">Airtime</small>
                                                        <strong class="d-block text-dark text-break fs-5">@currency($thirdwallets->sum('airtime'))</strong>
                                                        <small class="text-muted">Updated {{ $ago($thirdwallets->first()?->airtime_date) }}</small>
                                                    </div>
                                                    <div class="col-12 col-sm-4">
                                                        <small class="text-muted d-block mb-1">Data</small>
                                                        <strong class="d-block text-dark text-break fs-5">@currency($thirdwallets->sum('data'))</strong>
                                                        <small class="text-muted">Updated {{ $ago($thirdwallets->first()?->data_date) }}</small>
                                                    </div>
                                                    <div class="col-12 col-sm-4">
                                                        <small class="text-muted d-block mb-1">Electricity</small>
                                                        <strong class="d-block text-dark text-break fs-5">@currency($thirdwallets->sum('electricity'))</strong>
                                                        <small class="text-muted">Updated {{ $ago($thirdwallets->first()?->electricity_date) }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="col-12 col-lg-5">
                                        <section class="card h-100 border-0 shadow-sm">
                                            <div class="card-body p-4">
                                                <h4 class="h6 fw-semibold mb-3">Revenue summary</h4>
                                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                                    <span class="text-muted">Total revenue</span>
                                                    <strong class="text-dark fs-5 text-break">@currency($revenueRows->sum('amount'))</strong>
                                                </div>
                                                <hr class="my-3">
                                                <small class="text-muted d-block">Last transaction update</small>
                                                <strong>{{ $lastUpdated ? \Carbon\Carbon::parse($lastUpdated)->format('M d, Y - h:i A') : '—' }}</strong>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            @endif

                            @if ($isAdmin)
                                <section class="mb-4" aria-labelledby="admin-quick-access-title">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
                                        <div>
                                            <p class="text-primary small fw-semibold text-uppercase mb-1">Admin workspace</p>
                                            <h3 id="admin-quick-access-title" class="h5 mb-0">Platform tools</h3>
                                        </div>
                                        <span class="text-muted small">Choose an area to manage</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-12 col-sm-6 col-xl-4">
                                            <a href="{{ route('account.users') }}" class="card h-100 border text-decoration-none shadow-sm">
                                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                                    <span class="rounded bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                                        <i class="fas fa-users" aria-hidden="true"></i>
                                                    </span>
                                                    <span><strong class="d-block text-dark mb-1">Users</strong><small class="text-muted">Search and manage accounts</small></span>
                                                    <i class="fas fa-arrow-right ms-auto text-muted small" aria-hidden="true"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 col-sm-6 col-xl-4">
                                            <a href="{{ route('account.transactions') }}" class="card h-100 border text-decoration-none shadow-sm">
                                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                                    <span class="rounded bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                                        <i class="fas fa-receipt" aria-hidden="true"></i>
                                                    </span>
                                                    <span><strong class="d-block text-dark mb-1">Transactions</strong><small class="text-muted">Review payment activity</small></span>
                                                    <i class="fas fa-arrow-right ms-auto text-muted small" aria-hidden="true"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 col-sm-6 col-xl-4">
                                            <a href="{{ route('admin.operations') }}" class="card h-100 border text-decoration-none shadow-sm">
                                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                                    <span class="rounded bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                                                    </span>
                                                    <span><strong class="d-block text-dark mb-1">Operations</strong><small class="text-muted">Resolve alerts and recover orders</small></span>
                                                    <i class="fas fa-arrow-right ms-auto text-muted small" aria-hidden="true"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 col-sm-6 col-xl-4">
                                            <a href="{{ route('admin.support-cases') }}" class="card h-100 border text-decoration-none shadow-sm">
                                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                                    <span class="rounded bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                                        <i class="fas fa-life-ring" aria-hidden="true"></i>
                                                    </span>
                                                    <span><strong class="d-block text-dark mb-1">Support queue</strong><small class="text-muted">Respond to customer cases</small></span>
                                                    <i class="fas fa-arrow-right ms-auto text-muted small" aria-hidden="true"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 col-sm-6 col-xl-4">
                                            <a href="{{ route('admin.emails') }}" class="card h-100 border text-decoration-none shadow-sm">
                                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                                    <span class="rounded bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                                        <i class="fas fa-envelope" aria-hidden="true"></i>
                                                    </span>
                                                    <span><strong class="d-block text-dark mb-1">Email center</strong><small class="text-muted">Manage inbox and campaigns</small></span>
                                                    <i class="fas fa-arrow-right ms-auto text-muted small" aria-hidden="true"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </section>
                            @endif

                            <hr class="mx-n4">

                            @if ($isAdmin)
                                {{-- ============ ADMIN: RECENT TRANSACTIONS ============ --}}
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                                    <div>
                                        <h3 class="h5 mb-1">Recent Transactions</h3>
                                        <p class="small text-muted mb-0">Latest {{ $alltransact->count() }} transactions across all statuses.</p>
                                    </div>
                                    <a href="{{ route('account.transactions') }}" class="btn btn-outline-primary btn-sm">View all transactions<i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                                </div>
                                <div class="table-responsive dashboard-transactions-scroll" role="region" aria-label="Recent transactions. Scrolling pauses when hovered or focused." tabindex="0" data-auto-scroll data-auto-scroll-speed="20">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr class="text-muted">
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>Service</th>
                                                <th>Amount</th>
                                                <th>Date &amp; Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($alltransact as $transaction)
                                                @php
                                                    [$color, $label] = $statusMeta($transaction->status);
                                                    $date = \Carbon\Carbon::parse($transaction->updated_at);
                                                    $canRefund = (int) $transaction->user_id > 0
                                                        && in_array(strtolower((string) $transaction->status), ['cancelled', 'canceled', 'failure', 'failed'], true)
                                                        && (int) $transaction->failed_count !== 1;
                                                @endphp
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td>
                                                        <a href="#transactionDetails{{ $transaction->id }}"
                                                            class="text-primary fw-bold" data-bs-toggle="collapse"
                                                            role="button" aria-expanded="false"
                                                            aria-controls="transactionDetails{{ $transaction->id }}">
                                                            {{ $transaction->order_id }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $transaction->type }}</td>
                                                    <td>@currency($transaction->amount)</td>
                                                    <td title="{{ $date->diffForHumans() }}">{{ $date->format('d M Y, h:i A') }}</td>
                                                    <td><span class="badge bg-{{ $color }}">{{ $label }}</span></td>
                                                </tr>

                                                <!-- Collapsible row: details are loaded the first time it opens -->
                                                <tr id="transactionDetails{{ $transaction->id }}"
                                                    class="collapse transaction-details" data-id="{{ $transaction->id }}">
                                                    <td colspan="6">
                                                        <div class="p-3 bg-light">
                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Type:
                                                                    <span class="text-3 d-block fw-bold" data-field="type">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction ID:
                                                                    <span class="text-3 d-block fw-bold" data-field="order_id">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Status:
                                                                    <span class="text-3 d-block fw-bold" data-field="status">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Date:
                                                                    <span class="text-3 d-block fw-bold" data-field="created_at">-</span>
                                                                </div>
                                                            </div>
                                                            <hr>

                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Reference Number:
                                                                    <span class="text-3 d-block fw-bold" data-field="reference">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Trace ID:
                                                                    <span class="text-3 d-block fw-bold" data-field="trace_id">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Amount:
                                                                    <span class="text-3 d-block fw-bold" data-field="amount">-</span>
                                                                </div>
                                                                @if ($canRefund)
                                                                    <div class="col-6 col-lg-3">
                                                                        <button type="button" class="btn btn-danger btn-sm px-4 js-refund"
                                                                            data-id="{{ $transaction->id }}">Refund</button>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <hr>

                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Customer ID:
                                                                    <span class="text-3 d-block fw-bold" data-field="customer_id">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Email:
                                                                    <span class="text-3 d-block fw-bold" data-field="email">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Channel:
                                                                    <span class="text-3 d-block fw-bold" data-field="channel">-</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center py-4">No processing transactions found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                {{-- ============ USER: RECENT TRANSACTIONS ============ --}}
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                    <h3 class="h5 mb-0">Recent Transactions</h3>
                                    <a href="{{ route('account.transactions') }}" class="btn btn-sm btn-outline-primary">View all</a>
                                </div>
                                <div class="table-responsive dashboard-transactions-scroll" role="region" aria-label="Recent transactions. Scrolling pauses when hovered or focused." tabindex="0" data-auto-scroll data-auto-scroll-speed="20">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr class="text-muted">
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>Service</th>
                                                <th>Amount</th>
                                                <th>Date &amp; Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($transactions as $transaction)
                                                @php
                                                    [$color, $label] = $statusMeta($transaction->status);
                                                    $date = \Carbon\Carbon::parse($transaction->updated_at);
                                                @endphp
                                                <tr>
                                                    <th scope="row">{{ $loop->iteration }}</th>
                                                    <td class="text-{{ $color }} text-break">{{ $transaction->order_id }}</td>
                                                    <td>{{ $transaction->type }}</td>
                                                    <td class="text-{{ $color }}">@currency($transaction->amount)</td>
                                                    <td title="{{ $date->diffForHumans() }}">{{ $date->format('d M Y, h:i A') }}</td>
                                                    <td><span class="badge bg-{{ $color }}">{{ $label }}</span></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center py-4">No transactions found yet.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        @include('account.partials.footer')
        <!-- Footer end -->

    </div>
    <!-- Document Wrapper end -->

    <!-- ======================================= -->
    <!--         MODAL: TOP UP WALLET            -->
    <!-- ======================================= -->
    <div id="top-up" class="modal fade" tabindex="-1" aria-labelledby="topUpLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-400" id="topUpLabel">Top Up account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row text-center mb-4">
                        @if ($account)
                            <small class="text-muted">Bank Name</small>
                            <p class="text-4">{{ $account->bank_name }}</p>
                            <div class="col-6">
                                <small class="text-muted">Account Name</small>
                                <p class="text-2">{{ $account->account_name }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Account Number</small>
                                <p class="text-4">{{ $account->account_number }}</p>
                            </div>
                        @else
                            <div class="col-12 text-center">
                                <p class="text-4">No account found</p>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('insufficient-fund') }}" id="top-up-form">
                        @csrf
                        <div class="mb-3">
                            <label for="topUpAmount" class="form-label">Top Up Amount (&#8358;)</label>
                            <input type="number" id="topUpAmount" name="topUpAmount" class="form-control"
                                min="1" step="1" inputmode="numeric" required placeholder="Top Up Amount">
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit" id="top-up-submit">Top Up</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        $(function () {
            // ---- Copy the referral link ----
            var $copyBtn = $('#referral_link_copy_btn');
            var input = document.getElementById('referral_link_input');

            function showCopied() {
                var original = $copyBtn.html();
                $copyBtn.html('<i class="fas fa-check" aria-hidden="true"></i> Copied');
                $(input).addClass('bg-success text-white');
                setTimeout(function () {
                    $copyBtn.html(original);
                    $(input).removeClass('bg-success text-white');
                }, 2500);
            }

            function fallbackCopy() {
                input.focus();
                input.select();
                input.setSelectionRange(0, input.value.length);
                var ok = false;
                try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
                if (ok) {
                    showCopied();
                } else {
                    window.prompt('Copy your referral link:', input.value);
                }
            }

            $copyBtn.on('click', function () {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(input.value).then(showCopied).catch(fallbackCopy);
                } else {
                    fallbackCopy();
                }
            });

            // ---- Prevent double top-up submits ----
            $('#top-up-form').on('submit', function () {
                $('#top-up-submit').prop('disabled', true).text('Please wait...');
            });
            window.addEventListener('pageshow', function (e) {
                if (e.persisted) {
                    $('#top-up-submit').prop('disabled', false).text('Top Up');
                }
            });

            @if ($isAdmin)
            // ---- Admin: transaction details + refund ----
            var detailsUrl = @json(url('account/transactions')) + '/';
            var refundUrl = @json(url('account/transactions/refund')) + '/';
            var csrfToken = @json(csrf_token());

            // Load details once, the first time a row is opened.
            $(document).on('show.bs.collapse', '.transaction-details', function () {
                var $row = $(this);
                if ($row.data('loaded') || $row.data('loading')) return;

                $row.data('loading', true);
                $row.find('[data-field]').text('Loading...');

                $.ajax({
                    url: detailsUrl + encodeURIComponent($row.data('id')),
                    type: 'GET',
                    dataType: 'json'
                }).done(function (response) {
                    $row.find('[data-field]').each(function () {
                        var value = response[$(this).data('field')];
                        $(this).text(value !== undefined && value !== null && value !== '' ? value : '-');
                    });
                    $row.data('loaded', true);
                }).fail(function (xhr) {
                    console.error('Error fetching transaction details:', xhr);
                    $row.find('[data-field]').text('-');
                    $row.find('[data-field="status"]').first().text('Could not load details. Close and reopen to retry.');
                }).always(function () {
                    $row.data('loading', false);
                });
            });

            // Refund (admin only; the server must enforce this too).
            $(document).on('click', '.js-refund', function () {
                var $btn = $(this);
                if (!confirm('Are you sure you want to refund this transaction?')) return;

                $btn.prop('disabled', true).text('Refunding...');

                $.ajax({
                    url: refundUrl + encodeURIComponent($btn.data('id')),
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    dataType: 'json'
                }).done(function (response) {
                    alert((response && response.message) || 'Transaction refunded successfully!');
                    window.location.reload();
                }).fail(function (xhr) {
                    console.error('Refund failed:', xhr);
                    alert((xhr.responseJSON && xhr.responseJSON.message) || 'Refund failed. Please try again.');
                    $btn.prop('disabled', false).text('Refund');
                });
            });
            @endif
        });
    </script>
    <script>
        (function () {
            'use strict';

            var scrollers = document.querySelectorAll('[data-auto-scroll]');
            if (!scrollers.length) {
                return;
            }

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion) {
                return;
            }

            scrollers.forEach(function (scroller) {
                // Speed is in pixels per second.
                var speed = parseFloat(scroller.dataset.autoScrollSpeed || '20') || 20;
                var hovered = false;
                var focused = false;
                var manualUntil = 0;

                var lastTime = null;
                var pauseStarted = null;
                var phase = 'down';
                var holdUntil = 0;
                var rewindStartedAt = 0;
                var rewindFrom = 0;

                var maxScroll = function () {
                    return Math.max(0, scroller.scrollHeight - scroller.clientHeight);
                };

                scroller.addEventListener('mouseenter', function () { hovered = true; });
                scroller.addEventListener('mouseleave', function () { hovered = false; });
                scroller.addEventListener('focusin', function () { focused = true; });
                scroller.addEventListener('focusout', function () { focused = false; });
                scroller.addEventListener('wheel', function () {
                    manualUntil = Date.now() + 2500;
                }, { passive: true });
                scroller.addEventListener('touchstart', function () {
                    manualUntil = Number.POSITIVE_INFINITY;
                }, { passive: true });
                scroller.addEventListener('touchend', function () {
                    manualUntil = Date.now() + 2500;
                }, { passive: true });
                scroller.addEventListener('touchcancel', function () {
                    manualUntil = Date.now() + 2500;
                }, { passive: true });

                var tick = function (time) {
                    if (lastTime === null) {
                        lastTime = time;
                    }

                    // Cap the delta so returning to a background tab does not jump.
                    var delta = Math.min((time - lastTime) / 1000, 0.1);
                    lastTime = time;

                    var paused = document.hidden || hovered || focused || Date.now() < manualUntil;

                    if (paused) {
                        if (pauseStarted === null) {
                            pauseStarted = time;
                        }
                        window.requestAnimationFrame(tick);
                        return;
                    }

                    // Shift the timers forward by however long the animation was paused.
                    if (pauseStarted !== null) {
                        var pausedFor = time - pauseStarted;
                        pauseStarted = null;
                        holdUntil += pausedFor;
                        rewindStartedAt += pausedFor;
                    }

                    var limit = maxScroll();
                    if (scroller.scrollTop > limit) {
                        scroller.scrollTop = limit;
                    }

                    if (limit <= 4) {
                        phase = 'down';
                        window.requestAnimationFrame(tick);
                        return;
                    }

                    if (phase === 'hold-bottom') {
                        if (time >= holdUntil) {
                            phase = 'rewind';
                            rewindStartedAt = time;
                            rewindFrom = scroller.scrollTop;
                        }
                    } else if (phase === 'rewind') {
                        var progress = Math.min((time - rewindStartedAt) / 1000, 1);
                        // Ease in and out so the return to the top feels deliberate.
                        var eased = 0.5 - Math.cos(Math.PI * progress) / 2;
                        scroller.scrollTop = rewindFrom * (1 - eased);

                        if (progress >= 1) {
                            scroller.scrollTop = 0;
                            phase = 'hold-top';
                            holdUntil = time + 600;
                        }
                    } else if (phase === 'hold-top') {
                        if (time >= holdUntil) {
                            phase = 'down';
                        }
                    } else {
                        scroller.scrollTop = Math.min(scroller.scrollTop + speed * delta, limit);
                        if (scroller.scrollTop >= limit - 0.5) {
                            phase = 'hold-bottom';
                            holdUntil = time + 900;
                        }
                    }

                    window.requestAnimationFrame(tick);
                };

                window.requestAnimationFrame(tick);
            });
        })();
    </script>
</body>

</html>
