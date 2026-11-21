<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />

    <title>Tellar - Recharge &amp; Bill Payment</title>
    <meta name="description" content="Tellar - Recharge &amp; Bill Payment">
    <meta name="keywords" content="Tellar, buy airtime online, data top-up, pay electricity bills, mobile recharge Nigeria, fast airtime recharge, cheap data bundles, MTN data, Glo data, Airtel data, 9mobile data, WhatsApp airtime recharge, Telegram bill payment, online wallet payments, prepaid meter recharge, PHCN bill payment, instant mobile top-up, Nigeria airtime and data service">
    <meta name="author" content="intellitech.ng">

    <!-- Web Fonts
============================================= -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.carousel.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />

    <style>
        .brand-image {
            transition: opacity 0.3s ease-in-out;
            cursor: pointer;
        }

        .supported-services-carousel .item img {
            max-width: 100px;
            max-height: 100px;
            margin: auto;
            object-fit: contain;
            transition: transform 0.3s ease-in-out;
        }

        .supported-services-carousel .item:hover img {
            transform: scale(1.1);
        }

        /* Hover lift only for the WhatsApp / Telegram buttons (it used to apply to every .btn on the page) */
        .social-btn {
            color: #fff;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .social-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
        }
        .social-whatsapp { background-color: #25D366; box-shadow: 0 4px 8px rgba(37, 211, 102, 0.3); }
        .social-telegram { background-color: #0088cc; box-shadow: 0 4px 8px rgba(0, 136, 204, 0.3); }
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
        // Read once instead of repeating in every tab.
        $walletBalance = Auth::check() ? (Auth::user()->wallet?->current_balance ?? 0) : null;
        $isAgent = Auth::check() && (int) Auth::user()->role === 7;
        $whatsappLink = config('services.whatsapp.link');
        $telegramLink = config('services.telegram.link');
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

                                @guest
                                    @if (Route::has('signin'))
                                        <li><a href="{{ route('signin') }}">Sign In</a></li>
                                    @endif

                                    @if (Route::has('signup'))
                                        <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                                href="{{ route('signup') }}">Sign Up</a></li>
                                    @endif
                                @else
                                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                            href="{{ route('account') }}">Dashboard</a></li>
                                    <li class="align-items-center h-auto ms-sm-2"><a class="text-danger"
                                            href="{{ route('signout') }}" title="Sign Out" aria-label="Sign Out"><span
                                                class="me-2"><i class="fas fa-sign-out-alt"></i></span></a></li>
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
            @if (session('status'))
                <div class="container mt-3"><div class="alert alert-info mb-0">{{ session('status') }}</div></div>
            @endif
            @php
                $serviceNames = ['airtime' => 'Airtime', 'data' => 'Data', 'electricity' => 'Electricity'];
                $degradedServices = collect($serviceAvailability ?? [])
                    ->filter(fn ($availability) => $availability['status'] !== 'normal');
            @endphp
            @if ($degradedServices->isNotEmpty())
                <div class="container mt-3">
                    @foreach ($degradedServices as $service => $availability)
                        <div class="alert alert-warning mb-2" role="status">
                            Recent Tellar purchase results show a {{ $availability['status'] === 'outage' ? 'very high' : 'elevated' }} failure rate for {{ $serviceNames[$service] }}
                            ({{ $availability['sample_size'] }} transactions over the last 30 days). Review any pending transaction before trying again.
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Secondary Navigation
    ============================================= -->
            <div class="bg-secondary">
                <div class="container">
                    <ul class="nav nav-tabs border-bottom justify-content-center style-3" id="myTab" role="tablist">
                        <li class="nav-item"> <a class="nav-link" id="airtime-tab" data-bs-toggle="tab" href="#airtime"
                                role="tab" aria-controls="airtime" aria-selected="false"><span><i
                                        class="fas fa-mobile-alt"></i></span> Airtime</a> </li>
                        <li class="nav-item"> <a class="nav-link active" id="data-tab" data-bs-toggle="tab" href="#data"
                                role="tab" aria-controls="data" aria-selected="true"><span><i
                                        class="fab fa-internet-explorer position-relative"><span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success"
                                            style="font-size: 9px">Often</span></i></span> Data </a></li>
                        <li class="nav-item"> <a class="nav-link" id="electric-tab" data-bs-toggle="tab"
                                href="#electric" role="tab" aria-controls="electric" aria-selected="false"><span><i
                                        class="fas fa-lightbulb position-relative"><span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
                                            style="font-size: 9px">New</span></i></span> Electricity</a> </li>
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

                                <!-- Airtime form -->
                                <div class="col-lg-4">
                                    <div class="row">
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Airtime Top Up</h2>
                                        </div>
                                        @if (Auth::check())
                                            <div class="col-6 col-md-6 text-end">
                                                <p class="text-2 text-info">Wallet: @currency($walletBalance)</p>
                                            </div>
                                        @endif
                                    </div>
                                    {{-- GET form: no @csrf (it would put the token in the URL) --}}
                                    <form method="GET" action="{{ route('airtime') }}" class="js-once">
                                        <div class="mb-3">
                                            <input type="text" class="form-control" id="mobileNumber" name="number"
                                                inputmode="numeric" maxlength="11" autocomplete="tel-national"
                                                value="{{ ($savedPurchase['service'] ?? null) === 'airtime' ? ($savedPurchase['recipient'] ?? '') : '' }}"
                                                placeholder="080xxxxxxxx" aria-label="Mobile number">
                                            <span class="small" id="errornum"></span>
                                        </div>
                                        <div class="mb-3">
                                            <select class="form-select" id="operator" name="network" aria-label="Operator">
                                                <option value="" selected disabled>Select Your Operator</option>
                                                @foreach ($airtimeprice as $airtimeprices)
                                                    <option value="{{ $airtimeprices->service_id }}"
                                                        @selected(($savedPurchase['service'] ?? null) === 'airtime' && strcasecmp(preg_replace('/\s+/', '', (string) ($savedPurchase['provider'] ?? '')), preg_replace('/\s+/', '', (string) $airtimeprices->network)) === 0)>
                                                        {{ $airtimeprices->network }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-group mb-3" id="amountField">
                                            <span class="input-group-text">&#x20A6;</span>
                                            <input class="form-control" id="amount" name="amount" inputmode="numeric"
                                                placeholder="Enter Amount" type="text" aria-label="Amount">
                                        </div>
                                        <span class="small" id="erroram"></span>
                                        <div class="input-group mb-3" id="emailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::check())
                                                <input type="email" class="form-control" id="email" name="email"
                                                    value="{{ Auth::user()->email }}" readonly="readonly" aria-label="Email">
                                            @else
                                                <input type="email" class="form-control" id="email" name="email"
                                                    placeholder="Enter Email" aria-label="Email">
                                            @endif
                                        </div>
                                        <span class="small" id="errorem"></span>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary" id="recharge">Recharge</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- Airtime form end -->

                                <!-- Slideshow -->
                                @if (count($airtimeslider))
                                    <div class="col-lg-8 col-xxl-7">
                                        <div class="owl-carousel owl-theme slideshow single-slider"
                                            data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                            data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                            @foreach ($airtimeslider as $slide)
                                                <div class="item">
                                                    <img class="img-fluid" src="{{ asset('storage/' . $slide->image) }}"
                                                        alt="Airtime Slider">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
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

                                <!-- Data form -->
                                <div class="col-lg-4">
                                    <div class="row">
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Data Top Up</h2>
                                        </div>
                                        @if (Auth::check())
                                            <div class="col-6 col-md-6 text-end">
                                                <p class="text-2 text-info">Wallet: @currency($walletBalance)</p>
                                            </div>
                                        @endif
                                    </div>

                                    <form method="GET" action="{{ route('data') }}" class="js-once">
                                        <div class="mb-3">
                                            <input type="text" class="form-control" id="dataMobileNumber"
                                                name="datanumber" inputmode="numeric" maxlength="11"
                                                value="{{ ($savedPurchase['service'] ?? null) === 'data' ? ($savedPurchase['recipient'] ?? '') : '' }}"
                                                autocomplete="tel-national" placeholder="080xxxxxxxx"
                                                aria-label="Mobile number">
                                            <span class="small" id="dataErrornum"></span>
                                        </div>

                                        <div class="row mb-3" id="dataOperator">
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{ URL('images/brands/operator/9mobile.png') }}" alt="9 Mobile"
                                                    data-option="9 Mobile" role="button" tabindex="0" /></div>
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{ URL('images/brands/operator/mtn.png') }}" alt="MTN"
                                                    data-option="MTN" role="button" tabindex="0" /></div>
                                            <div class="col-3 border-end"><img class="img-fluid brand-image"
                                                    src="{{ URL('images/brands/operator/glo.png') }}" alt="Glo"
                                                    data-option="GLO" role="button" tabindex="0" /></div>
                                            <div class="col-3"><img class="img-fluid brand-image"
                                                    src="{{ URL('images/brands/operator/airtel.png') }}" width="45"
                                                    alt="Airtel" data-option="Airtel" role="button" tabindex="0" /></div>
                                        </div>

                                        {{-- One plan list per network. IDs no longer start with a digit (jQuery cannot select "#9MobileData"). --}}
                                        @foreach (['9 Mobile', 'MTN', 'GLO', 'Airtel'] as $network)
                                            <div class="mb-3 data-plan-group" data-network-key="{{ str_replace(' ', '', $network) }}"
                                                style="display: none;">
                                                <select class="form-select datanetwork-select" data-network="{{ $network }}"
                                                    name="datanetwork" aria-label="{{ $network }} data plan">
                                                    <option value="" selected disabled>{{ $network }} Data Plan</option>
                                                    @foreach ($dataprice as $dataprices)
                                                        @if ($dataprices->network == $network)
                                                            <option value="{{ $dataprices->productCode }}"
                                                                data-service-id="{{ $dataprices->service_id }}">
                                                                {{ $dataprices->network }} {{ $dataprices->datasize }} -
                                                                {{ $dataprices->validity }}
                                                                (&#x20A6;{{ $isAgent ? $dataprices->agentPrice : $dataprices->price }})
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endforeach

                                        <input type="hidden" name="dataservice" id="serviceId" value="">
                                        <input id="dataAmount" name="dataamount" type="hidden" value="">
                                        <span class="small" id="dataErroram"></span>
                                        <div class="input-group mb-3" id="dataEmailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::check())
                                                <input type="email" class="form-control" id="dataEmail" name="dataemail"
                                                    value="{{ Auth::user()->email }}" readonly="readonly" aria-label="Email">
                                            @else
                                                <input type="email" class="form-control" id="dataEmail" name="dataemail"
                                                    placeholder="Enter Email" aria-label="Email">
                                            @endif
                                        </div>
                                        <span class="small" id="dataErrorem"></span>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary" id="dataTopup">Top Up</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- Data form end -->

                                <!-- Slideshow -->
                                @if (count($dataslider))
                                    <div class="col-lg-8 col-xxl-7">
                                        <div class="owl-carousel owl-theme slideshow single-slider"
                                            data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                            data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                            @foreach ($dataslider as $slide)
                                                <div class="item">
                                                    <img class="img-fluid" src="{{ asset('storage/' . $slide->image) }}"
                                                        alt="Data Slider">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                <!-- Slideshow end -->
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Data end -->

                <!-- Electricity start -->
                <div class="tab-pane fade" id="electric" role="tabpanel" aria-labelledby="electric-tab">
                    <section class="container">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row g-4">

                                <!-- Electricity form -->
                                <div class="col-lg-4 col-xxl-5">
                                    <div class="row">
                                        <div class="col-6 col-md-6">
                                            <h2 class="text-4 mb-3">Electricity Top Up</h2>
                                        </div>
                                        @if (Auth::check())
                                            <div class="col-6 col-md-6 text-end">
                                                <p class="text-2 text-info">Wallet: @currency($walletBalance)</p>
                                            </div>
                                        @endif
                                    </div>
                                    <form id="recharge-bill" method="GET" action="{{ route('electricity') }}" class="js-once">
                                        <div class="mb-3">
                                            <select class="form-select" id="electricselect" name="electricselect" aria-label="Electricity operator">
                                                <option value="" selected disabled>Select Your Operator</option>
                                                @foreach ($electric as $electrics)
                                                    <option value="{{ $electrics->service_id }}"
                                                        @selected(($savedPurchase['service'] ?? null) === 'electricity' && strcasecmp(preg_replace('/\s+/', '', (string) ($savedPurchase['provider'] ?? '')), preg_replace('/\s+/', '', (string) $electrics->provider)) === 0)>
                                                        {{ $electrics->provider }} ({{ $electrics->region }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-1">
                                            <input type="text" class="form-control" id="meterNumber" name="meterNumber"
                                                inputmode="numeric" maxlength="13" autocomplete="off"
                                                value="{{ ($savedPurchase['service'] ?? null) === 'electricity' ? ($savedPurchase['recipient'] ?? '') : '' }}"
                                                placeholder="Meter Number" aria-label="Meter number">
                                        </div>
                                        <div class="align-items-center justify-content-center text-primary mt-3"
                                            id="meterLoading" style="display: none;">
                                            <div class="spinner-grow" role="status" aria-hidden="true" style="margin-right: 20px"></div>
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
                                                inputmode="numeric" placeholder="Enter Amount" type="text" aria-label="Amount">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                        <div class="mb-3" id="meterMobileNumberField">
                                            <input type="text" class="form-control" id="meterMobileNumber"
                                                name="meterMobileNumber" inputmode="numeric" maxlength="11"
                                                placeholder="080xxxxxxxx" aria-label="Phone number">
                                            <span class="small" id="meternumErrornum"></span>
                                        </div>
                                        <span class="small" id="electricError"></span>
                                        <div class="input-group mb-3" id="electricEmailField">
                                            <span class="input-group-text">@</span>
                                            @if (Auth::check())
                                                <input type="email" class="form-control" id="electricEmail"
                                                    name="electricemail" value="{{ Auth::user()->email }}"
                                                    readonly="readonly" aria-label="Email">
                                            @else
                                                <input type="email" class="form-control" id="electricEmail"
                                                    name="electricemail" placeholder="Enter Email" aria-label="Email">
                                            @endif
                                        </div>
                                        <span class="small" id="electricErrorem"></span>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary" id="electricTopup">Top Up</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- Electricity form end -->

                                <!-- Slideshow -->
                                @if (count($electricslider))
                                    <div class="col-lg-8 col-xxl-7">
                                        <div class="owl-carousel owl-theme slideshow single-slider"
                                            data-animateout="fadeOut" data-animatein="fadeIn" data-autoplay="true"
                                            data-loop="true" data-autoheight="true" data-nav="true" data-items="1">
                                            @foreach ($electricslider as $slide)
                                                <div class="item">
                                                    <img class="img-fluid" src="{{ asset('storage/' . $slide->image) }}"
                                                        alt="Electricity Slider Image">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                <!-- Slideshow end -->
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Electricity end -->
            </div>

            <!-- Partners
    ============================================= -->
            <div class="section">
                <div class="container">
                    <div class="owl-carousel owl-theme supported-services-carousel" data-autoplay="true" data-loop="true"
                        data-margin="20" data-items-xs="2" data-items-sm="3" data-items-md="4" data-items-lg="6">

                        <!-- Mobile Networks -->
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/mtn.png') }}" alt="MTN" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/9mobile.png') }}" alt="9Mobile" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/airtel1.png') }}" alt="Airtel" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/glo.png') }}" alt="Glo" /></div>

                        <!-- Electricity Providers -->
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/PHED.png') }}" alt="PHED" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/AEDC.png') }}" alt="AEDC" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/KEDCO.png') }}" alt="KEDCO" /></div>
                        <div class="item"><img class="img-fluid" src="{{ URL('images/brands/operator/EEDC.png') }}" alt="EEDC" /></div>
                    </div>
                </div>
            </div>
            <!-- Partners end -->

        </div>
        <!-- Content end -->

        <div class="container" style="padding: 30px;">
            <div class="justify-content-center text-center py-4">
                <h2 class="text-9 mb-3" style="color:#0056b3; font-weight:700;">
                    Tap. Chat. Click. Done!
                </h2>
                <p class="lead mb-4" style="color:#444; font-size:1.1rem;">
                    All Your Transactions. One Platform.
                </p>

                <!-- WhatsApp -->
                @if ($whatsappLink)
                    <a href="{{ $whatsappLink }}" target="_blank" rel="noopener noreferrer"
                        class="btn social-btn social-whatsapp shadow-none m-2">
                        <i class="fab fa-whatsapp me-1"></i> WhatsApp
                    </a>
                @endif

                <!-- Telegram Bot -->
                @if ($telegramLink)
                    <a href="{{ $telegramLink }}" target="_blank" rel="noopener noreferrer"
                        class="btn social-btn social-telegram shadow-none m-2">
                        <i class="fab fa-telegram-plane me-1"></i> Telegram
                    </a>
                @endif
            </div>
        </div>

        <!-- Footer
  ============================================= -->
        <footer id="footer">
            <section class="section py-2">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="fas fa-shield-alt"></i> </div>
                                <h4 class="mt-3">Secure Transactions</h4>
                                <p class="text-muted">Your payments and wallet funds are protected with top-tier security.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="fas fa-bolt"></i> </div>
                                <h4 class="mt-3">Instant Top-ups</h4>
                                <p class="text-muted">Airtime, data, and electricity payments processed in seconds.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="featured-box border bg-white rounded style-3">
                                <div class="featured-box-icon h-100 border-end"> <i class="fas fa-headset"></i> </div>
                                <h4 class="mt-3">24/7 Support</h4>
                                <p class="text-muted">Need help? Our team is always available. <a href="{{ URL('/support') }}">Contact us</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="container">
                <div class="footer-copyright">
                    <p class="copyright-text">Copyright &copy; 2020 - {{ now()->year }}. All Rights Reserved.</p>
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
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>

    <script>
        $(function () {
            'use strict';

            // ------------------------------------------------------------------
            // Shared settings and helpers
            // ------------------------------------------------------------------
            var authenticated = @json(auth()->check());
            var PRICE_URL = @json(url('price'));
            var METER_URL = @json(url('electvent'));
            var AIRTIME_MIN = 100;    // keep in step with your backend rule
            var ELECTRIC_MIN = 100;   // keep in step with your backend rule
            var PHONE_RE = /^0\d{10}$/;
            var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            var PHONE_MSG = 'Enter a valid 11-digit number starting with 0';

            // Keep only digits (and limit the length) as the user types.
            function digitsOnly(el, max) {
                el.value = el.value.replace(/\D+/g, '').slice(0, max);
            }

            // ------------------------------------------------------------------
            // AIRTIME: reveal each step only when the previous one is valid
            // ------------------------------------------------------------------
            var $aNum = $('#mobileNumber');
            var $aOp = $('#operator');
            var $aAmt = $('#amount');
            var $aEmail = $('#email');

            function airtimeUpdate() {
                var num = $aNum.val();
                var numOk = PHONE_RE.test(num);
                $('#errornum').toggle(num.length > 0 && !numOk).addClass('text-danger').text(PHONE_MSG);

                $aOp.closest('.mb-3').toggle(numOk);
                var opOk = numOk && !!$aOp.val();

                $('#amountField').toggle(opOk);
                var amtRaw = $aAmt.val();
                var amt = parseInt(amtRaw, 10);
                var amtOk = opOk && amt >= AIRTIME_MIN;
                $('#erroram').toggle(opOk && amtRaw !== '' && !amtOk).addClass('text-danger')
                    .html('Minimum amount is &#x20A6;' + AIRTIME_MIN);

                $('#emailField').toggle(amtOk);
                var emailOk = authenticated || EMAIL_RE.test($aEmail.val());
                $('#errorem').toggle(amtOk && !authenticated && $aEmail.val() !== '' && !emailOk)
                    .addClass('text-danger').text('Enter a valid email');

                $('#recharge').toggle(amtOk && emailOk);
            }

            $aNum.on('input', function () { digitsOnly(this, 11); airtimeUpdate(); });
            $aOp.on('change', airtimeUpdate);
            $aAmt.on('input', function () { digitsOnly(this, 7); airtimeUpdate(); });
            $aEmail.on('input', airtimeUpdate);

            // ------------------------------------------------------------------
            // DATA
            // ------------------------------------------------------------------
            var $dNum = $('#dataMobileNumber');
            var $dEmail = $('#dataEmail');
            var $dTop = $('#dataTopup');
            var $dAmount = $('#dataAmount');
            var $dService = $('#serviceId');
            var activeKey = null;     // e.g. "MTN" or "9Mobile"
            var priceReady = false;   // true once the price for the chosen plan is confirmed
            var priceReq = 0;         // ignores out-of-date price responses

            function activePlanSelect() {
                return $('.data-plan-group').filter(function () {
                    return $(this).data('network-key') === activeKey;
                }).find('select');
            }

            function dataUpdate() {
                var num = $dNum.val();
                var numOk = PHONE_RE.test(num);
                $('#dataErrornum').toggle(num.length > 0 && !numOk).addClass('text-danger').text(PHONE_MSG);

                $('#dataOperator').toggle(numOk);
                $('.data-plan-group').each(function () {
                    $(this).toggle(numOk && $(this).data('network-key') === activeKey);
                });

                var planChosen = numOk && !!activeKey && !!activePlanSelect().val();
                $('#dataEmailField').toggle(planChosen);
                var emailOk = authenticated || EMAIL_RE.test($dEmail.val());
                $('#dataErrorem').toggle(planChosen && !authenticated && $dEmail.val() !== '' && !emailOk)
                    .addClass('text-danger').text('Enter a valid email');

                // The button stays disabled until the price has been confirmed by the server.
                $dTop.toggle(planChosen && emailOk).prop('disabled', !priceReady);
            }

            // Choosing a network (click or Enter/Space on the logo)
            $('.brand-image').on('click keydown', function (e) {
                if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
                e.preventDefault();

                activeKey = String($(this).data('option')).replace(/\s/g, '');
                $('.brand-image').not(this).fadeTo('fast', 0.5);
                $(this).fadeTo('fast', 1);

                // Clear any earlier plan so two networks can never be submitted together.
                $('.datanetwork-select').prop('selectedIndex', 0);
                $dService.val('');
                $dAmount.val('');
                $('#dataErroram').hide();
                priceReady = false;
                priceReq++;
                dataUpdate();
            });

            // Choosing a plan: confirm the price with the server
            $('.datanetwork-select').on('change', function () {
                var code = $(this).val();
                var serviceId = $(this).find(':selected').data('service-id');
                var reqId = ++priceReq;

                $dService.val(serviceId || '');
                $dAmount.val('');
                $('#dataErroram').hide();
                priceReady = false;
                dataUpdate();

                $.ajax({
                    url: PRICE_URL,
                    type: 'GET',
                    dataType: 'json',
                    data: { productCode: code, service_id: serviceId }
                }).done(function (response) {
                    if (reqId !== priceReq) return;
                    if (response && String(response.productCode) === String(code)) {
                        $dAmount.val(response.price);
                        priceReady = true;
                    } else {
                        console.error('Received price does not match the selected product code.');
                        $('#dataErroram').addClass('text-danger')
                            .text('Could not confirm the price. Please choose the plan again.').show();
                    }
                }).fail(function (xhr, status, error) {
                    if (reqId !== priceReq) return;
                    console.error('Error fetching price:', error);
                    $('#dataErroram').addClass('text-danger')
                        .text('Could not load the price. Please try again.').show();
                }).always(function () {
                    if (reqId === priceReq) dataUpdate();
                });
            });

            $dNum.on('input', function () { digitsOnly(this, 11); dataUpdate(); });
            $dEmail.on('input', dataUpdate);

            // ------------------------------------------------------------------
            // ELECTRICITY
            // ------------------------------------------------------------------
            var $eSel = $('#electricselect');
            var $eMeter = $('#meterNumber');
            var $eAmt = $('#electricamount');
            var $eMob = $('#meterMobileNumber');
            var $eEmail = $('#electricEmail');
            var $eTop = $('#electricTopup');
            var $meterId = $('#meterid');
            var $meterName = $('#meterName');
            var $meterLoading = $('#meterLoading');
            var meterVerified = false;
            var meterTimer = null;
            var meterReq = 0;

            function setLoading(on) {
                if (on) {
                    $meterLoading.addClass('d-flex').show();
                } else {
                    $meterLoading.removeClass('d-flex').hide();
                }
            }

            function elecUpdate() {
                $eMeter.parent().toggle(!!$eSel.val());

                $('#electricamountField').toggle(meterVerified);
                var amtRaw = $eAmt.val();
                var amt = parseInt(amtRaw, 10);
                var amtOk = meterVerified && amt >= ELECTRIC_MIN;
                $('#electricError').toggle(meterVerified && amtRaw !== '' && !amtOk).addClass('text-danger')
                    .html('Minimum amount is &#x20A6;' + ELECTRIC_MIN);

                $('#meterMobileNumberField').toggle(amtOk);
                var mobRaw = $eMob.val();
                var mobOk = PHONE_RE.test(mobRaw);
                $('#meternumErrornum').toggle(amtOk && mobRaw !== '' && !mobOk).addClass('text-danger').text(PHONE_MSG);

                $('#electricEmailField').toggle(amtOk && mobOk);
                var emailOk = authenticated || EMAIL_RE.test($eEmail.val());
                $('#electricErrorem').toggle(amtOk && mobOk && !authenticated && $eEmail.val() !== '' && !emailOk)
                    .addClass('text-danger').text('Please enter a valid email address');

                $eTop.toggle(amtOk && mobOk && emailOk);
            }

            function resetMeter() {
                clearTimeout(meterTimer);
                meterReq++;                 // cancels any lookup still in flight
                meterVerified = false;
                $meterId.val('');
                $meterName.hide().text('');
                $('#meterErrornum').hide();
                setLoading(false);
            }

            function showMeterError(message) {
                $meterName.removeClass('text-success').addClass('text-danger').text(message).show();
            }

            function fetchMeter(serviceId, meterNumber) {
                var reqId = ++meterReq;
                setLoading(true);

                $.ajax({
                    url: METER_URL,
                    type: 'GET',
                    dataType: 'json',
                    data: { service_id: serviceId, meternumber: meterNumber }
                }).done(function (response) {
                    if (reqId !== meterReq) return;

                    var ok = response && response.success && response.data && response.data.code === '000';
                    var name = ok && response.data.content ? response.data.content.Customer_Name : null;

                    if (name) {
                        // .text() (not .html()): the name comes from an external service.
                        $meterName.removeClass('text-danger').addClass('text-success').text(name).show();
                        $meterId.val(name);
                        meterVerified = true;
                    } else if (ok) {
                        showMeterError('Customer details not found, please recheck meter number');
                    } else {
                        showMeterError('Invalid meter number or Service Provider');
                    }
                }).fail(function () {
                    if (reqId !== meterReq) return;
                    showMeterError('An error occurred while fetching details');
                }).always(function () {
                    if (reqId !== meterReq) return;
                    setLoading(false);
                    elecUpdate();
                });
            }

            $eSel.on('change', function () {
                resetMeter();
                $eMeter.val('');
                elecUpdate();
            });

            $eMeter.on('input', function () {
                digitsOnly(this, 13);
                resetMeter();
                elecUpdate();

                var value = this.value;
                var serviceId = $eSel.val();
                if (!serviceId || value.length < 10) return;

                // Wait until the user pauses typing instead of calling the API on every key press.
                meterTimer = setTimeout(function () { fetchMeter(serviceId, value); }, 500);
            });

            $eAmt.on('input', function () { digitsOnly(this, 7); elecUpdate(); });
            $eMob.on('input', function () { digitsOnly(this, 11); elecUpdate(); });
            $eEmail.on('input', elecUpdate);

            // ------------------------------------------------------------------
            // Prevent double submits on all three forms
            // ------------------------------------------------------------------
            $('form.js-once').on('submit', function () {
                var $btn = $(this).find('button[type="submit"]');
                $btn.data('label', $btn.text()).prop('disabled', true).text('Please wait...');
            });
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                $('form.js-once button[type="submit"]').each(function () {
                    $(this).prop('disabled', false).text($(this).data('label') || $(this).text());
                });
            });

            // Set the starting state of all three forms.
            var savedPurchase = @json($savedPurchase);
            if (savedPurchase) {
                var tabId = savedPurchase.service === 'airtime' ? '#airtime-tab'
                    : (savedPurchase.service === 'electricity' ? '#electric-tab' : '#data-tab');
                $(tabId).trigger('click');
                if (savedPurchase.service === 'airtime') {
                    $aNum.trigger('input');
                    $aOp.trigger('change');
                } else if (savedPurchase.service === 'data') {
                    var networkOption = $('.brand-image').filter(function () {
                        var normalise = function (value) {
                            return String(value || '').replace(/\s+/g, '').toLowerCase();
                        };
                        return normalise($(this).data('option')) === normalise(savedPurchase.provider);
                    }).first();
                    if (networkOption.length) networkOption.trigger('click');
                    $dNum.trigger('input');
                } else if (savedPurchase.service === 'electricity') {
                    $eSel.trigger('change');
                    $eMeter.trigger('input');
                }
            }
            airtimeUpdate();
            dataUpdate();
            elecUpdate();
        });
    </script>

</body>

</html>