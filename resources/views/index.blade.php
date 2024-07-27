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
                    <ul class="nav nav-tabs border-bottom justify-content-center style-3" id="myTab" role="tablist">
                        <li class="nav-item"> <a class="nav-link" id="airtime-tab" data-bs-toggle="tab" href="#airtime"
                                role="tab" aria-controls="airtime" aria-selected="true"><span><i
                                        class="fas fa-mobile-alt"></i></span> Airtime</a> </li>
                        <li class="nav-item"> <a class="nav-link active" id="data-tab" data-bs-toggle="tab" href="#data"
                                role="tab" aria-controls="data" aria-selected="false"><span><i
                                        class="fab fa-internet-explorer position-relative"><span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success"
                                            style="font-size: 9px">Often</span></i></span> Data </a></li>
                        {{-- <li class="nav-item"> <a class="nav-link" id="crypto-tab" data-bs-toggle="tab" href="#crypto"
                                role="tab" aria-controls="crypto" aria-selected="false"><span><i
                                        class="fab fa-btc"></i></span> C2C</a> </li> --}}
                        <li class="nav-item"> <a class="nav-link" id="electric-tab" data-bs-toggle="tab"
                                href="#electric" role="tab" aria-controls="electric" aria-selected="false"><span><i
                                        class="fas fa-lightbulb position-relative"><span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
                                        style="font-size: 9px">New</span></i></span> Electricity</a> </li>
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
                                                @foreach($airtimeprice as $airtimeprices)
                                                <option value="{{ $airtimeprices->service_id}}">{{ $airtimeprices->network }}</option>
                                                @endforeach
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
                                                src="{{URL('images/slider/airtime.jpg')}}" alt="Airtime" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/bot.jpg')}}" alt="Bot" /></div>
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
                                            <select class="form-select datanetwork-select" name="datanetwork">
                                                <option value="" selected disabled>9 Mobile Data Plan</option>
                                                @foreach($dataprice as $dataprices)
                                                @if($dataprices->network == '9 Mobile')
                                                <option value="{{ $dataprices->productCode }}">
                                                    {{ $dataprices->network }} {{ $dataprices->datasize }} - 
                                                    {{ $dataprices->validity }} (&#x20A6; 
                                                    @if(Auth::check() && Auth::user()->role == 007)
                                                        {{ $dataprices->agentPrice }}
                                                    @else
                                                        {{ $dataprices->price }}
                                                    @endif
                                                    )
                                                </option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3" id="MTNData" style="display: none;">
                                            <select class="form-select datanetwork-select" name="datanetwork">
                                                <option value="" selected disabled>MTN Data Plan</option>
                                                @foreach($dataprice as $dataprices)
                                                    @if($dataprices->network == 'MTN')
                                                        <option value="{{ $dataprices->productCode }}">
                                                            {{ $dataprices->network }} {{ $dataprices->datasize }} - 
                                                            {{ $dataprices->validity }} (&#x20A6; 
                                                            @if(Auth::check() && Auth::user()->role == 007)
                                                                {{ $dataprices->agentPrice }}
                                                            @else
                                                                {{ $dataprices->price }}
                                                            @endif
                                                            )
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <input class="form-control" id="dataAmount" name="dataamount" type="hidden"
                                            value="">
                                        <div class="mb-3" id="GLOData" style="display: none;">
                                            <select class="form-select datanetwork-select" name="datanetwork">
                                                <option value="" selected disabled>GLO Data Plan</option>
                                                @foreach($dataprice as $dataprices)
                                                @if($dataprices->network == 'GLO')
                                                <option value="{{ $dataprices->productCode }}">
                                                    {{ $dataprices->network }} {{ $dataprices->datasize }} - 
                                                    {{ $dataprices->validity }} (&#x20A6; 
                                                    @if(Auth::check() && Auth::user()->role == 007)
                                                        {{ $dataprices->agentPrice }}
                                                    @else
                                                        {{ $dataprices->price }}
                                                    @endif
                                                    )
                                                </option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3" id="AirtelData" style="display: none;">
                                            <select class="form-select datanetwork-select" name="datanetwork">
                                                <option value="" selected disabled>Airtel Data Plan</option>
                                                @foreach($dataprice as $dataprices)
                                                @if($dataprices->network == 'Airtel')
                                                <option value="{{ $dataprices->productCode }}">
                                                    {{ $dataprices->network }} {{ $dataprices->datasize }} - 
                                                    {{ $dataprices->validity }} (&#x20A6; 
                                                    @if(Auth::check() && Auth::user()->role == 007)
                                                        {{ $dataprices->agentPrice }}
                                                    @else
                                                        {{ $dataprices->price }}
                                                    @endif
                                                    )
                                                </option>
                                                @endif
                                                @endforeach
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
                                            <button type="submit" class="btn btn-primary" id="dataTopup">Top Up</button>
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
                                                src="{{URL('images/slider/mtn.jpg')}}" alt="MTN Banner" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/9mobile.jpg')}}" alt="9 Mobile Banner" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/glo.jpg')}}" alt="GLO Banner" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/airtel.jpg')}}" alt="Airtel Banner" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Data end -->

                <!-- Cable Tv start -->
                {{-- <div class="tab-pane fade" id="crypto" role="tabpanel" aria-labelledby="crypto-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Crypto to Cash
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <h2 class="text-4 mb-3">Crypto to Cash</h2>
                                    <div class="input-group mb-3"> <span class="input-group-text"><i class='fab fa-btc'></i></span>
                                        <input class="form-control" readonly value="6650266032ddbe5a276216f8">
                                        <span class="input-group-text"><a href="#" data-bs-target="#view-plans" data-bs-toggle="modal"><i class="fa fa-qrcode"></i></a></span>
                                    </div>
                                    <div class="input-group mb-3"> <span class="input-group-text"><i class='fab fa-ethereum'></i></span>
                                        <input class="form-control" readonly value="6650266032ddbe5a276216f8">
                                        <span class="input-group-text"><a href="#" data-bs-target="#view-plans" data-bs-toggle="modal"><i class="fa fa-qrcode"></i></a></span>
                                    </div>
                                    <div class="input-group mb-3"> <span class="input-group-text"><img src="{{URL('images/usdt.svg')}}" alt="" width="15px"></span>
                                        <input class="form-control" readonly value="6650266032ddbe5a276216f8">
                                        <span class="input-group-text"><a href="#" data-bs-target="#view-plans" data-bs-toggle="modal"><i class="fa fa-qrcode"></i></a></span>
                                    </div>
                                    <div class="input-group mb-3"> <span class="input-group-text"><img src="{{URL('images/bnb.svg')}}" alt="" width="15px"></span>
                                        <input class="form-control" readonly value="6650266032ddbe5a276216f8">
                                        <span class="input-group-text"><a href="#" data-bs-target="#view-plans" data-bs-toggle="modal"><i class="fa fa-qrcode"></i></a></span>
                                    </div>
                                </div>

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
                </div> --}}
                <!-- Cable Tv End -->
                <!-- Cable Tv start -->
                {{-- <div class="tab-pane fade" id="cabletv" role="tabpanel" aria-labelledby="cabletv-tab">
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
                                        <div class="mb-3">
                                  <input type="text" class="form-control" data-bv-field="number" id="mobileNumber" required
                                    placeholder="Enter Mobile Number">
                                </div>
                                        <div class="input-group mb-3"> <span class="input-group-text">$</span>
                                  <input class="form-control" id="amount" placeholder="Enter Amount" required type="text">
                                </div>
                                        <div class="d-grid"><a class="btn btn-primary" href="recharge-order-summary.html">Subscribe</a></div>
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
                </div> --}}
                <!-- Cable Tv End -->

                <!-- Electricity start -->
                <div class="tab-pane fade" id="electric" role="tabpanel" aria-labelledby="electric-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Mobile Recharge
                          ============================================= -->
                                <div class="col-lg-4 col-xxl-5">
                                    <div class="row">
                                        @if (Auth::check())
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Electricity Top Up</h2>
                                        </div>
                                        <div class="col-6 col-md-6 text-end">
                                            <p class="text-2 text-info">Wallet:
                                                @currency(Auth::user()->wallet->current_balance)</p>
                                        </div>
                                        @else
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Electricity Top Up</h2>
                                        </div>
                                        @endif
                                    </div>
                                    <form id="recharge-bill" method="GET" action="{{Route('electricity')}}">
                                        <div class="mb-3">
                                            <select class="form-select" id="electricselect" name="electricselect">
                                                <option value="" selected disabled>Select Your Operator</option>
                                                @foreach($electric as $electrics)
                                                    <option value="{{ $electrics->service_id }}">{{ $electrics->provider }} ({{ $electrics->region }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-1">
                                            <input type="text" class="form-control" data-bv-field="number" id="meterNumber" name="meterNumber" placeholder="Meter Number">
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center text-primary mt-3" id="meterLoading">
                                            <div class="spinner-grow" role="status" aria-hidden="true" style="margin-right: 20px" id=""></div>
                                            <strong>Loading...</strong>
                                        </div>
                                        <input type="hidden" name="meterid" id="meterid">
                                        <div class="mb-3 text-center mt-1">
                                            <span id="meterName"></span>
                                        </div>
                                        <span class="small" id="meterErrornum"></span>
                                        <div class="input-group mb-3" id="electricamountField">
                                            <span class="input-group-text">&#x20A6;</span>
                                            <input class="form-control" id="electricamount" name="electricamount"
                                                placeholder="Enter Amount" type="text">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                        <div class="mb-3" id="meterMobileNumberField">
                                            <input type="text" class="form-control" id="meterMobileNumber" name="meterMobileNumber" placeholder="080xxxxxxxx">
                                            <span class="small" id="meternumErrornum"></span>
                                        </div>
                                        <span class="small" id="electricError"></span>
                                        <div class="input-group mb-3" id="electricEmailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::user())
                                            <input type="email" class="form-control" id="electricEmail" name="electricemail"
                                                value="{{Auth::user()->email}}" readonly="readonly">
                                            @else
                                            <input type="email" class="form-control" id="electricEmail" name="electricemail"
                                                placeholder="Enter Email">
                                            @endif
                                        </div>
                                        <span class="small" id="electricErrorem"></span>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary" id="electricTopup">Top Up</button>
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
                                                src="{{URL('images/slider/electric.jpg')}}" alt="Electricity Banner" /></div>
                                        <div class="item"><img class="img-fluid"
                                                src="{{URL('images/slider/electric1.jpg')}}" alt="Electricity Banner" /></div>
                                    </div>
                                </div>
                                <!-- Slideshow end -->

                            </div>
                        </div>
                    </section>
                </div>
                <!-- Electricity end -->

                <!-- Pin start -->
                {{-- <div class="tab-pane fade" id="pin" role="tabpanel" aria-labelledby="pin-tab">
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
                </div> --}}
                <!-- Pin end -->

                <!-- Bet start -->
                {{-- <div class="tab-pane fade" id="bet" role="tabpanel" aria-labelledby="bet-tab">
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
                </div> --}}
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
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/dstv.png')}}" alt="DSTV" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/gotv.png')}}" alt="GOTV" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/Startimes.png')}}" alt="Startimes" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/JED.png')}}" alt="JED" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/KAEDCO.png')}}" alt="KAEDCO" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/KEDCO.png')}}" alt="KEDCO" /></a></div> --}}
                        <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/PHED.png')}}" alt="PHED" /></a></div>
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/IKEDC.png')}}" alt="IKEDC" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/AEDC.png')}}" alt="AEDC" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/EEDC.png')}}" alt="EEDC" /></a></div> --}}
                        {{-- <div class="item"><a href="#"><img class="img-fluid" src="{{URL('images/brands/operator/IBEDC.png')}}" alt="IBEDC" /></a></div> --}}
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

                <!-- Modal Dialog - View Plans
