<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>Reset Password - Recharge & Bill Payment</title>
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
                    <li class="dropdown"><a href="{{URL('/')}}">Home</a></li>
                    <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                    <li ><a href="{{URL('/status')}}">Status</a></li>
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
          <div class="col-md-9 col-lg-7 col-xl-5 mx-auto">
            <div class="bg-white shadow-md rounded p-3 pt-sm-4 pb-sm-5 px-sm-5">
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
              <h3 class="text-center mt-3 mb-4">Reset your password?</h3>
              <p class="text-center text-3 text-muted">Enter your New Password that you want to Use.</p>
              <form action="{{ Route('reset') }}" class="form-border" method="post">
                @csrf
                <div class="mb-3">
                  <input type="hidden" name="id" value="{{$id}}}">
                  <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    placeholder="Password">
                    <span class="text-danger">{{$errors->first('password')}}</span>
                </div>
                <div class="mb-3">
                  <input type="password" name="passwordConfirm" class="form-control @error('passwordConfirm') is-invalid @enderror" id="passwordConfirm"
                    placeholder="Confirm Password">
                    <span class="text-danger">{{$errors->first('passwordConfirm')}}</span>
                </div>
                <div class="d-grid my-4">
                  <button class="btn btn-primary" type="submit">Save</button>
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