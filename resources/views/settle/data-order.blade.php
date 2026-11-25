<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Order Summary - Recharge & Bill Payment</title>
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
                        @include('partials.public-navigation')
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
                    <div class="col-lg-11 mx-auto">

                        <div class="col-lg-12 text-center mt-5">
                            <h2 class="text-8 mb-4">Data Top Up Summary</h2>
                        </div>
                        <div class="col-md-8 col-lg-7 col-xl-6 mx-auto">
                            <div class="bg-white shadow-sm rounded text-3 p-3 pt-sm-4 pb-sm-5 px-sm-5 mb-0 mb-sm-4">
                                <h3 class="text-5 fw-400 mb-3 mb-sm-4 text-center">Confirm Details</h3>
                                <hr class="mx-n3 mx-sm-n5 mb-4">
                                <div class="row">
                                    <p class="col-sm text-muted mb-0 mb-sm-3">Mobile Number:</p>
                                    <p class="col-sm text-sm-end fw-500">{{$dataNumber}}</p>
                                </div>
                                <div class="row">
                                    <p class="col-sm text-muted mb-0 mb-sm-3">Operator:</p>
                                    <p class="col-sm text-sm-end fw-500">{{$dataNetworkName}}</p>
                                </div>
                                {{-- <div class="row">
                <p class="col-sm text-muted mb-0 mb-sm-3">Plan:</p>
                <p class="col-sm text-sm-end fw-500">Mobile top-up</p>
              </div> --}}
                                <div class="row">
                                    <p class="col-sm text-muted mb-0 mb-sm-3">Plan:</p>
                                    <p class="col-sm text-sm-end fw-500">{{$dataSize}}</p>
                                </div>
                                <div class="row">
                                    <p class="col-sm text-muted mb-0 mb-sm-3">Amount:</p>
                                    <p class="col-sm text-sm-end fw-500">@currency($dataAmount)</p>
                                </div>
                                <div class="row">
                                    <p class="col-sm text-muted mb-0 mb-sm-3">Email:</p>
                                    <p class="col-sm text-sm-end fw-500">{{$dataEmail}}</p>
                                </div>
                                {{-- <div class="row">
                <p class="col-12 text-muted mb-0">Plan Description:</p>
                <p class="col-12 text-1">Local calls free & STD calls free & Roaming Incoming & Outgoing calls free &
                  300 Local & National SMS & 1 GB 3G/4G Data & Data Validity 28 day(s) & For 3G/4G user - T&C apply</p>
              </div> --}}
                                @php
                                    $quote = $promoQuote ?? null;
                                    $payable = ($quote && $quote['valid']) ? (float) $quote['payable'] : (float) $dataAmount;
                                    $orderQuery = [
                                        'datanumber' => $dataNumber,
                                        'datanetwork' => $dataNetwork,
                                        'dataservice' => $dataService,
                                        'dataamount' => $dataAmount,
                                        'dataemail' => $dataEmail,
                                    ];
                                    $payUrl = route('data-pay', [$dataNumber, $dataNetwork, $dataAmount, $dataEmail, $dataService]);
                                    $promoQuery = ($quote && $quote['valid']) ? ['promo' => $quote['code']] : [];
                                @endphp
                                <div class="bg-light-4 rounded p-3">
                                    @if ($quote && $quote['valid'])
                                        <div class="row">
                                            <div class="col-sm text-3 fw-600">Promo ({{ $quote['code'] }}):</div>
                                            <div class="col-sm text-sm-end text-success fw-500">- @currency($quote['discount'])</div>
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-sm text-3 fw-600">Payment Amount:</div>
                                        <div class="col-sm text-sm-end text-5 fw-500">@currency($payable)</div>
                                    </div>
                                </div>

                                <p class="text-center my-4">
                                    <a class="btn-link" data-bs-toggle="collapse" href="#couponCode"
                                        aria-expanded="{{ $quote && $quote['code'] ? 'true' : 'false' }}" aria-controls="couponCode">Apply a promo code</a>
                                </p>
                                <div id="couponCode" class="bg-light-3 p-4 rounded collapse {{ $quote && $quote['code'] ? 'show' : '' }}">
                                    <form method="GET" action="{{ route('data') }}">
                                        @foreach ($orderQuery as $key => $value)
                                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                        @endforeach
                                        <label class="form-label text-3" for="data-promo">Promo code</label>
                                        <div class="input-group">
                                            <input class="form-control" id="data-promo" name="promo"
                                                value="{{ $quote['code'] ?? '' }}" placeholder="e.g. SAVE10" type="text"
                                                autocomplete="off">
                                            <button class="btn btn-secondary" type="submit">Apply</button>
                                        </div>
                                        @if ($quote && $quote['message'])
                                            <div class="small mt-2 {{ $quote['valid'] ? 'text-success' : 'text-danger' }}">{{ $quote['message'] }}</div>
                                        @endif
                                    </form>
                                </div>

                                @if ($teamWallet && $teamWallet['status'] === 'ok')
                                    <div class="bg-light-3 rounded p-3 mt-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-3 fw-600">Team wallet: {{ $teamWallet['team']->name }}</span>
                                            <span class="small text-muted">@currency($teamWallet['team']->wallet_balance)</span>
                                        </div>
                                        <div class="d-grid">
                                            <form action="{{ $payUrl }}" method="POST">
                                                @csrf
                                                @foreach ($promoQuery as $key => $value)
                                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                                @endforeach
                                                <input type="hidden" name="pay_from" value="team">
                                                <button type="submit" class="btn btn-outline-primary w-100">Pay with team wallet</button>
                                            </form>
                                        </div>
                                    </div>
                                @elseif ($teamWallet && $teamWallet['status'] === 'approval_required')
                                    <div class="alert alert-warning small mt-4">
                                        {{ $teamWallet['message'] }}
                                        <div class="mt-2">
                                            <form action="{{ $payUrl }}" method="POST">
                                                @csrf
                                                @foreach ($promoQuery as $key => $value)
                                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                                @endforeach
                                                <input type="hidden" name="pay_from" value="team">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Request owner approval</button>
                                            </form>
                                        </div>
                                    </div>
                                @elseif ($teamWallet && in_array($teamWallet['status'], ['insufficient', 'disabled'], true))
                                    <div class="alert alert-warning small mt-4 mb-0">{{ $teamWallet['message'] }}</div>
                                @endif

                                <div class="d-grid mt-4">
                                    <form action="{{ $payUrl }}" method="POST">
                                        @csrf
                                        @foreach ($promoQuery as $key => $value)
                                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                        @endforeach
                                        <button type="submit" class="btn btn-primary w-100">Make Payment</button>
                                    </form>
                                </div>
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
