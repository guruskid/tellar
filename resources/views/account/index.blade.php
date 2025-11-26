<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Dashboard - Recharge & Bill Payment.</title>
    <meta name="description" content="Tellar - Recharge & Bill Payment">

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
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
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

                        <!-- Logo
        ============================================= -->
                        <div class="logo">
                            <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a>
                        </div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
        ============================================= -->
                        <nav class="primary-menu navbar navbar-expand-lg">
                            <div id="header-nav" class="collapse navbar-collapse">
                                <ul class="navbar-nav">
                                    <li><a href="{{URL('/')}}">Home</a></li>
                                    <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                                    <li><a href="{{URL('/status')}}">Status</a></li>
                                    <li><a href="{{URL('/support')}}">Support</a></li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button
    =============================== -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <!-- Login Signup
    =============================== -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li class="profile dropdown active"><a class="pe-0 dropdown-toggle" href="#"
                                        title="My Profile"><span
                                            class="d-none d-sm-inline-block">{{ucfirst(Auth::user()->fName)}}
                                            {{ucfirst(Auth::user()->lName)}}</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span></a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ucfirst(Auth::user()->fName)}}
                                            {{ucfirst(Auth::user()->lName)}}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('account/profile')}}"><i
                                                    class="fas fa-user"></i>Personal Information</a>
                                        </li>
                                        <li><a class="dropdown-item" href="{{URL('account/favorites')}}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{URL('account/history')}}"><i
                                                    class="fas fa-history"></i>Orders
                                                History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('/help')}}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('signout')}}"><i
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
                        <!-- Nav Link
          ============================================= -->
                        <ul class="nav nav-pills alternate flex-lg-column mb-3 mb-lg-0">
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account')}}"><span
                                        class="me-2"><i class="fa fa-tachometer"
                                            aria-hidden="true"></i></span>DashBoard</a></li>
                            @if (Auth::user()->role == 2)
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Transaction</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Slider</a></li>
                            @endif
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span
                                        class="me-2"><i class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/history')}}"><span
                                        class="me-2"><i class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('auth/signout')}}"><span
                                        class="me-2"><i class="fas fa-sign-out-alt"></i></span>Sign Out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert"">
                            {{ Session::get('success') }}
                            <button type=" button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                            </button>
                        </div>
                        @endif

                        @if (Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ Session::get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if (Session::has('info'))
                        <div class="alert alert-info alert-dismissible fade show">
                            {{ Session::get('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        <div class="bg-white shadow-md rounded p-4">
                            <!-- Orders History
          ============================================= -->
                            <div class="row">
                                <div class="col-6">
                                    <h6>Dashboard</h6>
                                    <h4 class="mb-4">Welcome,
                                        {{ucfirst(Auth::user()->fName).' '.ucfirst(Auth::user()->lName)}}!</h4>
                                </div>
                                <div class="col-6">
                                    <h6>Your Referral Link</h6>
                                    <div class="d-flex">
                                        <input id="referral_link_input" type="text"
                                            class="form-control form-control-solid me-3 flex-grow-1" readonly
                                            name="search"
                                            value="{{env('APP_URL').'/auth/signup/'.Auth::user()->referral}}" />

                                        <button id="referral_link_copy_btn"
                                            class="btn btn-primary fw-bolder flex-shrink-0"
                                            data-clipboard-target="#referral_link_input"><i
                                                class="fas fa-clipboard"></i></button>
                                    </div>
                                </div>
                            </div>
                            <hr class="mx-n4">

                            <div class="row">
                                <!-- Account Balance Column -->
                                @if (!Auth::user()->account == Auth::user()->email)
                                <div class="row justify-content-center">
                                    <div class="col-lg-8 text-center">
                                        <h2 class="text-6 mb-4">Unique Account Number</h2>
                                        <p>Deposit or transfer funds into your unique Tellar account number for instant
                                            wallet top up. </p>
                                        <a href="{{ route('unique') }}" class="btn btn-primary mt-3 mb-3">Generate
                                            Unique
                                            Account</a>
                                    </div>
                                </div>
                                @endif

                                <div class="col-md-12 col-sm-12 p-3">
                                    <div class="row">
                                        <div class="col-6 col-sm-6">
                                            <h6 class="text-muted">Available Balance</h6>
                                            @if ($walletData)
                                            @if ($walletData->current_balance == 0)
                                            <p class="text-5">NGN 0</p>
                                            @else
                                            <p class="text-5">@currency($walletData->current_balance)</p>
                                            @endif
                                            @else
                                            <p class="text-5">0</p>
                                            @endif
                                        </div>
                                        <div class="col-6 col-sm-6">
                                            <h6 class="text-muted">Total Transactions</h6>
                                            <p class="text-5">{{$transactionsCount}}</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary w-100 mt-3" data-bs-target="#top-up"
                                        data-bs-toggle="modal">Top Up</button>
                                </div>
                            </div>
                            <div id="top-up" class="modal fade" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-400">Top Up account</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row text-center mb-4">
                                                @if (Auth::user()->account)
                                                <small class="text-muted">Bank Name</small>
                                                <p class="text-4">{{ Auth::user()->account->bank_name }}</p>
                                                <div class="col-6 col-md-6">
                                                    <small class="text-muted">Account Name</small>
                                                    <p class="text-2">{{ Auth::user()->account->account_name }}</p>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <small class="text-muted">Account Number</small>
                                                    <p class="text-4">{{ Auth::user()->account->account_number }}</p>
                                                </div>
                                                @else
                                                <div class="col-lg-12 text-center">
                                                    <p class="text-4">No account found</p>
                                                </div>
                                                @endif
                                            </div>

                                            <form method="POST" action="{{ route('insufficient-fund') }}">
                                                @csrf
                                                <div class="row g-3">
                                                    <input type="number" name="topUpAmount" class="form-control"
                                                        required placeholder="Top Up Amount">
                                                    <button class="btn btn-primary" type="submit">Top Up</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (Auth::check() && Auth::user()->role == 2)
                            <hr class="mx-n4">
                            <div class="row g-4">
                                <!-- User Summary -->
                                <div class="col-12 col-md-6 col-lg-3">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body text-center">
                                            <h2 class="text-primary fw-bold">{{$allusers->count()}}</h2>
                                            <h6 class="text-muted">Total Users</h6>
                                            <small class="text-muted d-block">
                                                {{-- Updated {{ \Carbon\Carbon::parse($allusers->first()->created_at)->diffForHumans() }}
                                                --}}
                                                Updated
                                                {{ \Carbon\Carbon::parse($allusers->sortByDesc('created_at')->first()->created_at ?? now())->diffForHumans() }}
                                            </small>
                                            <hr>
                                            <div class="row">
                                                <div class="col-6">
                                                    <h6 class="text-success fw-bold">
                                                        {{$allusers->where('status', 'active')->count()}}</h6>
                                                    <small class="text-muted">Active</small>
                                                </div>
                                                <div class="col-6">
                                                    <h6 class="text-danger fw-bold">
                                                        {{$allusers->where('status', 'inactive')->count()}}</h6>
                                                    <small class="text-muted">Inactive</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Placeholder for other cards -->
                                <div class="col-12 col-md-6 col-lg-3">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body text-center">
                                            <h2 class="text-primary fw-bold">{{$alltransactions->count()}}</h2>
                                            <h6 class="text-muted">Total Transactions</h6>
                                            <small class="text-muted d-block">
                                                {{-- Updated {{ \Carbon\Carbon::parse($alltransactions->first()->created_at)->diffForHumans() }}
                                                --}}
                                                Updated
                                                {{ \Carbon\Carbon::parse($alltransactions->sortByDesc('created_at')->first()->created_at ?? now())->diffForHumans() }}
                                            </small>
                                            <hr>
                                            <div class="row">
                                                <div class="col-6">
                                                    <h6 class="text-warning fw-bold">
                                                        {{$alltransactions->where('status', 'Processing')->count()}}
                                                    </h6>
                                                    <small class="text-muted">Pending</small>
                                                </div>
                                                <div class="col-6">
                                                    <h6 class="text-danger fw-bold">
                                                        {{$alltransactions->whereIn('status', ['Cancelled', 'failure'])->count()}}
                                                    </h6>
                                                    <small class="text-muted">Cancel / Fail</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body text-center p-2">
                                            <small class="text-muted d-block">Users Wallet Balance</small>
                                            <h5 class="text-primary fw-bold mb-1">
                                                @currency($allwallets->sum('current_balance'))
                                            </h5>
                                            <small class="text-muted d-block">
                                                {{-- Updated {{ \Carbon\Carbon::parse($allwallets->first()->updated_at)->diffForHumans() }}
                                                --}}
                                                Updated
                                                {{ \Carbon\Carbon::parse($allwallets->sortByDesc('updated_at')->first()->updated_at ?? now())->diffForHumans() }}
                                            </small>
                                            <div class="mt-2">
                                                <hr class="my-1">
                                                <div>
                                                    <small class="text-muted d-block">☎️ Airtime Balance</small>
                                                    <h6 class="text-secondary fw-bold mb-0">
                                                        @currency($thirdwallets->sum('airtime'))
                                                    </h6>
                                                    <small class="text-muted d-block">
                                                        Updated
                                                        {{ \Carbon\Carbon::parse($thirdwallets->first()->airtime_date)->diffForHumans() }}
                                                    </small>
                                                </div>
                                                <hr class="my-1">
                                                <div>
                                                    <small class="text-muted d-block">📱 Data Balance</small>
                                                    <h6 class="text-secondary fw-bold mb-0">
                                                        @currency($thirdwallets->sum('data'))
                                                    </h6>
                                                    <small class="text-muted d-block">
                                                        Updated
                                                        {{ \Carbon\Carbon::parse($thirdwallets->first()->data_date)->diffForHumans() }}
                                                    </small>
                                                </div>
                                                <hr class="my-1">
                                                <div>
                                                    <small class="text-muted d-block">🔌 Electricity Balance</small>
                                                    <h6 class="text-secondary fw-bold mb-0">
                                                        @currency($thirdwallets->sum('electricity'))
                                                    </h6>
                                                    <small class="text-muted d-block">
                                                        Updated
                                                        {{ \Carbon\Carbon::parse($thirdwallets->first()->electricity_date)->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-3">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body text-center p-3">
                                            <div class="mb-2">
                                                <small class="text-muted d-block">📅 Last Updated:</small>
                                                <span class="badge bg-light text-dark">
                                                    {{ \Carbon\Carbon::parse($alltransactions->max('updated_at'))->format('M d, Y - h:i A') }}
                                                </span>
                                            </div>
                                            <hr class="my-2">

                                            <div class="mb-3">
                                                <small class="text-muted d-block">💰 Today's Revenue</small>
                                                <h5 class="text-primary fw-bold mb-0">
                                                    @currency($alltransactions->whereIn('status', ['success',
                                                    'Approved', 'delivered'])->where('created_at', '>=',
                                                    today())->sum('amount'))
                                                </h5>
                                            </div>
                                            <hr class="my-2">

                                            <div class="mb-3">
                                                <small class="text-muted d-block">📈 Total Revenue</small>
                                                <h5 class="text-primary fw-bold mb-0">
                                                    @currency($alltransactions->whereIn('status', ['success',
                                                    'Approved', 'delivered'])->sum('amount'))
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            @endif

                            <hr class="mx-n4">
                            @if (Auth::check() && Auth::user()->role == 2)
                            <a href="{{route('mas')}}" class="btn btn-secondary btn-sm">Xmas</a>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr class="text-muted">
                                            <th>#</th>
                                            <th>Transction ID</th>
                                            <th>Service</th>
                                            <th>Amount</th>
                                            <th>Date & Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    @if ($alltransact->count() > 0)
                                    @foreach($alltransact as $index => $transaction)
                                    <tbody>
                                        <tr>
                                            <th scope="row">{{$index+1}}</th>
                                            <td>
                                                <a href="#" class="text-primary fw-bold" data-bs-toggle="collapse"
                                                    data-bs-target="#transactionDetails{{$transaction->id}}"
                                                    onclick="fetchTransactionDetails('{{$transaction->id}}')">
                                                    {{ $transaction->order_id }}
                                                </a>
                                            </td>
                                            <td>{{$transaction->type}}</td>
                                            <td class="align-middle">@currency($transaction->amount)</td>
                                            <td class="align-middle">
                                                {{ \Carbon\Carbon::parse($transaction->updated_at)->diffForHumans() }}
                                            </td>
                                            <td class="text-warning">{{$transaction->status}}</td>
                                        </tr>

                                        <!-- Collapsible Row for Transaction Details -->
                                        <tr id="transactionDetails{{$transaction->id}}" class="collapse">
                                            <td colspan="6">
                                                <div class="p-3 bg-light">
                                                    <div class="row">
                                                        <div class="col-6 col-lg-3 text-muted">Transaction Type:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionType{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Transaction ID:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionId{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Transaction Status:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionStatus{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Transaction Date:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionDate{{$transaction->id}}">-</span>
                                                        </div>
                                                    </div>
                                                    <hr>

                                                    <div class="row">
                                                        <div class="col-6 col-lg-3 text-muted">Reference Number:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="referenceNumber{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Trace ID:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="traceId{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Amount:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionAmount{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3">
                                                            <button class="btn btn-danger btn-sm px-4"
                                                                onclick="refundTransaction('{{$transaction->id}}')">Refund</button>
                                                        </div>
                                                    </div>
                                                    <hr>

                                                    <div class="row">
                                                        <div class="col-6 col-lg-3 text-muted">Customer ID:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="customerId{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Email:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="customerEmail{{$transaction->id}}">-</span>
                                                        </div>
                                                        <div class="col-6 col-lg-3 text-muted">Channel:
                                                            <span class="text-3 d-block fw-bold"
                                                                id="transactionChannel{{$transaction->id}}">-</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                    @endforeach
                                    @else
                                    <td colspan="6" class="text-muted text-5 text-center">No Transactions found!</td>
                                    @endif
                                </table>
                            </div>
                            @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr class="text-muted">
                                            <th>#</th>
                                            <th>Transction ID</th>
                                            <th>Service</th>
                                            <th>Amount</th>
                                            <th>Date & Time</th>
                                        </tr>
                                    </thead>
                                    @if ($transactions->count() > 0)
                                    @foreach($transactions as $index => $transaction)
                                    <tbody>
                                        <tr>
                                            <th scope="row">{{$index+1}}</th>
                                            @if ($transaction->status == 'success' || $transaction->status ==
                                            'Approved')
                                            <td class="text-success">{{$transaction->order_id}}</td>
                                            <td class="text-success">{{$transaction->type}}</td>
                                            <td class="align-middle text-success">@currency($transaction->amount)</td>
                                            <td class="align-middle text-success">
                                                {{ \Carbon\Carbon::parse($transaction->updated_at)->diffForHumans() }}
                                            </td>
                                            @elseif($transaction->status == 'pending' || $transaction->status ==
                                            'Processing')
                                            <td class="text-info">{{$transaction->order_id}}</td>
                                            <td class="text-info">{{$transaction->type}}</td>
                                            <td class="align-middle text-info">@currency($transaction->amount)</td>
                                            <td class="align-middle text-info">
                                                {{ \Carbon\Carbon::parse($transaction->updated_at)->diffForHumans() }}
                                            </td>
                                            @else
                                            <td class="text-danger">{{$transaction->order_id}}</td>
                                            <td class="text-danger">{{$transaction->type}}</td>
                                            <td class="align-middle text-danger">@currency($transaction->amount)</td>
                                            <td class="align-middle text-danger">
                                                {{ \Carbon\Carbon::parse($transaction->updated_at)->diffForHumans() }}
                                            </td>
                                            @endif
                                        </tr>
                                    </tbody>
                                    @endforeach
                                    @else
                                    <td colspan="6" class="text-muted text-5 text-center">No Transactions found!</td>
                                    @endif
                                </table>
                            </div>
                            @endif
                            <!-- Orders History end -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Content end -->

            <!-- Footer
  ============================================= -->
            <footer id="footer">
                <div class="container">
                    <div class="footer-copyright">
                        <p class="copyright-text">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
                    </div>
                </div>
            </footer>
            <!-- Footer end -->

        </div>
        <!-- Document Wrapper end -->

        <!-- Back to Top
============================================= -->
        <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
                class="fa fa-chevron-up"></i></a>

        <!-- Script -->
        <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
        <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
        <script src="{{URL('js/theme.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>

        <script>
            $(document).ready(function () {
                var button = $('#referral_link_copy_btn');
                var input = $('#referral_link_input');

                button.on('click', function () {
                    input.select();
                    document.execCommand('copy');
                    var buttonCaption = button.html();
                    //Add bgcolor
                    input.addClass('bg-success text-white');

                    button.html('Copied!');

                    setTimeout(function () {
                        button.html(buttonCaption);

                        // Remove bgcolor
                        input.removeClass('bg-success text-white');
                    }, 3000); // 3seconds
                });

                // Initialize ClipboardJS
                new ClipboardJS(button[0]);
            });
        </script>
        <script>
            function fetchTransactionDetails(transactionId) {
                $.ajax({
                    url: "/account/transactions/" + transactionId, // Backend route
                    type: "GET",
                    success: function(response) {
                        $("#transactionId" + transactionId).text(response.order_id);
                        $("#transactionType" + transactionId).text(response.type);
                        $("#transactionStatus" + transactionId).text(response.status);
                        $("#transactionDate" + transactionId).text(response.created_at);
                        $("#referenceNumber" + transactionId).text(response.reference);
                        $("#traceId" + transactionId).text(response.trace_id);
                        $("#transactionAmount" + transactionId).text(response.amount);
                        $("#customerId" + transactionId).text(response.customer_id);
                        $("#customerEmail" + transactionId).text(response.email);
                        $("#transactionChannel" + transactionId).text(response.channel);
                    },
                    error: function(error) {
                        console.error("Error fetching transaction details:", error);
                    }
                });
            }
        
            function refundTransaction(transactionId) {
                if (confirm("Are you sure you want to refund this transaction?")) {
                    $.ajax({
                        url: "/account/transactions/refund/" + transactionId,
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            alert("Transaction refunded successfully!");
                        },
                        error: function(error) {
                            console.error("Refund failed:", error);
                            alert("Refund failed. Please try again.");
                        }
                    });
                }
            }
        </script>  
</body>

</html>