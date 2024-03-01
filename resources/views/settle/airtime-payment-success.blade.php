<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Payment Successful - Recharge & Bill Payment</title>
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
                <div class="row my-5">
                    <div class="col-md-11 mx-auto">
                        <!-- Steps Progress bar
      ============================================= -->
                        <div class="row widget-steps justify-content-center">
                            <div class="col-3 step complete">
                                <div class="step-name">Summary</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="#" class="step-dot"></a>
                            </div>
                            <div class="col-3 step complete">
                                <div class="step-name">Payment</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="#" class="step-dot"></a>
                            </div>
                            <div class="col-3 step complete">
                                <div class="step-name">Done</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="#" class="step-dot"></a>
                            </div>
                        </div>
                    </div>
                    <!-- Steps Progress bar end -->
                    <div class="col-lg-12 text-center mt-5">
                        <p class="text-success text-16 lh-1"><i class="fas fa-check-circle"></i></p>
                        <h2 class="text-8">Airtime TopUp Successful</h2>
                        <p class="lead">We are processing the payment you will be notified.</p>
                    </div>
                    <div class="col-md-8 col-lg-6 col-xl-5 mx-auto">
                        <div class="bg-white shadow-sm rounded p-4 p-lg-5 mb-4">
                            <div class="row">
                                <div class="col-sm text-muted">Transactions ID</div>
                                <div class="col-sm text-sm-end fw-600">PHDF173076359</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Date</div>
                                <div class="col-sm text-sm-end fw-600">06-Feb-2019</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Mode of Payment</div>
                                <div class="col-sm text-sm-end fw-600">Credit Card</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Transaction Status</div>
                                <div class="col-sm text-sm-end fw-600 text-success">Success</div>
                            </div>
                            @if (Auth::user())
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Customer Name</div>
                                <div class="col-sm text-sm-end fw-600">{{ucfirst(Auth::user()->fName)}}
                                    {{ucfirst(Auth::user()->lName)}}</div>
                            </div>
                            @endif
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Mobile No</div>
                                <div class="col-sm text-sm-end fw-600">(+91) 9898989898</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Subject</div>
                                <div class="col-sm text-sm-end fw-600">Mobile Recharge</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm text-muted">Payment Amount</div>
                                <div class="col-sm text-sm-end text-6 fw-500">$135</div>
                            </div>
                        </div>
                        <div class="text-center">
                            {{-- <a href="#"
                class="btn-link text-muted mx-3 my-2 align-items-center d-inline-flex"><span class="text-5 me-2"><i
                    class="far fa-file-pdf"></i></span>Save as PDF</a> <a href="#"
                class="btn-link text-muted mx-3 my-2 align-items-center d-inline-flex"><span class="text-5 me-2"><i
                    class="fas fa-print"></i></span>Print Receipt</a> <a href="#"
                class="btn-link text-muted mx-3 my-2 align-items-center d-inline-flex"><span class="text-5 me-2"><i
                    class="far fa-envelope"></i></span>Email Receipt</a> --}}
                            <p class="mt-4 mb-0"><a href="{{URL('/')}}" class="btn btn-primary">Home</a></p>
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