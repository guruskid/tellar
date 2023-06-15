<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>Transction Details - Recharge & Bill Payment</title>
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
  {{-- <link rel="stylesheet" type="text/css" href="{{URL('vendor/intl-tel-input/css/intlTelInput.min.css')}}" /> --}}
  {{-- <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" /> --}}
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
                  <li ><a href="{{URL('/')}}">Home</a></li>
                  <li class="active"><a href="{{URL('/status')}}">Status</a></li>
                  <li ><a href="{{URL('/faq')}}">FAQS</a></li>
                  <li ><a href="{{URL('/support')}}">Support</a></li>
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
    <div id="content">
      <!-- 404
    ============================================= -->
      <section class="section">
        <div class="container">
            <div class="py-5">
              <h2 class="text-12 text-center fw-600 mb-4">Transaction Status</h2>
              <p class="text-4 text-center mb-4 mb-md-5">Check the status of your pending transactions</p>
              <form method="post">
                <div class="row justify-content-center">
                  <div class="col-sm-10 col-lg-8 col-xl-7">
                    <div class="row g-4 g-lg-0 search-input-2">
                      <div class="col-lg-9 col-xl-10 form-group">
                        <input type="text" class="form-control form-control-lg shadow" id="mobilenumber" required placeholder="Transcation ID, Phone number, Email Address">
                      </div>
                      <div class="col-lg-3 col-xl-2 form-group d-grid"> <a class="btn btn-primary shadow btn-lg" href=""><i class="fas fa-arrow-right"></i></a> </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Username</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">1</th>
                      <td>Aaron</td>
                      <td>Seth</td>
                      <td>@aaron</td>
                    </tr>
                    <tr>
                      <th scope="row">2</th>
                      <td>Daichi</td>
                      <td>Barbal</td>
                      <td>@daichi</td>
                    </tr>
                    <tr>
                      <th scope="row">3</th>
                      <td>Tabor</td>
                      <td>Guju</td>
                      <td>@tabor</td>
                    </tr>
                  </tbody>
                </table>
              </div>
          </div>
      </section>
      <!-- 404 end -->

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
  <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>