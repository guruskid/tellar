<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Buy eSIM Online - Global Data, Calls & Text | Tellar</title>
    <meta name="description"
        content="Buy eSIMs with data, calls, and SMS. Instantly activate global virtual numbers from the US, UK, Canada, and more. Works with WhatsApp, OTP, and travel.">
    <meta name="keywords"
        content="eSIM, global esim, esim for WhatsApp, virtual number, travel esim, buy esim online, USA UK Canada number, esim for calls, esim for OTP, esim QR, international esim">

    <!-- Web Fonts
============================================= -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/bootstrap/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{URL('css/stylesheet.css')}}" />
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
                                    <li><a href="{{URL('/')}}">Home</a></li>
                                    <li class="dropdown active"><a class="dropdown-item dropdown-toggle" href="#">Features</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                                            <li><a href="{{URL('/datapin')}}">DataPin</a></li>
                                            <li><a href="{{URL('/esim')}}">E-sim</a></li>
                                        </ul>
                                    </li>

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
        <!-- Content -->
        <div class="hero-wrap section shadow-md my-auto">
            <div class="hero-mask opacity-8 bg-dark"></div>
            <div class="hero-bg" style="background-image:url('{{URL('images/datapin.jpg')}}');"></div>
            <div class="hero-content py-5">
                <div class="container">
                    <div class="row align-items-center g-5">

                        <!-- Left Column: eSIM Form -->
                        <div class="col-lg-6">
                            <div class="card bg-white shadow p-4">
                                <form method="POST" action="">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="esim_country" class="form-label">Destination / Number
                                            Country</label>
                                        <select id="esim_country" name="country" class="form-select" required>
                                            <option value="">-- Select Country --</option>
                                            <option value="global">Global Bundle (190+ countries)</option>
                                            <option value="us">US Number</option>
                                            <option value="uk">UK Number</option>
                                            <option value="ca">Canada Number</option>
                                            <option value="ng">Nigeria Travel eSIM</option>
                                            <option value="eu">Europe eSIM</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="esim_plan" class="form-label">Plan Type</label>
                                        <select id="esim_plan" name="plan" class="form-select" required>
                                            <option value="">-- Select Plan --</option>
                                            <option value="data-only-5gb">5GB Data (Data Only)</option>
                                            <option value="data-only-10gb">10GB Data (Data Only)</option>
                                            <option value="combo-1gb-voice">1GB + 100 Mins + 50 SMS</option>
                                            <option value="combo-5gb-voice">5GB + 300 Mins + 200 SMS</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="esim_email" class="form-label">Email for eSIM QR</label>
                                        <input type="email" id="esim_email" name="email" class="form-control"
                                            placeholder="you@example.com" required>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg">Continue to
                                            Checkout</button>
                                    </div>
                                </form>
                                <div class="text-center mt-3 small">
                                    <a href="#faq-esim" class="text-decoration-none">Is my device eSIM-compatible?</a>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: eSIM Info -->
                        <div class="col-lg-6 text-white">
                            <h1 class="display-6 fw-bold mb-3 text-white">Buy a Global eSIM with Data, Calls & Text</h1>
                            <p class="lead mb-4">Buy once. Use everywhere. Stay connected with data, calls, and SMS
                                across 190+ countries using a virtual number — perfect for WhatsApp, Telegram, banking
                                OTPs, and more.</p>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Choose from US,
                                    UK, Canada, or Global numbers</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> No physical SIM
                                    needed — install via QR code</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Supports WhatsApp
                                    & app verifications</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Plans with data
                                    only or full voice/SMS</li>
                            </ul>
                        </div>

                    </div>
                    <div class="col-lg-12 mt-5">
                        <h2 class="text-9 fw-600 text-white text-center">How Tellar eSIM Works</h2>
                        <p class="lead mb-4 text-light text-center">Set up your eSIM in minutes. It’s fast, secure, and
                            works globally.</p>

                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div class="featured-box style-1 mb-4 mb-lg-0">
                                    <div class="featured-box-icon text-white"> <i class="fas fa-qrcode"></i></div>
                                    <h3 class="text-white">1. Get a QR Code</h3>
                                    <p class="text-light">Purchase a plan, and receive your unique eSIM QR code
                                        instantly via email.</p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="featured-box style-1">
                                    <div class="featured-box-icon text-white"> <i class="fas fa-mobile-alt"></i></div>
                                    <h3 class="text-white">2. Scan & Activate</h3>
                                    <p class="text-light">Scan the QR code on a compatible phone. Your eSIM gets
                                        installed within seconds.</p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="featured-box style-1">
                                    <div class="featured-box-icon text-white"> <i class="fas fa-globe"></i></div>
                                    <h3 class="text-white">3. Start Using It</h3>
                                    <p class="text-light">Enjoy internet, calls & texts instantly. Use for WhatsApp,
                                        travel, banking & more.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <section class="py-5 bg-light" id="faq-esim">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">eSIM FAQ</h2>
                    <p class="text-muted mb-0">Everything you need to know before buying a Tellar eSIM.</p>
                </div>
                <div class="col-lg-8 mx-auto">
                    <div class="faq-item mb-4">
                        <h5>Is my phone eSIM compatible?</h5>
                        <p class="small text-muted">Most modern smartphones like iPhones (XR and newer), Google Pixels,
                            and Samsung Galaxy S20 or newer support eSIM. To check, go to <strong>Settings → Mobile
                                Network → Add eSIM</strong> or search for "eSIM" in your phone settings.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>Do all plans include calls and SMS?</h5>
                        <p class="small text-muted">Not all plans. Some are data-only. If you need a phone number for
                            WhatsApp, voice calls, or SMS (like for OTPs), choose a <strong>Voice &
                                SMS-supported</strong> or <strong>Combo</strong> plan when purchasing.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>Can I keep my physical SIM card?</h5>
                        <p class="small text-muted">Yes. eSIM acts as a second line on your phone. You can keep your
                            regular SIM active and use the Tellar eSIM for data or other communication needs while
                            traveling or switching networks.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>Can I use WhatsApp with my eSIM number?</h5>
                        <p class="small text-muted">Yes — but only if your plan includes a phone number that supports
                            SMS or calls. Data-only plans cannot receive WhatsApp or OTP verification codes.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>Can I use the eSIM to register on platforms like Telegram or Uber?</h5>
                        <p class="small text-muted">Yes, as long as your eSIM plan includes a real mobile number capable
                            of receiving SMS or calls. Be sure to pick a <strong>Voice/SMS-enabled</strong> plan.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>Can I top up my eSIM or extend its validity?</h5>
                        <p class="small text-muted">Some plans allow top-ups and renewals. Others expire after the
                            validity period ends. Check the plan details or contact support for top-up options.</p>
                    </div>

                    <div class="faq-item mb-4">
                        <h5>How long does it take to activate my eSIM?</h5>
                        <p class="small text-muted">Activation is instant once you've scanned the QR code and connected
                            to the network. In rare cases, it might take a few minutes.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ End -->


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