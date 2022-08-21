<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>OTP - Recharge & Bill Payment</title>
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
<link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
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
            <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="images/logo.png" alt="Tellar" width="120" /></a> </div>
            <!-- Logo end -->

          </div>
          <div class="header-column justify-content-end">

            <!-- Primary Navigation
          ============================================= -->
          <nav class="primary-menu navbar navbar-expand-lg">
            <div id="header-nav" class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="dropdown"><a href="{{URL('/')}}">Home</a></li>
                    <li ><a href="{{URL('/status')}}">Status</a></li>
                    <li class="dropdown"><a href="{{URL('/faq')}}">FAQs</a></li>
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
                @if (Session::has('LogUser'))
                <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                  href="{{Route('account')}}">Dashboard</a></li>
                  @else
                  <li><a href="{{ Route('login')}}">Login</a> </li>
                  <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                          href="{{Route('signup')}}">Sign
                          Up</a></li>
                @endif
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
      <div class="container pt-5 pb-4">
        <div class="row">
          <div class="col-md-9 col-lg-7 col-xl-5 mx-auto">
            <div class="bg-white shadow-md rounded p-3 pt-sm-4 pb-sm-5 px-sm-5">
              <h3 class="text-center mt-3 mb-4">Two-Step Verification</h3>
              <p class="text-center"><img class="img-fluid" src="images/otp-icon.png" alt="verification"></p>
              <p class="text-muted text-3 text-center">Please enter the OTP (one time password) to verify your account.
                A Code has been sent to <span class="text-dark text-4">+1*******179</span></p>
              <form id="otp-screen" class="form-border" method="post">
                <div class="row gx-3">
                  <div class="col">
                    <input type="text" class="form-control text-center text-6 px-0 py-2" maxlength="1" required
                      autocomplete="off">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control text-center text-6 px-0 py-2" maxlength="1" required
                      autocomplete="off">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control text-center text-6 px-0 py-2" maxlength="1" required
                      autocomplete="off">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control text-center text-6 px-0 py-2" maxlength="1" required
                      autocomplete="off">
                  </div>
                </div>
                <div class="d-grid my-4">
                  <button class="btn btn-primary" type="submit">Verify</button>
                </div>
              </form>
              <p class="text-2 text-center">Not received your code? <a class="btn-link" href="#">Resend code</a></p>
              {{-- <p class="text-2 text-center mb-0"><a class="btn-link" href="#">Call me</a></p> --}}
            </div>
          </div>
        </div>
      </div>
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
        <div class="row footer-copyright">
          <div class="col-lg align-items-center">
            <p class="copyright-text text-center text-lg-start mt-0 mb-2 mb-lg-0">Copyright © {{ now()->year }}. All Rights Reserved.</p>
          </div>
          <div class="col-lg d-flex align-items-center align-items-lg-end flex-column">
            <ul class="social-icons social-icons-sm social-icons-colored">
              <li class="social-icons-facebook"><a data-bs-toggle="tooltip" href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
              <li class="social-icons-twitter"><a data-bs-toggle="tooltip" href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
              <li class="social-icons-linkedin"><a data-bs-toggle="tooltip" href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i class="fab fa-linkedin-in"></i></a></li>
              <li class="social-icons-youtube"><a data-bs-toggle="tooltip" href="http://www.youtube.com/" target="_blank" title="Youtube"><i class="fab fa-youtube"></i></a></li>
              <li class="social-icons-instagram"><a data-bs-toggle="tooltip" href="http://www.instagram.com/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a></li>
            </ul>
          </div>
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