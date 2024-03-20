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
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span
                                        class="me-2"><i class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/history')}}"><span
                                        class="me-2"><i class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('signout')}}"><span class="me-2"><i
                                            class="fas fa-sign-out-alt"></i></span>Sign Out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <div class="bg-white shadow-md rounded p-4">
                            <!-- Orders History
          ============================================= -->
                            <h6>Dashboard</h6>
                            <h4 class="mb-4">Welcome, {{ucfirst(Auth::user()->fName).' '.ucfirst(Auth::user()->lName)}}!
                            </h4>
                            <hr class="mx-n4">

                            <div class="row">
                                <!-- Account Balance Column -->
                                <div class="row justify-content-center">
                                    <div class="col-lg-8 text-center">
                                        <h2 class="text-6 mb-4">Unique Account Number</h2>
                                        <p>Deposit or transfer funds into your unique Taller account number for instant
                                            instantly top up your wallet. </p>
                                        <p>Please note: a 1% charge capped at ₦50 applies to payments into your unique
                                            Taller account. For example, a ₦1000 payment incurs a ₦10 deduction, while
                                            payments exceeding ₦5000 incur a flat ₦50 charge.</p>
                                        <p>Generate your unique account below if not yet created.</p>
                                        <a href="#" class="btn btn-primary mt-3">Generate Unique Account</a>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 p-3">
                                    <div class="row">
                                        <div class="col-6 col-sm-6">
                                            <h6 class="text-muted">Available Balance</h6>
                                            @if ($walletData)
                                                @if ($walletData->current_balance == 0)
                                                    <p class="text-5">&#x20A6;0</p>
                                                @else
                                                    <p class="text-5">&#x20A6;{{ $walletData->current_balance }}</p>
                                                @endif
                                                    @else
                                                        <p class="text-5">0</p>
                                            @endif

                                            {{-- <p class="text-5">&#x20A6;{{ $walletData->current_balance }}</p> --}}
                                        </div>
                                        <div class="col-6 col-sm-6">
                                            <h6 class="text-muted">Total Transactions</h6>
                                            <p class="text-5">0</p>
                                        </div>
                                        {{-- <div class="col-6 col-sm-6">
                                            <h6 class="text-muted">Funded Balance</h6>
                                            <p class="text-5">&#x20A6;250</p>
                                        </div> --}}
                                    </div>
                                    <button class="btn btn-primary w-100 mt-3">Top Up</button>
                                </div>

                                <!-- Total Transactions Column -->
                                {{-- <div class="col-md-6 col-sm-12 p-3 mt-3 mt-sm-0">
                                    <h6 class="text-muted">Total Transactions</h6>
                                    <p class="text-5">0</p>
                                </div> --}}
                            </div>

                            <hr class="mx-n4">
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
                                    @if ($payments->count() > 0)
                                        @foreach($payments as $index => $payment)
                                        <tbody>
                                            <tr>
                                                <th scope="row">{{$index+1}}</th>
                                                <td>{{$payment->order_id}}</td>
                                                <td>{{$payment->type}}</td>
                                                <td class="align-middle">{{$payment->amount}}</td>
                                                <td class="align-middle">
                                                    {{ \Carbon\Carbon::parse($payment->created_at)->diffForHumans() }}</td>
                                                @if($payment->status == 'success')
                                                <td class="align-middle"><i class="fas fa-check-circle text-4 text-success"
                                                        data-bs-toggle="tooltip" title="Your order is Successful"></i></td>
                                                @else
                                                <td class="align-middle"><i class="fas fa-times-circle text-4 text-danger"
                                                        data-bs-toggle="tooltip" title="Your order is Failed"></i></td>
                                                @endif
                                            </tr>
                                        </tbody>
                                        @endforeach
                                    @else
                                    <td colspan="6" class="text-muted text-5 text-center">No Transactions found!</td>
                                    @endif

                                    {{-- <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>1072317951</td>
                                            <td>Mtn Airtime</td>
                                            <td class="align-middle">$150</td>
                                            <td class="align-middle">21/05/2018</td>
                                            <td class="align-middle"><i class="fas fa-check-circle text-4 text-success"
                                                    data-bs-toggle="tooltip" title="Your order is Successful"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>1072317951</td>
                                            <td>Mtn Data</td>
                                            <td class="align-middle">$150</td>
                                            <td class="align-middle">21/05/2018</td>
                                            <td class="align-middle"><i class="fas fa-ellipsis-h text-4 text-info"
                                                    data-bs-toggle="tooltip" title="Your order is in Progress"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>1072317951</td>
                                            <td>Glo Data</td>
                                            <td class="align-middle">$150</td>
                                            <td class="align-middle">21/05/2018</td>
                                            <td class="align-middle"><i class="fas fa-times-circle text-4 text-danger"
                                                    data-bs-toggle="tooltip" title="Your order is Failed"></i>
                                            </td>
                                        </tr>
                                    </tbody> --}}

                                </table>
                                {{-- <div class="text-center pt-3"><a href="#"
                                        class="btn btn-outline-primary shadow-none">View More</a>
                                </div> --}}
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