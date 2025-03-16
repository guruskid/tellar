<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>DataPin - Share Data Instantly</title>
  <meta name="description" content="DataPin by Tellar – Easily share data with friends using a unique PIN. Secure, instant, and available for MTN, Airtel, Glo & 9mobile in Nigeria.">
  <meta name="keywords" content="DataPin, share data with friends, buy data for others, send data via PIN, data gifting Nigeria, MTN data share, Airtel data share, Glo data PIN, 9mobile data transfer, mobile data sharing, secure data gifting, send internet data, share internet subscription">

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
              <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar" width="120" /></a>
            </div><!-- Logo end -->

          </div>

          <div class="header-column justify-content-end">

            <!-- Primary Navigation
        ============================================= -->
            <nav class="primary-menu navbar navbar-expand-lg">
              <div id="header-nav" class="collapse navbar-collapse">
                <ul class="navbar-nav">
                  <li><a href="{{URL('/')}}">Home</a></li>
                  <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                  <li class="active"><a href="{{URL('/datadial')}}">DataPin</a></li>
                  <li><a href="{{URL('/status')}}">Status</a></li>
                  <li><a href="{{URL('/support')}}">Support</a></li>
                </ul>
              </div>
            </nav>
            <!-- Primary Navigation end -->

            <!-- Collapse Button
    =============================== -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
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
    <div class="container my-auto mt-5">
      <!-- Header Section -->
      <!-- Hero Section -->
      <section class="hero-section py-5 bg-light">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
              <h2 class="text-primary fw-bold">What is DataPin?</h2>
              <p>DataPin is a simple and fast way to share mobile data across networks. Generate a pin, share it, and let your friend, family or love ones redeem instantly. No hassles, just seamless data gifting!</p>
              <h5 class="fw-bold">Never Let Your Loved Ones Run Out of Data!</h3>
            </div>
            <div class="col-lg-6 text-center">
              <div class="card p-4 shadow-sm">
                <h4 class="text-primary text-center">Redeem Your DataPin</h4>
                <form>
                  <div class="mb-3">
                    <label for="datapin" class="form-label">Enter DataPin</label>
                    <input type="text" id="datapin" class="form-control" placeholder="Enter your DataPin" required>
                  </div>
                  <button type="submit" class="btn btn-primary w-100">Redeem Now</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- How DataPin Works Section -->
      <section class="container my-5">
        <div class="row text-center">
          <div class="col-md-4">
            <div class="p-4">
              <h4><i class="fas fa-plus-circle text-primary"></i> Create a DataPin</h4>
              <p>Fund your wallet and generate a DataPin with a chosen data size.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-4">
              <h4><i class="fas fa-share text-primary"></i> Share the Pin</h4>
              <p>Send the DataPin to a friend or family member via WhatsApp, SMS, or any platform of your choice.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-4">
              <h4><i class="fas fa-check-circle text-primary"></i> Redeem Instantly</h4>
              <p>The recipient enters their phone number and selects their network provider to receive the data instantly.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Features Section -->
      <section class="container my-5">
        <div class="row text-center g-4">
          <div class="col-md-4">
            <div class="card p-4 shadow-sm">
              <i class="fas fa-bolt fa-3x text-primary"></i>
              <h3 class="mt-3">Instant Gifting</h3>
              <p>Send data to anyone, anytime, with just a few clicks.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card p-4 shadow-sm">
              <i class="fas fa-clock fa-3x text-primary"></i>
              <h3 class="mt-3">Flexible Expiry</h3>
              <p>Set custom expiry dates or leave it open-ended.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card p-4 shadow-sm">
              <i class="fas fa-network-wired fa-3x text-primary"></i>
              <h3 class="mt-3">All Networks</h3>
              <p>Supports all major network providers nationwide.</p>
            </div>
          </div>
        </div>
      </section>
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