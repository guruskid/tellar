<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>Contact Us - Recharge & Bill Payment</title>
  <meta name="description" content="Tellar - Recharge & Bill Payment">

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
              <a href="{{ URL('/')}}"><img src="images/logo.png" alt="Tellar" width="120" /></a>
            </div><!-- Logo end -->

          </div>

          <div class="header-column justify-content-end">

            <!-- Primary Navigation
        ============================================= -->
        <nav class="primary-menu navbar navbar-expand-lg">
            <div id="header-nav" class="collapse navbar-collapse">
              <ul class="navbar-nav">
                <li><a href="{{URL('/')}}">Home</a></li>
                <li><a href="{{URL('/status')}}">Status</a></li>
                <li><a href="{{URL('/faq')}}">FAQs</a></li>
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
      <div class="container mt-4">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="bg-white shadow-md rounded h-100 p-3">
              <iframe class="h-100 w-100"
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3151.840107317064!2d144.955925!3d-37.817214!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sin!4v1530885071349"
                allowfullscreen></iframe>
            </div>
          </div>
          <div class="col-md-6">
            <div class="bg-white shadow-md rounded p-4">
              <h2 class="text-6 mb-4">Get in touch</h2>
              <hr class="mx-n4 mb-4">
              <p class="text-3">For Customer Support and Query, Get in touch with us</p>
              <div class="featured-box style-1">
                <div class="featured-box-icon text-primary"> <i class="fas fa-map-marker-alt"></i></div>
                <h3>Quickai Inc.</h3>
                <p>4th Floor, Plot No.22, Above Public Park<br>
                  145 Murphy Canyon Rd.<br>
                  Suite 100-18<br>
                  San Diego CA 2028 </p>
              </div>
              <div class="featured-box style-1">
                <div class="featured-box-icon text-primary"> <i class="fas fa-phone"></i> </div>
                <h3>Telephone</h3>
                <p>(+060) 9898980098, (+060) 8898880088</p>
              </div>
              <div class="featured-box style-1">
                <div class="featured-box-icon text-primary"> <i class="fas fa-envelope"></i> </div>
                <h3>Business Inquiries</h3>
                <p>info@quickai.com</p>
              </div>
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