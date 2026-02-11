<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
  <title>Privacy - Recharge & Bill Payment.</title>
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
  <div class="container mt-4 mb-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="bg-white shadow-md rounded p-4">

          <h2 class="text-6 mb-3">Privacy Policy</h2>
          <p class="text-muted">Last updated: {{ date('F d, Y') }}</p>
          <hr class="mx-n4 mb-4">

          <p class="text-3">
            Tellar (“we”, “our”, or “us”) is a digital service provided by
            <strong>Intellitech Technologies Limited</strong> that enables users
            to purchase airtime, data, pay electricity bills, and manage wallet
            transactions via web, WhatsApp, and Telegram.
          </p>

          <h4 class="mt-4">1. Information We Collect</h4>
          <ul class="text-3">
            <li>Personal details such as name, phone number, and email address</li>
            <li>Account identifiers including user ID and wallet ID</li>
            <li>Transaction records (airtime, data, electricity, wallet funding)</li>
            <li>Messages sent to Tellar via WhatsApp or Telegram for service delivery</li>
            <li>Technical data such as IP address, device, and browser information</li>
          </ul>

          <h4 class="mt-4">2. How We Use Your Information</h4>
          <ul class="text-3">
            <li>To provide and maintain Tellar services</li>
            <li>To process payments and complete transactions</li>
            <li>To prevent fraud and unauthorized activities</li>
            <li>To communicate service updates and support responses</li>
            <li>To comply with legal and regulatory requirements</li>
          </ul>

          <h4 class="mt-4">3. Data Sharing</h4>
          <p class="text-3">
            We do not sell or rent your personal data. Information may be shared
            only with trusted third parties such as payment processors,
            telecommunication providers, utility providers, and infrastructure
            partners strictly for service delivery and compliance purposes.
          </p>

          <h4 class="mt-4">4. Data Security</h4>
          <p class="text-3">
            We implement industry-standard security measures including encrypted
            connections, restricted access, and secure servers to protect your
            data. While we strive to protect your information, no system is
            completely secure.
          </p>

          <h4 class="mt-4">5. Data Retention</h4>
          <p class="text-3">
            Your data is retained only for as long as necessary to provide
            services and meet legal, accounting, and regulatory obligations.
          </p>

          <h4 class="mt-4">6. Your Rights</h4>
          <ul class="text-3">
            <li>Access your personal data</li>
            <li>Request correction of inaccurate information</li>
            <li>Request deletion of your account data (where legally permitted)</li>
            <li>Withdraw consent for certain data processing</li>
          </ul>

          <h4 class="mt-4">7. Third-Party Platforms</h4>
          <p class="text-3">
            Tellar integrates with platforms such as WhatsApp, Telegram, and
            payment gateways. Your use of these services is also governed by
            their respective privacy policies.
          </p>

          <h4 class="mt-4">8. Children’s Privacy</h4>
          <p class="text-3">
            Tellar is not intended for users under the age of 18. We do not
            knowingly collect personal data from minors.
          </p>

          <h4 class="mt-4">9. Policy Updates</h4>
          <p class="text-3">
            We may update this Privacy Policy from time to time. Changes will be
            posted on this page with an updated date.
          </p>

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