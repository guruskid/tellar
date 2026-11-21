<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>All Users - Tellar</title>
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
        .users-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .users-hero h1 { color: #fff !important; }
        .users-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .users-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; flex: 0 0 auto; }
        .users-panel { border: 1px solid #e6ebf2; }
        .user-avatar { width: 2.5rem; height: 2.5rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: #eaf1fb; color: #2254a2; font-weight: 600; flex: 0 0 auto; }
        .users-table { min-width: 760px; }
        .users-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .users-table tbody tr:last-child td { border-bottom: 0; }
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
                                        <span class="d-none d-sm-inline-block">{{ ucfirst(Auth::user()->fName) }}
                                            {{ ucfirst(Auth::user()->lName) }}</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ ucfirst(Auth::user()->fName) }}
                                            {{ ucfirst(Auth::user()->lName) }}</li>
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
                        @include('account.partials.admin-navigation', ['active' => 'users'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (Session::has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ Session::get('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (Session::has('info'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                {{ Session::get('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="users-hero shadow-md rounded p-4 p-md-5 mb-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="users-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                                    <div>
                                        <h1 class="h2 mb-1">User management</h1>
                                        <p class="text-muted mb-0">Search customer accounts and review their activity.</p>
                                    </div>
                                </div>
                                <div class="bg-white text-dark rounded px-3 py-2">
                                    <span class="small text-muted d-block">{{ $search !== '' ? 'Matching users' : 'Registered users' }}</span>
                                    <strong class="fs-5">{{ number_format($users->total()) }}</strong>
                                </div>
                            </div>
                        </div>

                        <section class="users-panel bg-white shadow-md rounded p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="h5 mb-1">Accounts</h2>
                                    <p class="small text-muted mb-0">Open a profile to review contact details, wallet, transactions, and support history.</p>
                                </div>
                            </div>
                            <form method="GET" action="{{ route('account.users') }}" class="row g-2 mb-4" role="search">
                                <div class="col">
                                    <label class="visually-hidden" for="user-search">Search users</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search text-muted" aria-hidden="true"></i></span>
                                        <input id="user-search" class="form-control" type="search" name="search" value="{{ $search }}"
                                            maxlength="100" placeholder="Name, email, phone or user ID" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-auto"><button class="btn btn-primary" type="submit">Search</button></div>
                                @if ($search !== '')
                                    <div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('account.users') }}">Clear</a></div>
                                @endif
                            </form>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle users-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Contact</th>
                                            <th>Status</th>
                                            <th class="text-end">Wallet balance</th>
                                            <th>Joined</th>
                                            <th><span class="visually-hidden">Actions</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($users as $user)
                                            @php
                                                $userName = trim($user->fName . ' ' . $user->lName) ?: 'Tellar user';
                                                $userStatus = strtolower((string) $user->status);
                                                $userStatusClass = $userStatus === 'active' ? 'success' : ($userStatus === 'pending' ? 'warning text-dark' : 'secondary');
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr($user->fName ?: $user->email ?: 'U', 0, 1)) }}{{ strtoupper(substr($user->lName ?: '', 0, 1)) }}</span>
                                                        <div>
                                                            <a class="fw-semibold text-decoration-none" href="{{ route('account.users.show', $user->id) }}">{{ $userName }}</a>
                                                            <div class="small text-muted">ID #{{ $user->id }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>{{ $user->email ?: 'No email address' }}</div>
                                                    <div class="small text-muted">{{ $user->number ?: 'No phone number' }}</div>
                                                </td>
                                                <td><span class="badge bg-{{ $userStatusClass }}">{{ ucfirst($userStatus ?: 'unknown') }}</span></td>
                                                <td class="text-end text-nowrap fw-semibold">&#8358;{{ number_format((float) ($user->wallet?->current_balance ?? 0), 2) }}</td>
                                                <td class="text-nowrap">{{ $user->created_at?->format('d M Y') ?: '—' }}</td>
                                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('account.users.show', $user->id) }}">View profile<i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-5">
                                                    <i class="fas fa-user-magnifying-glass fa-2x d-block mb-3" aria-hidden="true"></i>
                                                    <span class="fw-semibold d-block text-dark">{{ $search !== '' ? 'No matching users' : 'No users found' }}</span>
                                                    @if ($search !== '')
                                                        Try a different name, email, phone number, or user ID.
                                                    @else
                                                        Registered accounts will appear here.
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($users->hasPages())<div class="mt-4">{{ $users->links() }}</div>@endif
                        </section>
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

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>

</body>

</html>