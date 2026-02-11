<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>History - Recharge & Bill Payment</title>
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
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{URL('images/logo.png')}}"
                                    alt="Tellar" width="120" /></a></div>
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
                                        title="My Profile"><span class="d-none d-sm-inline-block">My Profile</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span></a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ucfirst(Auth::user()->fName)}}
                                            {{ucfirst(Auth::user()->lName)}}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('account-profile')}}"><i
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
                            <li class="nav-item"><a class="nav-link" href="{{URL('account')}}"><span class="me-2"><i
                                            class="fa fa-tachometer" aria-hidden="true"></i></span>DashBoard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span
                                        class="me-2"><i class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account/history')}}"><span
                                        class="me-2"><i class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('auth/signout')}}"><span
                                        class="me-2"><i class="fas fa-sign-out-alt"></i></span>Sign Out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <div class="bg-white shadow-md rounded p-4">
                            <!-- Orders History
          ============================================= -->
                            <h4 class="mb-4">Orders History</h4>
                            <hr class="mx-n4">
                            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" id="first-tab" data-bs-toggle="tab"
                                        href="#first" role="tab" aria-controls="first" aria-selected="true">All</a>
                                </li>
                                <li class="nav-item"> <a class="nav-link" id="data-tab" data-bs-toggle="tab"
                                        href="#data" role="tab" aria-controls="data" aria-selected="false">Data Top
                                        Up</a> </li>
                                <li class="nav-item"> <a class="nav-link" id="airtime-tab" data-bs-toggle="tab"
                                        href="#airtime" role="tab" aria-controls="airtime" aria-selected="false">Airtime
                                        Top Up</a>
                                </li>
                                <li class="nav-item"> <a class="nav-link" id="wallet-tab" data-bs-toggle="tab"
                                        href="#wallet" role="tab" aria-controls="wallet" aria-selected="false">Wallet
                                        Top Up</a>
                                </li>
                            </ul>
                            <div class="tab-content my-3" id="myTabContent">
                                <div class="tab-pane fade show active" id="first" role="tabpanel"
                                    aria-labelledby="first-tab">
                                    <div class="table-responsive-md">
                                        <table class="table table-hover border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Transaction ID</th>
                                                    <th class="text-center">Type</th>
                                                    <th class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($transactions->count() > 0)
                                                @foreach($transactions as $index => $transaction)
                                                <tr>
                                                    <td class="text-center">{{$transaction->created_at}}</td>
                                                    <td class="text-center">{{ $transaction->order_id}}</td>
                                                    <td class="text-center">{{ $transaction->type}}</td>
                                                    @if($transaction->status == 'success' || $transaction->status ==
                                                    'Approved')
                                                    <td class="text-success align-middle text-center">
                                                        @currency($transaction->amount)</td>
                                                    @elseif($transaction->status == 'pending' || $transaction->status ==
                                                    'Processing')
                                                    <td class="text-info align-middle text-center">
                                                        @currency($transaction->amount)</td>
                                                    @else
                                                    <td class="text-danger align-middle text-center">
                                                        @currency($transaction->amount)</td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center pt-3"><a href="#"
                                            class="btn btn-outline-primary shadow-none">View More</a>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="data" role="tabpanel" aria-labelledby="data-tab">
                                    <div class="table-responsive-md">
                                        <table class="table table-hover border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Transaction ID</th>
                                                    <th class="text-center">Type</th>
                                                    <th class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($transactions->count() > 0)
                                                @foreach($transactions as $index => $transaction)
                                                @php
                                                $allowedTypes = ['MTN Data Top Up', 'GLO Data Top Up', '9 Mobile Data
                                                Top Up'];
                                                @endphp
                                                @if (in_array($transaction->type, $allowedTypes))
                                                <tr>
                                                    <td class="text-center">{{ $transaction->created_at }}</td>
                                                    <td class="text-center">{{ $transaction->order_id }}</td>
                                                    <td class="text-center">{{ $transaction->type }}</td>
                                                    <td class="text-center align-middle">
                                                        @if($transaction->status == 'success' || $transaction->status ==
                                                        'Approved')
                                                        <span
                                                            class="text-success">@currency($transaction->amount)</span>
                                                        @elseif($transaction->status == 'pending' ||
                                                        $transaction->status == 'Processing')
                                                        <span class="text-info">@currency($transaction->amount)</span>
                                                        @else
                                                        <span class="text-danger">@currency($transaction->amount)</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="airtime" role="tabpanel" aria-labelledby="airtime-tab">
                                    <div class="table-responsive-md">
                                        <table class="table table-hover border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Transaction ID</th>
                                                    <th class="text-center">Type</th>
                                                    <th class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            @if ($transactions->count() > 0)
                                                @foreach($transactions as $index => $transaction)
                                                @php
                                                $allowedTypes = ['MTN Airtime Top Up', 'GLO Airtime Top Up', '9 Mobile Airtime
                                                Top Up'];
                                                @endphp
                                                @if (in_array($transaction->type, $allowedTypes))
                                                <tr>
                                                    <td class="text-center">{{ $transaction->created_at }}</td>
                                                    <td class="text-center">{{ $transaction->order_id }}</td>
                                                    <td class="text-center">{{ $transaction->type }}</td>
                                                    <td class="text-center align-middle">
                                                        @if($transaction->status == 'success' || $transaction->status ==
                                                        'Approved')
                                                        <span
                                                            class="text-success">@currency($transaction->amount)</span>
                                                        @elseif($transaction->status == 'pending' ||
                                                        $transaction->status == 'Processing')
                                                        <span class="text-info">@currency($transaction->amount)</span>
                                                        @else
                                                        <span class="text-danger">@currency($transaction->amount)</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @endforeach
                                                @endif
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="wallet" role="tabpanel" aria-labelledby="wallet-tab">
                                    <div class="table-responsive-md">
                                        <table class="table table-hover border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Transaction ID</th>
                                                    <th class="text-center">Type</th>
                                                    <th class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            @if ($transactions->count() > 0)
                                                @foreach($transactions as $index => $transaction)
                                                @php
                                                $allowedTypes = ['Wallet Top Up'];
                                                @endphp
                                                @if (in_array($transaction->type, $allowedTypes))
                                                <tr>
                                                    <td class="text-center">{{ $transaction->created_at }}</td>
                                                    <td class="text-center">{{ $transaction->order_id }}</td>
                                                    <td class="text-center">{{ $transaction->type }}</td>
                                                    <td class="text-center align-middle">
                                                        @if($transaction->status == 'success' || $transaction->status ==
                                                        'Approved')
                                                        <span
                                                            class="text-success">@currency($transaction->amount)</span>
                                                        @elseif($transaction->status == 'pending' ||
                                                        $transaction->status == 'Processing')
                                                        <span class="text-info">@currency($transaction->amount)</span>
                                                        @else
                                                        <span class="text-danger">@currency($transaction->amount)</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @endforeach
                                                @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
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
</body>

</html>