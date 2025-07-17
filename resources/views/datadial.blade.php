<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>Data Dial - Recharge & Bill Payment.</title>
  <meta name="description" content="DataDial by Tellar – Run out of data? Just dial a number to get connected instantly. No airtime needed. Stay online anytime, anywhere.">
  <meta name="keywords" content="DataDial, get data without airtime, emergency data top-up, instant data recharge, dial to buy data, no airtime data purchase, mobile internet emergency, stay online without airtime, quick data solution, MTN Airtel Glo 9mobile">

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
      <div class="text-center mb-4">
          <h1 class="text-6 text-primary">Stay Connected with DataDial</h1>
          <p class="text-secondary">Your data, always within reach. Top up instantly, even without internet access.</p>
      </div>

      <!-- Feature Introduction Section with Image at the Top -->
      <div class="bg-light rounded p-4 mb-2">
          <div class="row">
              <div class="col-12">
                  <h2 class="text-5 text-dark text-center mb-3">How DataDial Works</h2>
              </div>
          </div>
          <div class="row">
              <!-- Left Column: Text Content -->
              <div class="col-md-6">
                  <p class="text-dark" style="text-align: justify">Out of data? No problem! With DataDial, simply call
                      our dedicated number: <strong><a href="tel:+N/A"
                              class="text-primary">N/A</a></strong>, and 500MB will be automatically allocated
                      to your phone, deducted directly from your Tellar wallet.</p>
              </div>
              <!-- Right Column: Image -->
              <div class="col-md-6">
                  <p class="text-dark" style="text-align: justify">Prefer a different data size? You can customize your
                      default allocation in advance to suit your needs. DataDial is fast, reliable, and ensures you're
                      always online, no matter where you are. Even if your wallet balance isn't enough for 1GB,
                      DataDial will automatically allocate data equivalent to your balance, provided your balance is
                      above 100 Naira.</p>
              </div>
          </div>
      </div>

      <!-- Benefits Section with Horizontal Layout and Icons -->
      <div class="bg-secondary text-white rounded p-3">
          <div class="row g-3">
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>Automatic Allocation</h4>
                      <p>Get 500MB instantly, or set a custom data size to match your preferences.</p>
                  </div>
              </div>
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>No Internet Needed</h4>
                      <p>Top up your data offline with just a phone call and funds in your Tellar wallet.</p>
                  </div>
              </div>
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>Reliable & Fast</h4>
                      <p>Never worry about delays. Data is allocated instantly to keep you connected.</p>
                  </div>
              </div>
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>Secure Transactions</h4>
                      <p>Experience safe and seamless transactions backed by Tellar's secure platform.</p>
                  </div>
              </div>
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>Nationwide Coverage</h4>
                      <p>Use DataDial anywhere in the country, ensuring uninterrupted connectivity.</p>
                  </div>
              </div>
              <div class="col-md-4 text-center">
                  <div class="p-3 border rounded bg-white text-dark">
                      <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                      <h4>Customizable Preferences</h4>
                      <p>Set a default data size for personalized and hassle-free top-ups.</p>
                  </div>
              </div>
          </div>
      </div>

      <!-- Call-to-Action Section -->
      <div class="text-center py-3 mt-3">
          <h2 class="text-5 text-primary">Ready to Stay Connected?</h2>
          <p class="text-secondary">Activate DataDial today and never be disconnected again.</p>
          <a href="tel:+N/A" class="btn btn-primary btn-lg">Call Now: N/A</a>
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