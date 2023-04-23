<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
<link href="images/favicon.png" rel="icon" />
<title>Help - Recharge & Bill Payment</title>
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
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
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
          <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="images/logo.png" alt="Tellar" width="120" /></a> </div>
          <!-- Logo end --> 
          
        </div>
        <div class="header-column justify-content-end"> 
          
          <!-- Primary Navigation
          ============================================= -->
          <nav class="primary-menu navbar navbar-expand-lg">
            <div id="header-nav" class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="active"><a href="{{URL('/')}}">Home</a></li>
                    <li ><a href="{{URL('/status')}}">Status</a></li>
                    <li ><a href="{{URL('/faq')}}">FAQs</a></li>
                    <li ><a href="{{URL('/support')}}">Support</a></li>
                </ul>
            </div>
        </nav>
          <!-- Primary Navigation end --> 
          
          <!-- Collapse Button
		  =============================== -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav"> <span></span> <span></span> <span></span> </button>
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
  
  <!-- Page Header
  ============================================= -->
  <section class="hero-wrap section">
    <div class="hero-mask opacity-8 bg-secondary"></div>
    <div class="hero-bg" style="background-image:url('./images/bg/image-2.jpg');"></div>
    <div class="hero-content my-5">
      <div class="container">
        <div class="row align-items-center text-center">
          <div class="col-12">
            <h1 class="text-10 text-white mb-3">How can we help?</h1>
          </div>
          <div class="col-md-10 col-lg-8 col-xl-7 mx-auto">
            <div class="input-group">
              <input class="form-control shadow-none border-0" type="search" id="search-input" placeholder="Search for a topic or question" value="">
              <button class="btn btn-primary shadow-none" type="button"><i class="fa fa-search"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Page Header end --> 
  
  <!-- Content
  ============================================= -->
  <div id="content"> 
    
    <!-- Main Topics
    ============================================= -->
    <section class="section py-3 mt-3 py-md-5 mt-md-5">
      <div class="container">
        <h2 class="text-9 text-center">What do you need help with?</h2>
        <p class="lead text-center mb-5">Lisque persius interesset his persequeris.</p>
        <div class="row g-4">
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-life-ring"></i></span>
                  <h5 class="mt-1">General Help</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>33 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-bolt"></i></span>
                  <h5 class="mt-1">Recharge & Bill</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>25 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-clipboard-check"></i></span>
                  <h5 class="mt-1">Booking</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>42 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-user-circle"></i></span>
                  <h5 class="mt-1">My Account</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>32 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-money-check-alt"></i></span>
                  <h5 class="mt-1">Payments</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>14 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-times-circle"></i></span>
                  <h5 class="mt-1">Cancellation</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>11 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-gift"></i></span>
                  <h5 class="mt-1">Reffral Rewards</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>9 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0">
              <div class="card-body">
                <div class="text-center my-4"> <span class="text-16 text-primary"><i class="fas fa-shield-alt"></i></span>
                  <h5 class="mt-1">Security</h5>
                </div>
              </div>
              <ul class="list-group list-group-flush border-top border-bottom">
                <a class="list-group-item list-group-item-action" href="#">Persius interesset his et</a> <a class="list-group-item list-group-item-action" href="#">Quot quidam persequeris</a> <a class="list-group-item list-group-item-action" href="#">Mutat tacimates id sit. </a>
              </ul>
              <div class="card-footer position-relative"> <a href="#" class="btn-link stretched-link"><span class="me-2"><i class="fas fa-file-alt"></i></span>18 Topics <span class="float-end"><i class="fas fa-arrow-right"></i></span></a> </div>
            </div>
          </div>
        </div>
        <div class="row g-4 pt-md-3 mt-md-4">
          <div class="col-lg-6">
            <div class="bg-white shadow-sm rounded ps-4 ps-sm-0 pe-4 py-4">
              <div class="row g-0">
                <div class="col-12 col-sm-auto text-13 text-muted d-flex align-items-center justify-content-center"> <span class="px-4 ms-3 me-2 mb-4 mb-sm-0"><i class="far fa-envelope"></i></span> </div>
                <div class="col text-center text-sm-start">
                  <div class="">
                    <h5 class="text-3 text-body">Can't find what you're looking for?</h5>
                    <p class="text-muted mb-0">We want to answer all of your queries. Get in touch and we'll get back to you as soon as we can. <a class="btn-link" href="">Contact us<span class="text-1 ms-1"><i class="fas fa-chevron-right"></i></span></a></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="bg-white shadow-sm rounded ps-4 ps-sm-0 pe-4 py-4">
              <div class="row g-0">
                <div class="col-12 col-sm-auto text-13 text-muted d-flex align-items-center justify-content-center"> <span class="px-4 ms-3 me-2 mb-4 mb-sm-0"><i class="far fa-comment-alt"></i></span> </div>
                <div class="col text-center text-sm-start">
                  <div class="">
                    <h5 class="text-3 text-body">Technical questions</h5>
                    <p class="text-muted mb-0">Have some technical questions? Hit us up on live chat or whatever. <a class="btn-link" href="">Click here<span class="text-1 ms-1"><i class="fas fa-chevron-right"></i></span></a></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Main Topics end --> 
    
    <!-- Can't find
    ============================================= --> 
    
    <!-- Can't find end --> 
    
  </div>
  <!-- Content end --> 
  
  <!-- Footer
  ============================================= -->
  <footer id="footer">
    <div class="container">
      <div class="row footer-copyright">
        <div class="col-lg align-items-center">
          <p class="copyright-text text-center text-lg-start mt-0 mb-2 mb-lg-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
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
<a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i class="fa fa-chevron-up"></i></a> 




<!-- Script --> 
<script src="vendor/jquery/jquery.min.js"></script> 
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script> 
<script src="vendor/owl.carousel/owl.carousel.min.js"></script> 
<script src="js/switcher.min.js"></script>
<script src="js/theme.js"></script>
</body>
</html>