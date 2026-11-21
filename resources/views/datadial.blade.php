<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
  <title>DataDial - Tellar</title>
  <meta name="description" content="DataDial by Tellar – Run out of data? Just dial a number to get connected instantly. No airtime needed. Stay online anytime, anywhere.">
  <meta name="keywords" content="DataDial, get data without airtime, emergency data top-up, instant data recharge, dial to buy data, no airtime data purchase, mobile internet emergency, stay online without airtime, quick data solution, MTN Airtel Glo 9mobile">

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
  <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.carousel.min.css') }}" />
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

  @php
    // The DataDial phone number. Pass $datadialNumber from the controller, or set DATADIAL_NUMBER in .env.
    // (Better still: move it into config/services.php, because env() returns null once config is cached.)
    $dialNumber = trim((string) ($datadialNumber ?? config('tellar.datadial_number')));
    $dialHref = $dialNumber !== '' ? 'tel:' . preg_replace('/[^\d+]/', '', $dialNumber) : null;
  @endphp

  <!-- Document Wrapper
============================================= -->
  <div id="main-wrapper">

    <!-- Header
  ============================================= -->
    <header id="header">
      <div class="container">
        <div class="header-row">
          <div class="header-column justify-content-start">

            <!-- Logo -->
            <div class="logo">
              <a href="{{ URL('/') }}"><img src="{{ URL('/images/logo.png') }}" alt="Tellar" width="120" /></a>
            </div>
            <!-- Logo end -->

          </div>

          <div class="header-column justify-content-end">

            <!-- Primary Navigation -->
            @include('partials.public-navigation')
            <!-- Primary Navigation end -->

            <!-- Collapse Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
              <span></span> <span></span> <span></span>
            </button>
            <div class="vr mx-2 h-25 my-auto"></div>

            <!-- Login Signup -->
            <nav class="login-signup navbar navbar-expand">
              <ul class="navbar-nav">
                @guest
                  @if (Route::has('signin'))
                    <li><a href="{{ route('signin') }}">Sign In</a></li>
                  @endif

                  @if (Route::has('signup'))
                    <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                        href="{{ route('signup') }}">Sign Up</a></li>
                  @endif
                @else
                  <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                      href="{{ route('account') }}">Dashboard</a></li>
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
      <div class="container mt-5 mb-4">

        <!-- Header Section -->
        <div class="text-center mb-4">
          <h1 class="text-6 text-primary">Stay Connected with DataDial</h1>
          <p class="text-secondary">Your data, always within reach. Top up instantly, even without internet access.</p>
        </div>

        <!-- How it works -->
        <div class="bg-light rounded p-4 mb-2">
          <div class="row">
            <div class="col-12">
              <h2 class="text-5 text-dark text-center mb-3">How DataDial Works</h2>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p class="text-dark" style="text-align: justify">Out of data? No problem! With DataDial, simply call
                our dedicated number:
                @if ($dialHref)
                  <strong><a href="{{ $dialHref }}" class="text-primary">{{ $dialNumber }}</a></strong>,
                @else
                  <strong>(number coming soon)</strong>,
                @endif
                and 500MB will be automatically allocated to your phone, deducted directly from your Tellar wallet.</p>
            </div>
            <div class="col-md-6">
              <p class="text-dark" style="text-align: justify">Prefer a different data size? You can customize your
                default allocation in advance to suit your needs. DataDial is fast, reliable, and ensures you're
                always online, no matter where you are. Even if your wallet balance isn't enough for 500MB,
                DataDial will automatically allocate data equivalent to your balance, provided your balance is
                above 100 Naira.</p>
            </div>
          </div>
        </div>

        <!-- Benefits -->
        <div class="bg-secondary text-white rounded p-3">
          <div class="row g-3">
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>Automatic Allocation</h4>
                <p>Get 500MB instantly, or set a custom data size to match your preferences.</p>
              </div>
            </div>
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>No Internet Needed</h4>
                <p>Top up your data offline with just a phone call and funds in your Tellar wallet.</p>
              </div>
            </div>
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>Reliable &amp; Fast</h4>
                <p>Never worry about delays. Data is allocated instantly to keep you connected.</p>
              </div>
            </div>
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>Secure Transactions</h4>
                <p>Experience safe and seamless transactions backed by Tellar's secure platform.</p>
              </div>
            </div>
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>Nationwide Coverage</h4>
                <p>Use DataDial anywhere in the country, ensuring uninterrupted connectivity.</p>
              </div>
            </div>
            <div class="col-md-4 text-center">
              <div class="p-3 border rounded bg-white text-dark h-100">
                <i class="far fa-check-circle text-primary fa-2x mb-2"></i>
                <h4>Customizable Preferences</h4>
                <p>Set a default data size for personalized and hassle-free top-ups.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Call-to-Action -->
        <div class="text-center py-3 mt-3">
          <h2 class="text-5 text-primary">Ready to Stay Connected?</h2>
          <p class="text-secondary">Activate DataDial today and never be disconnected again.</p>

          @if ($dialHref)
            <a href="{{ $dialHref }}" class="btn btn-primary btn-lg m-1"><i class="fas fa-phone-alt me-1"></i> Call Now: {{ $dialNumber }}</a>
          @else
            <p class="text-muted mb-2">The DataDial number will be announced soon.</p>
          @endif

          @guest
            @if (Route::has('signup'))
              <a href="{{ route('signup') }}" class="btn btn-outline-primary btn-lg m-1">Create an account</a>
            @endif
          @endguest
        </div>

      </div>
    </div>
    <!-- Content end -->

    <!-- Footer
  ============================================= -->
    <footer id="footer">
      <div class="container">
        <div class="footer-copyright">
          <p class="copyright-text">Copyright &copy; 2020 - {{ now()->year }}. All Rights Reserved.</p>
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
  <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
  <script src="{{ URL('js/theme.js') }}"></script>
</body>

</html>