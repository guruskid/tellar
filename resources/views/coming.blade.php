<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
<link href="{{ URL("images/favicon.png")}}" rel="icon" type='image/x-icon'/>
<title>Something Hooge!</title>
<meta name="description" content="Tellar - Recharge & Bill Payment">

<!-- Web Fonts
============================================= -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Stylesheet
============================================= -->
<link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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

<div id="main-wrapper" class="h-100"> 
  <!-- Header
  ============================================= -->
  <header id="header" class="bg-transparent header-text-light border-0 py-4">
    <div class="container">
      <div class="header-row">
        <div class="header-column justify-content-start"> 
          <!-- Logo
          ============================= -->
          <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{URL("images/logo.png")}}" alt="Tellar" width="120" /></a> </div>
          <!-- Logo end --> 
        </div>
        {{-- <div class="header-column justify-content-end">
          <div class="d-flex flex-column">
            <ul class="social-icons social-icons-colored justify-content-center">
              <li class="social-icons-twitter"><a data-bs-toggle="tooltip" href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
              <li class="social-icons-facebook"><a data-bs-toggle="tooltip" href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
              <li class="social-icons-google"><a data-bs-toggle="tooltip" href="http://www.google.com/" target="_blank" title="Google"><i class="fab fa-google"></i></a></li>
              <li class="social-icons-instagram"><a data-bs-toggle="tooltip" href="http://www.instagram.com/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a></li>
            </ul>
          </div>
        </div> --}}
      </div>
    </div>
  </header>
  <!-- Header End -->
  
  <section class="d-flex flex-column min-vh-100">
    <div class="container text-center my-auto py-5">
      <div class="row mt-5">
        <div class="col-lg-10 mx-auto">
          <h1 class="text-muted text-8">Stay focused, expect something</h1>
          <h1 class="text-25 fw-800">HOOGE!!</h1>
          <div class="text-8 text-white rounded d-inline-block bg-danger fw-600 py-3 px-4 mb-5">is coming soon.</div>
          {{-- <h2 class="text-10 mb-5">Our new <u class="text-primary">Recharge</u> & <u class="text-primary">Bill Payment</u> and <u class="text-primary">Booking</u> website is on its way.</h2> --}}
        </div>
      </div>
      {{-- <div class="row">
        <div class="col-md-8 col-lg-6 col-xl-5 mx-auto">
          <h3 class="text-5 text-dark fw-400 mb-3">Get notified when we launch</h3>
          <form method="post">
            <div class="input-group">
              <input type="email" class="form-control" id="emailAddress" required placeholder="Email address">
              <button class="btn btn-primary px-4 shadow-none" type="submit">Subscribe</button>
            </div>
          </form>
        </div>
      </div> --}}
    </div>
    <div class="container-fluid shadow bg-white py-2">
      <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
    </div>
  </section>
</div>

<!-- Back to Top
============================================= --> 
<a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i class="fa fa-chevron-up"></i></a> 


<!-- Script --> 
<script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
<script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL('js/theme.js')}}"></script>
</body>
</html>