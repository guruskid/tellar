<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Insufficient Fund - Recharge & Bill Payment</title>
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
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.theme.default.min.css')}}" />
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
                        </div><!-- Logo end -->

                    </div>

                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
        ============================================= -->
                        <nav class="primary-menu navbar navbar-expand-lg">
                            <div id="header-nav" class="collapse navbar-collapse">
                                <ul class="navbar-nav">
                                    <li class="active"><a href="{{URL('/')}}">Home</a></li>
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

                                @guest
                                @if (Route::has('signin'))
                                <li><a href="{{ route('signin')}}">Sign In</a> </li>
                                @endif

                                @if (Route::has('signup'))
                                <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                        href="{{Route('signup')}}">Sign
                                        Up</a></li>
                                @endif

                                @else
                                <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                        href="{{Route('account')}}">Dashboard</a></li>
                                @endguest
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
            <div class="container">
                <!-- Insufficient Wallet Balance -->
                <div class="row my-5">
                    <div class="col-lg-12 text-center">
                        <h2 class="text-7">Insufficient Wallet Balance</h2>
                    <p class="lead">Your previous wallet balance was: <span class="text-info">@currency(Auth::user()->wallet->current_balance)</span></p>
                    </div>
                    <div class="col-md-8 col-lg-6 col-xl-5 mx-auto">
                        <div class="bg-white shadow-sm rounded p-4 p-lg-5 mb-4">
                            <form method="POST" action="{{route('insufficient-fund')}}">
                                @csrf
                                <h3 class="text-5 text-center mb-4">Top Up Your Wallet</h3>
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
                                <div class="mb-3">
                                    <label for="topUpAmount" class="form-label">Enter Amount</label>
                                    <input type="number" class="form-control" id="topUpAmount" name="topUpAmount"
                                        placeholder="Enter amount to top up">
                                        <div class="mt-2 text-danger">{{ $errors->first('topUpAmount') }}</div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary w-100">Top Up</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Insufficient Wallet Balance end -->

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