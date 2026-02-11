<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Redeem DataPin | Tellar</title>
    <meta name="description"
        content="DataPin by Tellar – Easily share data with friends using a unique PIN. Secure, instant, and available for MTN, Airtel, Glo & 9mobile in Nigeria.">
    <meta name="keywords"
        content="DataPin, share data with friends, buy data for others, send data via PIN, data gifting Nigeria, MTN data share, Airtel data share, Glo data PIN, 9mobile data transfer, mobile data sharing, secure data gifting, send internet data, share internet subscription">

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
        <!-- Redeem Form -->
        <div id="content">
            <div class="hero-wrap">
                <div class="hero-mask opacity-7 bg-primary"></div>
                <div class="hero-bg" style="background-image:url('{{URL('images/datapin.jpg')}}');"></div>
                <div class="hero-content d-flex fullscreen-with-header">
                    <div class="container my-auto py-5">
                        <div class="row g-5">
                            <div class="col-lg-6 align-items-center">
                                <div class="position-relative px-4 pt-4 pb-5 bg-dark bg-opacity-75 rounded">
                                    <h2 class="text-white mb-4">Redeem a DataPin</h2>
                                    <div id="data-amount" class="alert alert-info mb-3">
                                        This DataPin holds <strong><span id="gb-size">10 GB</span></strong> of data.
                                    </div>
                                    <form method="POST" action="">
                                        @csrf

                                        <!-- Phone Number -->
                                        <div class="mb-3">
                                            <label for="phone" class="form-label text-white">Your Phone Number</label>
                                            <input type="tel" class="form-control" id="phone" name="phone"
                                                placeholder="e.g. 08012345678" required>
                                        </div>

                                        <!-- Network Selection -->
                                        <div class="mb-3">
                                            <label for="network" class="form-label text-white">Select Network</label>
                                            <select class="form-select" id="network" name="network" required>
                                                <option value="">-- Select --</option>
                                                <option value="MTN">MTN</option>
                                                <option value="GLO">GLO</option>
                                                <option value="Airtel">Airtel</option>
                                                <option value="9mobile">9mobile</option>
                                            </select>
                                        </div>

                                        <!-- Submit -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">Redeem Now</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="row g-4 mt-5">
                                    <div class="col-12">
                                        <div class="featured-box style-3">
                                            <div
                                                class="featured-box-icon border border-light rounded-circle text-white">
                                                <i class="fas fa-wifi"></i>
                                            </div>
                                            <h3 class="text-white">Instant Data Delivery</h3>
                                            <p class="text-white mb-0">Once you enter your phone number, and select your
                                                network, data is delivered instantly.</p>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="featured-box style-3">
                                            <div
                                                class="featured-box-icon border border-light rounded-circle text-white">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <h3 class="text-white">Supports All Networks</h3>
                                            <p class="text-white mb-0">Whether you're on MTN, Airtel, Glo, or 9mobile –
                                                we've got you covered.</p>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="featured-box style-3">
                                            <div
                                                class="featured-box-icon border border-light rounded-circle text-white">
                                                <i class="fas fa-lock"></i>
                                            </div>
                                            <h3 class="text-white">Safe & Secure</h3>
                                            <p class="text-white mb-0">We use secure technology to protect your data and
                                                ensure smooth redemptions.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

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