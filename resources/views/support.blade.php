<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>Support - Recharge & Bill Payment.</title>
  <meta name="description" content="Tellar Support – Get help with airtime, data, and bill payments. Contact customer support via chat, WhatsApp, or email for quick assistance.">
  <meta name="keywords" content="Tellar support, customer service, help center, contact Tellar, airtime recharge issues, data top-up support, electricity bill payment help, WhatsApp support, resolve transaction issues, Tellar customer care, payment troubleshooting, TalkCash support, DataPin help, DataDial assistance">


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
                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" href="#">Features</a>
                        <ul class="dropdown-menu">
                            <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                            <li><a href="{{URL('/datapin')}}">DataPin</a></li>
                            <li><a href="{{URL('/esim')}}">E-sim</a></li>
                        </ul>
                    </li>

                    <li><a href="{{URL('/status')}}">Status</a></li>
                    <li class="active"><a href="{{URL('/support')}}">Support</a></li>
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
        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white shadow-md rounded p-4">

                        <h2 class="text-6 mb-3">Send a Request</h2>
                        <hr class="mx-n4 mb-4">
                        <p class="text-3">Please fill out the form below. We will get back to you within a couple of
                            hours.</p>

                        <form id="recharge-bill" method="post" action="{{ Route('support') }}">
                            @csrf

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="yourName">Your Name</label>
                                    @if (Auth::user())
                                    <input type="text" name="yourName"
                                        value="{{ ucfirst(Auth::user()->fName) }} {{ ucfirst(Auth::user()->lName) }}"
                                        readonly class="form-control">
                                    @else
                                    <input type="text" class="form-control" id="yourName" name="yourName" required
                                        placeholder="Enter Your Name">
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="subject">Subject</label>
                                    <select class="form-control" name="subject" id="subject" required>
                                        <option disabled selected>Select Your Subject</option>
                                        <option value="Recharge & Bill">Recharge & Bill</option>
                                        <option value="Account">Account</option>
                                        <option value="Payment">Payment</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="yourEmail">Your Email</label>
                                    @if (Auth::user())
                                    <input type="text" name="yourEmail" value="{{ Auth::user()->email }}" readonly
                                        class="form-control">
                                    @else
                                    <input type="email" class="form-control" id="yourEmail" name="yourEmail" required
                                        placeholder="Enter Your Email">
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="mobileNumber">Mobile Number</label>
                                    @if (Auth::user())
                                    <input type="text" name="mobileNumber" value="{{ Auth::user()->number }}" readonly
                                        class="form-control">
                                    @else
                                    <input type="text" class="form-control" id="mobileNumber" name="mobileNumber"
                                        required placeholder="Enter Mobile Number">
                                    @endif
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="yourProblem">Your Query</label>
                                    <textarea class="form-control" name="yourProblem" id="yourProblem" rows="5" required
                                        placeholder="Specify your query"></textarea>
                                </div>

                                <!-- reCAPTCHA -->
                                <div class="col-12">
                                    {!! NoCaptcha::display() !!}
                                    @error('g-recaptcha-response')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <button class="btn btn-primary mt-3" type="submit">Submit</button>

                        </form>

                        {!! NoCaptcha::renderJs() !!}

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