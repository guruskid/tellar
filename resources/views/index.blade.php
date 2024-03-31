<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />

    <title>Tellar - Recharge & Bill Payment</title>
    <meta name="description" content="Tellar - Recharge & Bill Payment">
    <meta name="author" content="intellitech.ng">

    <!-- Web Fonts
============================================= -->
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900'
        type='text/css'>

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.theme.default.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />

    <style>
        .brand-image {
            transition: opacity 0.3s ease-in-out;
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

            <!-- Secondary Navigation
    ============================================= -->
            <div class="bg-secondary">
                <div class="container">
                    <ul class="nav nav-tabs border-bottom style-3" id="myTab" role="tablist">
                        <li class="nav-item"> <a class="nav-link" id="airtime-tab" data-bs-toggle="tab" href="#airtime"
                                role="tab" aria-controls="airtime" aria-selected="true"><span><i
                                        class="fas fa-mobile-alt"></i></span> Airtime</a> </li>
                        <li class="nav-item"> <a class="nav-link active" id="data-tab" data-bs-toggle="tab" href="#data"
                                role="tab" aria-controls="data" aria-selected="false"><span><i
                                        class="fab fa-internet-explorer position-relative"><span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                            style="font-size: 9px">New</span></i></span> Data </a></li>
                        {{-- <li class="nav-item"> <a class="nav-link" id="cabletv-tab" data-bs-toggle="tab" href="#cabletv"
                                role="tab" aria-controls="cabletv" aria-selected="false"><span><i
                                        class="fas fa-tv"></i></span> Cable Tv</a> </li> --}}
                        {{-- <li class="nav-item"> <a class="nav-link" id="electric-tab" data-bs-toggle="tab"
                                href="#electric" role="tab" aria-controls="electric" aria-selected="false"><span><i
                                        class="fas fa-lightbulb"></i></span> Electricity</a> </li> --}}
                        {{-- <li class="nav-item"> <a class="nav-link" id="pin-tab" data-bs-toggle="tab" href="#pin"
                                role="tab" aria-controls="pin" aria-selected="false"><span><i
                                        class="fas fa-diagnoses"></i></span> Pin</a> </li> --}}
                        {{-- <li class="nav-item"> <a class="nav-link" id="bet-tab" data-bs-toggle="tab" href="#bet"
                                role="tab" aria-controls="bet" aria-selected="false"><span><i
                                        class="fa-solid fa-futbol"></i></span> Betting</a> </li> --}}
                    </ul>
                </div>
            </div>
            <!-- Secondary Navigation end -->
            <div id="myTabContent" class="tab-content pt-4 pb-2">
                <!-- Airtime start -->
                <div class="tab-pane fade" id="airtime" role="tabpanel" aria-labelledby="airtime-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                  ============================================= -->
                                <div class="col-lg-4">
                                    <div class="row">
                                        @if (Auth::Check())
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Airtime Top Up</h2>
                                        </div>
                                        <div class="col-6 col-md-6 text-end">
                                            <p class="text-2 text-info">Wallet:
                                                @currency(Auth::user()->wallet->current_balance)</p>
                                        </div>
                                        @else
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Airtime Top Up</h2>
                                        </div>
                                        @endif
                                    </div>
                                    <form method="GET" action="{{Route('airtime')}}">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" class="form-control" data-bv-field="number"
                                                id="mobileNumber" name="number" placeholder="080xxxxxxxx">
                                            <span class="small" id="errornum"></span>
                                        </div>
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" name="network">
                                                <option value="" selected disabled>Select Your Operator</option>
                                                <option value="mtn">MTN</option>
                                                <option value="glo">GLO</option>
                                                <option value="etisalat">9 Mobile</option>
                                                <option value="airtel">Airtel</option>
                                            </select>
                                        </div>
                                        <div class="input-group mb-3" id="amountField">
                                            <span class="input-group-text">&#x20A6;</span>
                                            <input class="form-control" id="amount" name="amount"
                                                placeholder="Enter Amount" type="text">
                                        </div>
                                        <span class="small" id="erroram"></span>
                                        <div class="input-group mb-3" id="emailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::user())
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="{{Auth::user()->email}}" readonly="readonly">
                                            @else
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="Enter Email">
                                            @endif
                                        </div>
                                        <span class="small" id="errorem"></span>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary"
                                                id="recharge">Recharge</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                  ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Airtime end -->

                <!-- Data start -->
                <div class="tab-pane fade show active" id="data" role="tabpanel" aria-labelledby="data-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 ">
                                    <div class="row">
                                        @if (Auth::check())
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Data Top Up</h2>
                                        </div>
                                        <div class="col-6 col-md-6 text-end">
                                            <p class="text-2 text-info">Wallet:
                                                @currency(Auth::user()->wallet->current_balance)</p>
                                        </div>
                                        @else
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Data Top Up</h2>
                                        </div>
                                        @endif
                                    </div>

                                    <form method="GET" action="{{Route('data')}}">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" class="form-control" data-bv-field="number"
                                                id="dataMobileNumber" name="datanumeber" placeholder="080xxxxxxxx">
                                            <span class="small" id="dataErrornum"></span>
                                        </div>
                                        <div class="row mb-3" id="dataOperator">
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{URL('images/brands/operator/9mobile.png')}}" alt="9 Mobile"
                                                    data-option="9 Mobile" /></div>
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{URL('images/brands/operator/mtn.png')}}" alt="MTN"
                                                    data-option="MTN" />
                                            </div>
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{URL('images/brands/operator/glo.png')}}" alt="Glo"
                                                    data-option="Glo" />
                                            </div>
                                            <div class="col-3"><img class="img-fluid brand-image"
                                                    src="{{URL('images/brands/operator/airtel.png')}}" width="45"
                                                    alt="Airtel" data-option="Airtel" /></div>
                                        </div>
                                        <div class="mb-3" id="9MobileData" style="display: none;">
                                            <select class="form-select" name="datanetwork">
                                                <option value="" selected disabled>9 Mobile Data Plan</option>
                                                <option value="MBMS1">9mobile 1GB - Monthly (&#x20A6; 150)</option>
                                                <option value="MBMS2">9mobile 2GB - Monthly (&#x20A6; 300)</option>
                                                <option value="MBMS3">9mobile 3GB - Monthly (&#x20A6; 450)</option>
                                                <option value="MBMS4">9mobile 4GB - Monthly (&#x20A6; 570)</option>
                                                <option value="MBMS5">9mobile 5GB - Monthly (&#x20A6; 720)</option>
                                                <option value="MBMS10">9mobile 10GB - Monthly (&#x20A6; 1450)</option>
                                                <option value="MBMS15">9mobile 15GB - Monthly (&#x20A6; 2150)</option>
                                                <option value="MBMS20">9mobile 20GB - Monthly (&#x20A6; 2900)</option>
                                                <option value="MBMS25">9mobile 25GB - Monthly (&#x20A6; 3600)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3" id="MTNData" style="display: none;">
                                            <select class="form-select" name="datanetwork">
                                                <option value="" selected disabled>MTN Data Plan</option>
                                                <option value="MS1000">MTN 1GB - 30days Validity (&#x20A6; 275)</option>
                                                <option value="MS2000">MTN 2GB - 30days Validity (&#x20A6; 550)</option>
                                                <option value="MS3000">MTN 3GB - 30days Validity (&#x20A6; 822)</option>
                                                <option value="MS5000">MTN 5GB - 30days Validity (&#x20A6; 1370)
                                                </option>
                                                <option value="MS10000">MTN 10GB - 30days Validity (&#x20A6; 2740)
                                                </option>
                                            </select>
                                        </div>
                                        <input class="form-control" id="dataAmount" name="dataamount" type="hidden" value="">
                                        <div class="mb-3" id="GLOData" style="display: none;">
                                            <select class="form-select" name="datanetwork">
                                                <option value="" selected disabled>GLO Data Plan</option>
                                                <option value="MBGG1">GLO 1GB - 30days Validity (&#x20A6; 250)</option>
                                                <option value="MBGG2">GLO 2GB - 30days Validity (&#x20A6; 500)</option>
                                                <option value="MBGG3">GLO 3GB - 30days Validity (&#x20A6; 750)</option>
                                                <option value="MBGG5">GLO 5GB - 30days Validity (&#x20A6; 1250)</option>
                                                <option value="MBGG10">GLO 10GB - 30days Validity (&#x20A6; 2500)
                                                </option>
                                            </select>
                                        </div>
                                        <div class="mb-3" id="AirtelData" style="display: none;">
                                            <select class="form-select" name="datanetwork">
                                                <option value="" selected disabled>Airtel Data Plan</option>
                                                <option value="MBAS1">Airtel 1GB - 30days Validity (&#x20A6; 240)
                                                </option>
                                                <option value="MBAS2">Airtel 2GB - 30days Validity (&#x20A6; 500)
                                                </option>
                                                <option value="MBAS5">Airtel 5GB - 30days Validity (&#x20A6; 1200)
                                                </option>
                                                <option value="MBAS10">Airtel 10GB - 30days Validity (&#x20A6; 2400)
                                                </option>
                                                <option value="MBAS15">Airtel 15GB - 30days Validity (&#x20A6; 3500)
                                                </option>
                                                <option value="MBAS20">Airtel 20GB - 30days Validity (&#x20A6; 4900)
                                                </option>
                                            </select>
                                        </div>
                                        <span class="small" id="dataErroram"></span>
                                        <div class="input-group mb-3" id="dataEmailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::user())
                                            <input type="email" class="form-control" id="dataEmail" name="dataemail"
                                                value="{{Auth::user()->email}}" readonly="readonly">
                                            @else
                                            <input type="email" class="form-control" id="dataEmail" name="dataemail"
                                                placeholder="Enter Email">
                                            @endif
                                        </div>
                                        <span class="small" id="dataErrorem"></span>
                                        {{-- <div class="d-grid"><a class="btn btn-primary">Top Up</a></div> --}}
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary" id="extractAmount">Top Up</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                          ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Data end -->

                <!-- Cable Tv start -->
                <div class="tab-pane fade" id="cabletv" role="tabpanel" aria-labelledby="cabletv-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Cable TV Subscription</h2>
                                    <form id="recharge-bill" method="post">
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" required="">
                                                <option value="">Select Your Provider</option>
                                                <option>Dstv</option>
                                                <option>Gotv</option>
                                                <option>TSTV</option>
                                                <option>Startime</option>
                                            </select>
                                        </div>
                                        {{-- <div class="mb-3">
                                  <input type="text" class="form-control" data-bv-field="number" id="mobileNumber" required
                                    placeholder="Enter Mobile Number">
                                </div> --}}
                                        {{-- <div class="input-group mb-3"> <span class="input-group-text">$</span>
                                  <input class="form-control" id="amount" placeholder="Enter Amount" required type="text">
                                </div> --}}
                                        {{-- <div class="d-grid"><a class="btn btn-primary" href="recharge-order-summary.html">Subscribe</a></div> --}}
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                          ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Cable Tv End -->

                <!-- Electricity start -->
                <div class="tab-pane fade" id="electric" role="tabpanel" aria-labelledby="electric-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Electricity Subscription</h2>
                                    <form id="recharge-bill" method="post">
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" required="">
                                                <option value="">Select Your Operator</option>
                                                <option>PHED</option>
                                                <option>AEDC</option>
                                                <option>EEDC</option>
                                                <option>IBEDC</option>
                                                <option>JED</option>
                                                <option>KAEDCO</option>
                                                <option>KEDCO</option>
                                            </select>
                                        </div>
                                        {{-- <div class="mb-3">
                                  <input type="text" class="form-control" data-bv-field="number" id="mobileNumber" required
                                    placeholder="Meter Number">
                                </div>
                                <div class="mb-3">
                                  <input type="text" class="form-control" data-bv-field="number" id="mobileNumber" required
                                    placeholder="Enter Mobile Number">
                                </div>
                                <div class="input-group mb-3"> <span class="input-group-text">$</span>
                                  <input class="form-control" id="amount" placeholder="Enter Amount" required type="text">
                                </div>
                                <div class="d-grid"><a class="btn btn-primary" href="recharge-order-summary.html">Recharge</a></div> --}}
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                          ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Electricity end -->

                <!-- Pin start -->
                <div class="tab-pane fade" id="pin" role="tabpanel" aria-labelledby="pin-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Examinaton and School Pin</h2>
                                    <form id="recharge-bill" method="post">
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" required="">
                                                <option value="">Select Your Operator</option>
                                                <option>WAEC Result Check</option>
                                                <option>NECO Result Check</option>
                                                <option>NABTEB Result Check</option>
                                                <option>JAMB Regstration</option>
                                                <option>WAEC GCE Regitration</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" data-bv-field="number"
                                                id="mobileNumber" required placeholder="Enter Mobile Number">
                                        </div>
                                        <div class="input-group mb-3"> <span class="input-group-text">$</span>
                                            <input class="form-control" id="amount" placeholder="Enter Amount" required
                                                type="text">
                                        </div>
                                        <div class="d-grid"><a class="btn btn-primary"
                                                href="recharge-order-summary.html">Continue to
                                                Recharge</a></div>
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                          ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Pin end -->

                <!-- Bet start -->
                <div class="tab-pane fade" id="bet" role="tabpanel" aria-labelledby="bet-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Betting Top Up</h2>
                                    <form id="recharge-bill" method="post">
                                        <div class="mb-3">
                                            <input type="text" class="form-control" data-bv-field="number"
                                                id="mobileNumber" required placeholder="Enter Mobile Number">
                                        </div>
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" required="">
                                                <option value="">Select Your Operator</option>
                                                <option>MTN</option>
                                                <option>GLO</option>
                                                <option>9 Mobile</option>
                                                <option>Airtel</option>
                                            </select>
                                        </div>
                                        <div class="input-group mb-3"> <span class="input-group-text">$</span>
                                            <input class="form-control" id="amount" placeholder="Enter Amount" required
                                                type="text">
                                        </div>
                                        <div class="d-grid"><a class="btn btn-primary"
                                                href="recharge-order-summary.html">Continue to
                                                Recharge</a></div>
                                    </form>
                                </div>
                                <!-- Mobile Recharge end -->

                                <!-- Slideshow
                          ============================================= -->
                                <div class="col-lg-8 col-xxl-7">
                                    <div class="owl-carousel owl-theme slideshow single-slider"
                                        data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                        data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-1.jpg')}}" alt="banner 1" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/banner-2.jpg')}}" alt="banner 2" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Bet end -->
            </div>


            <!-- Partners
    ============================================= -->
            <div class="section">
                <div class="container">
                    <div class="owl-carousel owl-theme" data-autoplay="true" data-loop="true" data-margin="50"
                        data-items-xs="2" data-items-sm="3" data-items-md="4" data-items-lg="6">
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/mtn.png')}}" alt="MTN" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/9mobile.png')}}" alt="9 Mobile" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/airtel1.png')}}" alt="Airtel" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/glo.png')}}" alt="Glo" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/dstv.png')}}" alt="DSTV" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/gotv.png')}}" alt="GOTV" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/Startimes.png')}}" alt="Startimes" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/JED.png')}}" alt="JED" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/KAEDCO.png')}}" alt="KAEDCO" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/KEDCO.png')}}" alt="KEDCO" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/PHED.png')}}" alt="PHED" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/IKEDC.png')}}" alt="IKEDC" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/AEDC.png')}}" alt="AEDC" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/EEDC.png')}}" alt="EEDC" /></a></div>
                        <div class="item"><a href="#"><img class="img-fluid"
                                    src="{{URL('images/brands/operator/IBEDC.png')}}" alt="IBEDC" /></a></div>
                    </div>
                </div>
            </div>
            <!-- Partners end -->

        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        <footer id="footer">
            <section class="section py-2">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="fas fa-lock"></i> </div>
                                <h4 class="mt-3">Secure Payments</h4>
                                <p class="text-muted">Moving your card details to a much more secured place.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="fas fa-thumbs-up"></i> </div>
                                <h4 class="mt-3">Trust pay</h4>
                                <p class="text-muted">100% Payment Protection. Easy Return Policy.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="far fa-life-ring"></i> </div>
                                <h4 class="mt-3">24X7 Support</h4>
                                <p class="text-muted">We're here to help. Have a query and need help ? <a
                                        href="{{URL('/support')}}">Click
                                        here</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="container">
                <div class="footer-copyright">
                    <p class="copyright-text">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
        <!-- Footer end -->

    </div><!-- Document Wrapper end -->

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>


    <!-- Script -->
    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('js/theme.js')}}"></script>

    {{-- <script>
        $(document).ready(function () {
            // Airtime Top Up
            const operator = $('#operator').hide();
            const amount = $('#amount').hide();
            const email = $('#email').hide();
            const recharge = $('#recharge').hide();
            const mobileNumber = $('#mobileNumber');
            const errorNum = $('#errornum').hide();
            const errorAm = $('#erroram').hide();
            const errorem = $('#errorem').hide();
            const amountField = $('#amountField').hide();
            const emailField = $('#emailField').hide();
            const authUser = "{{Auth::user()}}";

            // // Data Yop Up
            const dataOperator = $('#dataOperator').hide();
            const dataAmount = $('#dataAmount').hide();
            const dataEmail = $('#dataEmail').hide();
            const dataTopup = $('#dataTopup').hide();
            const dataMobileNumber = $('#dataMobileNumber');
            const dataErrorNum = $('#dataErrornum').hide();
            // const dataErrorAm = $('#dataErroram').hide();
            const dataErrorem = $('#dataErrorem').hide();
            const dataEmailField = $('#dataEmailField').hide();
            const dataNetwork = $('#dataOperator').hide();

            mobileNumber.on('input', function () {
                enterPressed = false;
                const inputLength = $(this).val().length;

                if (inputLength < 11) {
                    errorNum.addClass('text-danger').html('11 digits are required').show();
                    operator.hide();
                    amount.hide();
                    errorAm.hide();
                    amountField.hide();
                    emailField.hide();
                    recharge.hide();
                } else if (inputLength > 11) {
                    errorNum.addClass('text-danger').html('11 digits are required').show();
                    operator.hide();
                    amount.hide();
                    errorAm.hide();
                } else if (inputLength === 11) {
                    if (authUser) {
                        errorNum.hide();
                        // recharge.show();
                        operator.show();
                    } else {
                        errorNum.hide();
                        operator.show();
                    }
                }
            });


            operator.on('change', function () {
                const selectedOperator = $(this).val();

                if (selectedOperator === 'mtn' || selectedOperator === 'glo' || selectedOperator ===
                    'etisalat' || selectedOperator === 'airtel') {
                    amount.show();
                    amountField.show();
                    emailField.hide();
                } else {
                    amount.hide();
                    recharge.hide();
                    amountField.hide();
                }
            });


            amount.on('input', function () {
                const inputAmount = $(this).val();
                const minimumAmount = 100;

                if (inputAmount < minimumAmount) {
                    errorAm.show().addClass('text-danger').html(
                        `Minimum amount is &#x20A6;${minimumAmount}`);
                    recharge.hide();
                } else if (authUser) {
                    emailField.show();
                    email.show();
                    errorAm.hide();
                    recharge.show();
                } else {
                    errorAm.hide();
                    emailField.show();
                    email.show();
                    // recharge.show();

                }
            });

            email.on('input', function () {
                const inputEmail = $(this).val();
                const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                if (!filter.test(inputEmail)) {
                    errorem.show().addClass('text-danger').html('Enter a valid email');
                    recharge.hide();
                } else {
                    errorem.hide();
                    recharge.show();
                }
            });

            // Data Top Up

            dataMobileNumber.on('input', function () {
                // alert('hello');
                const dataInputNumber = $(this).val().length;
                const dataMinimumNumber = 11;

                if (dataInputNumber !== dataMinimumNumber) {
                    dataErrorNum.show().addClass('text-danger').html(
                        `${dataMinimumNumber} digits are required`);
                    dataNetwork.hide();
                } else {
                    dataErrorNum.hide();
                    dataNetwork.show();
                }
            });

            $('.brand-image').click(function () {
                // Set opacity of clicked image to 1
                $(this).fadeTo('fast', 1);

                // Fade out all images except the clicked one
                $('.brand-image').not(this).fadeTo('fast', 0.5);

                // Hide all data plan selects
                $('#9MobileData, #MTNData, #GLOData, #AirtelData').hide();

                // Hide dataTopup
                $('#dataTopup').hide();

                // Show option concerning the clicked image
                var option = $(this).data('option');
                if (option === "9 Mobile") {
                    $('#9MobileData').show();
                } else if (option === "MTN") {
                    $('#MTNData').show();
                } else if (option === "Glo") {
                    $('#GLOData').show();
                } else if (option === "Airtel") {
                    $('#AirtelData').show();
                }
            });

            // Show dataTopup when a network with value is selected
            $('select[name="datanetwork"]').change(function () {
                var selectedValue = $(this).val();
                if (selectedValue !== '') {
                    // $('#dataTopup').show();
                    dataEmailField.show();
                    dataEmail.show();
                } else {
                    dataEmailField.hide();
                    dataEmail.hide();

                    // $('#dataTopup').hide();
                }
            });

            if (!authUser) {
                dataEmail.on('input', function () {
                    const dataInputEmail = $(this).val();
                    const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                    if (!filter.test(dataInputEmail)) {
                        dataErrorem.show().addClass('text-danger').html('Enter a valid email');
                        dataTopup.hide();
                    } else {
                        dataErrorem.hide();
                        dataTopup.show();
                    }
                });
            } else {
                dataTopup.show();
            }

            // Pass the URL when an operator is clicked
    var url = "{{ route('data-pay', ['number' => ':number', 'network' => ':network', 'amount' => ':amount', 'email' => ':email']) }}";
    var number = $('#dataMobileNumber').val();
    var network = option;
    var amount = $('#'+option+'Data').find('select[name="datanetwork"]').val();
    var email = $('#dataEmail').val();
    url = url.replace(':number', number).replace(':network', network).replace(':amount', amount).replace(':email', email);
    
    $('#dataTopup').attr('href', url).show();
        });
    </script> --}}

    <script>
        $(document).ready(function () {
    // Airtime Top Up
    const operator = $('#operator').hide();
    const amount = $('#amount').hide();
    const email = $('#email').hide();
    const recharge = $('#recharge').hide();
    const mobileNumber = $('#mobileNumber');
    const errorNum = $('#errornum').hide();
    const errorAm = $('#erroram').hide();
    const errorem = $('#errorem').hide();
    const amountField = $('#amountField').hide();
    const emailField = $('#emailField').hide();
    const authUser = "{{Auth::user()}}";

    // Data Yop Up
    const dataOperator = $('#dataOperator').hide();
    const dataAmount = $('#dataAmount').hide();
    const dataEmail = $('#dataEmail').hide();
    const dataTopup = $('#dataTopup').hide();
    const dataMobileNumber = $('#dataMobileNumber');
    const dataErrorNum = $('#dataErrornum').hide();
    const dataErrorem = $('#dataErrorem').hide();
    const dataEmailField = $('#dataEmailField').hide();
    const dataNetwork = $('#dataOperator').hide();

    mobileNumber.on('input', function () {
        enterPressed = false;
        const inputLength = $(this).val().length;

        if (inputLength < 11) {
            errorNum.addClass('text-danger').html('11 digits are required').show();
            operator.hide();
            amount.hide();
            errorAm.hide();
            amountField.hide();
            emailField.hide();
            recharge.hide();
        } else if (inputLength > 11) {
            errorNum.addClass('text-danger').html('11 digits are required').show();
            operator.hide();
            amount.hide();
            errorAm.hide();
        } else if (inputLength === 11) {
            if (authUser) {
                errorNum.hide();
                operator.show();
            } else {
                errorNum.hide();
                operator.show();
            }
        }
    });


    operator.on('change', function () {
        const selectedOperator = $(this).val();

        if (selectedOperator === 'mtn' || selectedOperator === 'glo' || selectedOperator ===
            'etisalat' || selectedOperator === 'airtel') {
            amount.show();
            amountField.show();
            emailField.hide();
        } else {
            amount.hide();
            recharge.hide();
            amountField.hide();
        }
    });


    amount.on('input', function () {
        const inputAmount = $(this).val();
        const minimumAmount = 100;

        if (inputAmount < minimumAmount) {
            errorAm.show().addClass('text-danger').html(
                `Minimum amount is &#x20A6;${minimumAmount}`);
            recharge.hide();
        } else if (authUser) {
            emailField.show();
            email.show();
            errorAm.hide();
            recharge.show();
        } else {
            errorAm.hide();
            emailField.show();
            email.show();
        }
    });

    email.on('input', function () {
        const inputEmail = $(this).val();
        const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

        if (!filter.test(inputEmail)) {
            errorem.show().addClass('text-danger').html('Enter a valid email');
            recharge.hide();
        } else {
            errorem.hide();
            recharge.show();
        }
    });

    // Data Top Up

    dataMobileNumber.on('input', function () {
        const dataInputNumber = $(this).val().length;
        const dataMinimumNumber = 11;

        if (dataInputNumber !== dataMinimumNumber) {
            dataErrorNum.show().addClass('text-danger').html(
                `${dataMinimumNumber} digits are required`);
            dataNetwork.hide();
        } else {
            dataErrorNum.hide();
            dataNetwork.show();
        }
    });

    $('.brand-image').click(function () {
        $(this).fadeTo('fast', 1);
        $('.brand-image').not(this).fadeTo('fast', 0.5);
        $('#9MobileData, #MTNData, #GLOData, #AirtelData').hide();
        $('#dataTopup').hide();
        var option = $(this).data('option');

        if (option === "9 Mobile") {
            $('#9MobileData').show();
        } else if (option === "MTN") {
            $('#MTNData').show();
        } else if (option === "Glo") {
            $('#GLOData').show();
        } else if (option === "Airtel") {
            $('#AirtelData').show();
        }
    });

    // Show dataTopup when a network with value is selected
    $('select[name="datanetwork"]').change(function () {
        var selectedValue = $(this).val();
        if (selectedValue !== '') {
            dataEmailField.show();
            dataEmail.show();
        } else {
            dataEmailField.hide();
            dataEmail.hide();
        }
    });

    if (!authUser) {
        dataEmail.on('input', function () {
            const dataInputEmail = $(this).val();
            const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            if (!filter.test(dataInputEmail)) {
                dataErrorem.show().addClass('text-danger').html('Enter a valid email');
                dataTopup.hide();
            } else {
                dataErrorem.hide();
                dataTopup.show();
            }
        });
    } else {
        dataTopup.show();
    }

    $('#extractAmount').click(function () {
            // Get the selected data plan's amount
            var selectedAmount = $('select[name="datanetwork"]').find(':selected').text();
            // Extract the amount from the string
            var amount = selectedAmount.match(/(\d+)/)[0];
            // Set the extracted amount to the hidden input field
            $('#dataAmount').val(amount);
            // Submit the form
            $('#dataForm').submit();
        });
});

    </script>

</body>

</html>