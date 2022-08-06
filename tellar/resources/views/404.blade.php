<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>Tellar - Recharge & Bill Payment</title>
  <meta name="description" content="Quickai - Recharge & Bill Payment, Booking HTML5 Template">
  <meta name="author" content="harnishdesign.net">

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
  <link rel="stylesheet" type="text/css" href="{{URL('css/stylesheet.css')}}" />
</head>

<body>
  <!-- Preloader -->
  <div id="preloader">
    <div data-loader="dual-ring"></div>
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
              <a href="{{URL('/')}}"><img src="images/logo.png" alt="Tellar" width="127"
                  height="29" /></a>
            </div><!-- Logo end -->

          </div>

          <div class="header-column justify-content-end">

            <!-- Primary Navigation
        ============================================= -->
            <nav class="primary-menu navbar navbar-expand-lg">
              <div id="header-nav" class="collapse navbar-collapse">
                <ul class="navbar-nav">
                  <li class="dropdown"><a href="{{URL('/')}}">Home</a></li>
                  <li class="dropdown"><a href="{{URL('/faq')}}">Faq</a></li>
                  <li class="dropdown"><a href="{{URL('/support')}}">Support</a></li>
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
                <li><a href="{{ URL('/login')}}">Login</a> </li>
                <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary" href="{{URL('/signup')}}">Sign
                    Up</a></li>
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
      <!-- 404
    ============================================= -->
      <section class="section">
        <div class="container text-center">
          <h2 class="text-25 fw-600 mb-0">404</h2>
          <h3 class="text-6 fw-600 mb-3">oops! The page you requested was not found!</h3>
          <p class="text-3 text-muted">The page you are looking for was moved, removed, renamed or might never existed.
          </p>
          <a href="{{URL('/')}}" class="btn btn-primary shadow-none px-5 m-2">Home</a>
        </div>
      </section>
      <!-- 404 end -->

    </div>
    <!-- Content end -->

    <!-- Footer
  ============================================= -->
    <footer id="footer">
      <section class="section bg-white shadow-md pt-4 pb-3">
        <div class="container">
          <div class="row">
            <div class="col-sm-6 col-md-4">
              <div class="featured-box text-center">
                <div class="featured-box-icon"> <i class="fas fa-lock"></i> </div>
                <h4>100% Secure Payments</h4>
                <p>Moving your card details to a much more secured place.</p>
              </div>
            </div>
            <div class="col-sm-6 col-md-4">
              <div class="featured-box text-center">
                <div class="featured-box-icon"> <i class="fas fa-thumbs-up"></i> </div>
                <h4>Trust pay</h4>
                <p>100% Payment Protection. Easy Return Policy.</p>
              </div>
            </div>
            <div class="col-sm-6 col-md-4">
              <div class="featured-box text-center">
                <div class="featured-box-icon"> <i class="far fa-life-ring"></i> </div>
                <h4>24X7 Support</h4>
                <p>We're here to help. Have a query and need help ? <a href="{{URL('/support')}}">Click here</a></p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <div class="container">
        <div class="footer-copyright">
          <ul class="nav justify-content-center">
            <li class="nav-item"> <a class="nav-link active" href="{{URL('/about')}}">About Us</a> </li>
            <li class="nav-item"> <a class="nav-link" href="{{URL('/faq')}}">Faq</a> </li>
            <li class="nav-item"> <a class="nav-link" href="{{URL('/contact')}}">Contact</a> </li>
            <li class="nav-item"> <a class="nav-link" href="{{URL('/support')}}">Support</a> </li>
          </ul>
          <p class="copyright-text">Copyright © {{ now()->year }}. All Rights Reserved.</p>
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
  <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>