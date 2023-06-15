<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="images/favicon.png" rel="icon" />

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
                            <a href="{{ URL('/')}}"><img src="images/logo.png" alt="Tellar" width="120" /></a>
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
                                    <li><a href="{{URL('/faq')}}">FAQs</a></li>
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
                        <li class="nav-item"> <a class="nav-link active" id="airtime-tab" data-bs-toggle="tab"
                                href="#airtime" role="tab" aria-controls="airtime" aria-selected="true"><span><i
                                        class="fas fa-mobile-alt"></i></span> Airtime</a> </li>
                        {{-- <li class="nav-item"> <a class="nav-link" id="data-tab" data-bs-toggle="tab" href="#data"
                                role="tab" aria-controls="data" aria-selected="false"><span><i
                                        class="fab fa-internet-explorer position-relative"><span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                            style="font-size: 9px">New</span></i></span> Data </a></li> --}}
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
                <div class="tab-pane fade show active" id="airtime" role="tabpanel" aria-labelledby="airtime-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                  ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Airtime Recharge</h2>
                                    <form id="recharge-bill" method="GET" action="{{route('recharge-airtime')}}">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" class="form-control" data-bv-field="number"
                                                id="mobileNumber" name="number" placeholder="Enter Mobile Number">
                                                <span class="small" id="errornum"></span>
                                        </div>
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" name="network">
                                                <option value="" selected disabled>Select Your Operator</option>
                                                <option value="MTN">MTN</option>
                                                <option value="GLO">GLO</option>
                                                <option value="9 Mobile">9 Mobile</option>
                                                <option value="Airtel">Airtel</option>
                                            </select>
                                        </div>
                                        <div class="input-group mb-3" id="amountField"> 
                                            <span class="input-group-text">&#x20A6;</span>
                                            <input class="form-control" id="amount" name="amount" placeholder="Enter Amount" type="text">
                                        </div>
                                        <span class="small" id="erroram"></span>
                                        <div class="d-grid">
                                            {{-- <a class="btn btn-primary" id="recharge" href="{{URL('recharge-airtime')}}">Recharge Now</a> --}}
                                            {{-- <input type="submit" value="Recharge Now" id="recharge" class="btn btn-primary"> --}}
                                            <button type="submit" class="btn btn-primary" id="recharge">Recharge Now</button>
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
                <div class="tab-pane fade" id="data" role="tabpanel" aria-labelledby="data-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Data Subscription</h2>
                                    <form id="recharge-bill" method="post">
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" required="">
                                                <option value="">Select Your Operator</option>
                                                <option>MTN</option>
                                                <option>GLO</option>
                                                <option>9 Mobile</option>
                                                <option>Airtel</option>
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
                    <ul class="nav nav-tabs justify-content-xl-center" id="myPartners" role="tablist">
                        <li class="nav-item"> <a class="nav-link active" id="operator-one-tab" data-bs-toggle="tab"
                                href="#operator-one" role="tab" aria-controls="operator-one"
                                aria-selected="true">Airtime &amp;
                                Data</a> </li>
                        <li class="nav-item"> <a class="nav-link" id="operator-two-tab" data-bs-toggle="tab"
                                href="#operator-two" role="tab" aria-controls="operator-two" aria-selected="false">Cable
                                TV</a> </li>
                        <li class="nav-item"> <a class="nav-link" id="operator-three-tab" data-bs-toggle="tab"
                                href="#operator-three" role="tab" aria-controls="operator-three"
                                aria-selected="false">Electricity</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-4" id="myPartnersContent">
                        <div class="tab-pane fade active show" id="operator-one" role="tabpanel"
                            aria-labelledby="operator-one-tab">
                            <div class="brands-grid">
                                <div class="row">
                                    <div class="col-4 col-sm-3 col-md-2 col-lg text-center"><img width="180"
                                            class="img-fluid border rounded-circle"
                                            src="{{URL('images/brands/operator/mtncom.svg')}}" alt="Brands">
                                    </div>
                                    <div class="col-4 col-sm-3 col-md-2 col-lg text-center"><img class="img-fluid"
                                            src="{{URL('images/brands/operator/9mobile.png')}}" alt="Brands">
                                    </div>
                                    <div class="col-4 col-sm-3 col-md-2 col-lg text-center"><img
                                            class="img-fluid border rounded-circle"
                                            src="{{URL('images/brands/operator/airtel.png')}}" alt="Brands"></div>
                                    <div class="col-4 col-sm-3 col-md-2 col-lg text-center"><img width="100"
                                            class="img-fluid border rounded-circle"
                                            src="{{URL('images/brands/operator/glo.png')}}" alt="Brands"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="operator-two" role="tabpanel" aria-labelledby="operator-two-tab">
                            <div class="brands-grid">
                                <div class="row">
                                    <div class="col-4 col-sm-2 col-lg text-center"><img class="img-fluid w-50"
                                            src="{{URL('images/brands/operator/dstv.png')}}" alt="Brands"></div>
                                    <div class="col-4 col-sm-2 col-lg text-center"><img class="img-fluid w-75"
                                            src="{{URL('images/brands/operator/gotv.png')}}" alt="Brands"></div>
                                    <div class="col-4 col-sm-2 col-lg text-center"><img class="img-fluid w-75"
                                            src="{{URL('images/brands/operator/Startimes.png')}}" alt="Brands"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="operator-three" role="tabpanel"
                            aria-labelledby="operator-three-tab">
                            <div class="owl-carousel owl-theme" data-autoplay="true" data-loop="true" data-margin="20"
                                data-items-xs="2" data-items-sm="3" data-items-md="4" data-items-lg="6">
                                <div class="item"><img class="img-fluid mt-5"
                                        src="{{URL('images/brands/operator/PHED.png')}}" alt="PHED" /></div>
                                <div class="item"><img class="img-fluid w-100 p-3 mt-0"
                                        src="{{URL('images/brands/operator/IKEDC.png')}}" alt="IKEDC" />
                                </div>
                                <div class="item"><img class="img-fluid mt-5"
                                        src="{{URL('images/brands/operator/AEDC.png')}}" alt="AEDC" /></div>
                                <div class="item"><img class="img-fluid w-100 p-3"
                                        src="{{URL('images/brands/operator/EEDC.png')}}" alt="EEDC" />
                                </div>
                                <div class="item"><img class="img-fluid mt-5"
                                        src="{{URL('images/brands/operator/IBEDC.png')}}" alt="IBEDC" />
                                </div>
                                <div class="item"><img class="img-fluid mt-3"
                                        src="{{URL('images/brands/operator/JED.png')}}" alt="JED" /></div>
                                <div class="item"><img class="img-fluid mt-5"
                                        src="{{URL('images/brands/operator/KAEDCO.png')}}" alt="KAEDCO" />
                                </div>
                                <div class="item"><img class="img-fluid mt-5"
                                        src="{{URL('images/brands/operator/KEDCO.png')}}" alt="KEDCO" />
                                </div>
                            </div>
                        </div>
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

    <script>
        $(document).ready(function () {
            const operator = $('#operator').hide();
            const amount = $('#amount').hide();
            const recharge = $('#recharge').hide();
            const mobileNumber = $('#mobileNumber');
            const errorNum = $('#errornum').hide();
            const errorAm = $('#erroram').hide();
            const amountField = $('#amountField').hide();
            
            mobileNumber.on('input', function() {
                const inputLength = $(this).val().length;

                if (inputLength < 11) {
                    errorNum.addClass('text-danger').html('11 digits are required').show();
                    operator.hide();
                    amount.hide();
                    errorAm.hide();
                    amountField.hide();
                    recharge.hide();
                } else if (inputLength > 11) {
                    errorNum.addClass('text-danger').html('11 digits are required').show();
                    operator.hide();
                    amount.hide();
                    errorAm.hide();
                } else if (inputLength === 11) {
                    errorNum.hide();
                    operator.show();
                }
            });


            operator.on('change', function() {
                const selectedOperator = $(this).val();

                if (selectedOperator === 'MTN' || selectedOperator === 'GLO' || selectedOperator === '9 Mobile' || selectedOperator === 'Airtel') {
                    amount.show();
                    amountField.show();
                } else {
                    amount.hide();
                    recharge.hide();
                    amountField.hide();
                }
            });


            amount.on('input', function() {
                const inputAmount = $(this).val();
                const minimumAmount = 100;

                if (inputAmount < minimumAmount) {
                    errorAm.show().addClass('text-danger').html(`Minimum amount is &#x20A6;${minimumAmount}`);
                    recharge.hide();
                } else {
                    errorAm.hide();
                    recharge.show();

                } 
            });
        });
    </script>

</body>

</html>