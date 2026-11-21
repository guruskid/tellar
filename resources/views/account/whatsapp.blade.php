<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>WhatsApp Check - Recharge & Bill Payment</title>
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
<style>
  .whatsapp-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
  .whatsapp-hero h1 { color: #fff !important; }
  .whatsapp-hero .text-muted { color: rgba(255,255,255,.76) !important; }
  .whatsapp-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
  .whatsapp-card { border: 1px solid #e6ebf2; }
  .whatsapp-step { width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; flex: 0 0 2rem; border-radius: 50%; background: #eaf3fc; color: #2469a8; font-weight: 600; }
  .whatsapp-number-input { min-height: 48px; }
</style>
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
        @include('partials.public-navigation')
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
      <div class="container pt-5 pb-4">
        <div class="row">
          <aside class="col-lg-3 mb-4">
            @include('account.partials.admin-navigation', ['active' => 'whatsapp'])
          </aside>
          <div class="col-lg-9">
            <div class="whatsapp-hero shadow-md rounded p-4 p-md-5 mb-4">
              <div class="d-flex align-items-center gap-3">
                <span class="whatsapp-mark"><i class="fab fa-whatsapp fa-lg" aria-hidden="true"></i></span>
                <div>
                  <h1 class="h2 mb-1">WhatsApp</h1>
                  <p class="text-muted mb-0">Connect a number to manage your Tellar account through chat.</p>
                </div>
              </div>
            </div>

            <div class="whatsapp-card bg-white shadow-md rounded p-4 p-md-5">
              @if (Session::has('success'))
                  <div class="alert alert-success">
                    {{ Session::get('success') }}
                  </div>
              @endif

              @if (Session::has('error'))
                  <div class="alert alert-danger">
                    {{ Session::get('error') }}
                  </div>
              @endif

              @if (Session::has('message'))
                  <div class="alert alert-warning">
                    {{ Session::get('message') }}
                  </div>
              @endif

              @if (Auth::user()->is_whatsapp_verified && Auth::user()->whatsappNumber)
                <div class="alert alert-success d-flex align-items-start gap-2">
                  <i class="fas fa-circle-check mt-1" aria-hidden="true"></i>
                  <div>
                    <strong>WhatsApp is connected</strong>
                    <div class="small">Verified number: {{ Auth::user()->whatsappNumber }}</div>
                  </div>
                </div>
                <h2 class="h5 mb-1">Change your WhatsApp number</h2>
                <p class="text-muted mb-4">Enter a new WhatsApp-enabled number. We’ll send an OTP to verify it before updating your account.</p>
              @else
                <h2 class="h5 mb-1">Connect your number</h2>
                <p class="text-muted mb-4">Enter a WhatsApp-enabled number. We’ll send a one-time password to verify ownership.</p>
              @endif

              <div class="d-flex flex-column gap-3 mb-4">
                <div class="d-flex align-items-center gap-2"><span class="whatsapp-step">1</span><span class="small">Enter your WhatsApp number</span></div>
                <div class="d-flex align-items-center gap-2"><span class="whatsapp-step">2</span><span class="small">Verify the six-digit code sent to WhatsApp</span></div>
              </div>

              <form action="{{Route('whatsappcheck')}}" method="post">
                @csrf
                <div class="mb-3">
                  <label class="form-label fw-semibold" for="whatsapp-number">WhatsApp number</label>
                  <input id="whatsapp-number" type="tel" inputmode="numeric" autocomplete="tel" maxlength="11" pattern="[0-9]{11}" title="Enter an 11-digit number" class="whatsapp-number-input form-control @error('number') is-invalid @enderror" name="number" placeholder="08012345678" value="{{ old('number') }}" required>
                  @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  <div class="form-text">Use the 11-digit local number, including the leading 0.</div>
                </div>
                <div class="d-grid d-sm-flex justify-content-sm-end mt-4">
                  <button class="btn btn-primary px-4" type="submit"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Send verification code</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Content end -->

    <!-- Footer
  ============================================= -->
    @include('account.partials.footer')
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