============================================= -->
<div id="view-plans" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Bitcoin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body row text-center">
            <div class="col-md-12">
                <h6>Scan QR Code</h6> 
                <img src="{{URL('images/qr.png')}}" width="250" alt="">  
            </div>
            <div class="col-md-9 mt-3 mx-auto">
                <h6 class="mb-4">Bitcoin Address</h6>
                <div class="d-flex justify-content-center">
                    <input id="referral_link_input" type="text" class="form-control me-3 flex-grow-1" readonly  name="search" value="6650266032ddbe5a276216f8"/>
                    <button id="referral_link_copy_btn" class="btn btn-primary " data-clipboard-target="#referral_link_input" ><i class="fas fa-clipboard"></i></button>
                </div>
            </div>
        </div>
        
    </div>
  </div>
  <!-- Modal Dialog - View Plans end --> 


    <!-- Script -->
    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('js/theme.js')}}"></script>

    <script>
        $(document).ready(function () {
            let enterPressed = false;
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
            var authenticated = {{ auth()->check() ? 'true' : 'false' }};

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

            // Electricity
            const electric = $('#electricselect');
            const meterNumberField = $('#meterNumber').parent().hide();
            const meterNumber = $('#meterNumber').hide();
            const meterName = $('#meterName').hide();
            const meterErrornum = $('#meterErrornum').hide();
            const meterLoading = $('#meterLoading').removeClass('d-flex').hide();
            const electricEmailField = $('#electricEmailField').hide();
            const electricEmail = $('#electricEmail').hide();
            const electricamountField = $('#electricamountField').hide();
            const electricamount = $('#electricamount').hide();
            const electricError = $('#electricError').hide();
            const electricErrorem = $('#electricErrorem').hide();
            const electricTopup = $('#electricTopup').hide();
            const meterid = $('#meterid');
            const meterMobileNumberField = $('#meterMobileNumberField').hide();
            const meterMobileNumber = $('#meterMobileNumber').hide();
            const meternumErrornum = $('#meternumErrornum').hide();


            electric.on('change', function () {
                const selectedelectric = $(this).val();
                if (selectedelectric !== "" && selectedelectric !== null) {
                    meterNumberField.show();
                    meterNumber.show();
                } else {
                    meterNumber.hide();
                    meterNumberField.hide();
                }

                // Clear previous meter number value and error
                meterNumber.val('');
                meterErrornum.hide();
                meterName.hide();
            });


            meterNumber.on('input', function () {  // Changed to 'input' event
                const input = $(this).val();
                if (!/^\d*$/.test(input)) {
                    meterErrornum.addClass('text-danger').html('Only numbers are allowed').show();
                } else {
                    meterErrornum.hide();
                }

                // Fetch details when the meter number input changes
                const serviceId = electric.val();
                const meternumber = $(this).val();

                if (serviceId && meternumber && /^\d*$/.test(meternumber)) {
                    fetchElectricityDetail(serviceId, meternumber);
                } else {
                    meterName.hide();
                    meterErrornum.addClass('text-danger').html('Please enter a valid meter number').show();
                    electricamountField.hide();
                    electricamount.hide();

                }
            });


            function fetchElectricityDetail(serviceId, meternumber) {
                meterLoading.addClass('d-flex');
                meterName.hide();
                $.ajax({
                    url: '/electvent',  // Ensure this endpoint is correct
                    type: 'GET',
                    data: {
                        service_id: serviceId,
                        meternumber: meternumber,
                        _token: '{{ csrf_token() }}'  // Ensure CSRF token is included
                    },
                    success: function(response) {
                        meterLoading.removeClass('d-flex').hide();
                        if (response.success) {
                            if (response.data.details) {
                                const customerDetails = response.data.details.customerDetails;
                                const customerName = extractCustomerName(customerDetails);
                                if (customerName) {
                                    meterName.html(customerName).addClass('text-success').show();
                                    meterid.val(customerName);
                                    electricamountField.show();
                                    electricamount.show();
                                } else {
                                    meterName.html('Customer details not found, please recheck meter number').addClass('text-danger').show();
                                    electricamountField.hide();
                                    electricamount.hide();
                                }
                            } else {
                                meterName.html('Customer details not found, please recheck meter number').addClass('text-danger').show();
                                electricamountField.hide();
                                electricamount.hide();
                            }
                        } else if (response.failure) {
                            meterName.html('Invalid meter number or Service Provider').addClass('text-danger').show();
                            electricamountField.hide();
                            electricamount.hide();
                    } else {
                            meterName.html('Invalid meter number or Service Provider').addClass('text-danger').show();
                            electricamountField.hide();
                            electricamount.hide();
                        }
                    },
                    error: function() {
                        meterLoading.removeClass('d-flex').hide();
                        meterName.html('An error occurred while fetching details').addClass('text-danger').show();
                    }
                });
            }

            function extractCustomerName(details) {
                if (!details) {
                    return null;
                }
                const match = details.match(/CUSTOMER Name: ([^|]+)/);
                return match ? match[1].trim() : 'Customer name not found';
            }

            electricamount.on('input', function () {
                const input = $(this).val();
                if (!/^\d*$/.test(input)) {
                    electricError.addClass('text-danger').html('Only numbers are allowed').show();
                } else if(input < 99) {
                    electricError.addClass('text-danger').html('Amount should be greater than ' + '&#x20A6;' + input ).show();
                    meterMobileNumber.hide();
                    meterMobileNumberField.hide(); 
                } else {
                    electricError.hide();
                    meterMobileNumber.show();
                    meterMobileNumberField.show();
                }
            })

            meterMobileNumber.on('input', function () {
                const input = $(this).val();
                const inputLength = input.length;
                if (!/^\d*$/.test(input)) {
                    meternumErrornum.addClass('text-danger').html('Only numbers are allowed').show();
                } else if(inputLength < 11 || inputLength > 11) {
                    meternumErrornum.addClass('text-danger').html('11 digits are required').show();
                } else if(authUser && authUser !== 'null') {
                    meternumErrornum.hide();
                    electricTopup.show();
                    electricEmailField.show();
                    electricEmail.show();
                } else {
                    meternumErrornum.hide();
                    electricEmailField.show();
                    electricEmail.show();
                }
            })

            electricEmail.on('input', function () {
                const input = $(this).val();
                if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(input)) {
                    electricErrorem.addClass('text-danger').html('Please enter a valid email address').show();
                    electricTopup.hide(); 
                } else {
                    electricErrorem.hide();
                    electricTopup.show();
                }
            })

            
            // Airtime Recharge
            mobileNumber.on('input', function () {
                enterPressed = false;

                const input = $(this).val();
                const inputLength = input.length;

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

                if (selectedOperator !== "" && selectedOperator !== null) {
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
                    dataTopup.show();
                } else {
                    dataEmailField.hide();
                    dataEmail.hide();
                }
            });

            // if (!authUser) {
            //     dataEmail.on('input', function () {
            //         const dataInputEmail = $(this).val();
            //         const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            //         if (!filter.test(dataInputEmail)) {
            //             dataErrorem.show().addClass('text-danger').html('Enter a valid email');
            //             dataTopup.hide();
            //         } else {
            //             dataErrorem.hide();
            //             dataTopup.show();
            //         }
            //     });
            // } else {
            //     dataTopup.show();
            // }

            

            dataEmail.on('input', function() {
        var dataInputEmail = $(this).val();
        var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

        if (!filter.test(dataInputEmail)) {
            dataErrorem.show().addClass('text-danger').html('Enter a valid email');
            dataTopup.hide();
        } else {
            dataErrorem.hide();
            dataTopup.show();
        }
    });

    if (authenticated) {
        dataTopup.show();
    }

            $('.datanetwork-select').change(function () {
                var productCode = $(this).val();

                // Make AJAX request to fetch price
                $.ajax({
                    url: '/price', // Update the URL to match your route
                    type: 'GET', // Change to GET method
                    data: {
                        productCode: productCode
                    },
                    success: function (response) {
                        // Check if the product code from the response matches the chosen one
                        if (response.productCode === productCode) {
                            $('#dataAmount').val(response.price);
                        } else {
                            console.error('Received price does not match the selected product code.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching price:', error);
                    }
                });
            });

        });

    </script>

</body>

</html>