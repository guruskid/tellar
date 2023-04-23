<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>Support - Recharge & Bill Payment.</title>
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

    <!-- Content
  ============================================= -->
    <div id="content">
      <div class="container mt-4">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="bg-white shadow-md rounded p-4">
              <h2 class="text-6 mb-4">Send a Request</h2>
              <hr class="mx-n4 mb-4">
              <p class="text-3">Please fill out the form below. we will get back to you within a couple of hours.</p>
              <form id="recharge-bill" method="post">
                <div class="mb-3">
                  <label class="form-label" for="subject">Subject</label>
                  <select class="form-select" id="subject" required="">
                    <option value="">Select Your Subject</option>
                    <option>Recharge & Bill</option>
                    <option>Booking</option>
                    <option>Account</option>
                    <option>Payment</option>
                    <option>Other</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="yourName">Your Name</label>
                  <input type="text" class="form-control" id="yourName" required placeholder="Enter Your Name">
                </div>
                <div class="mb-3">
                  <label class="form-label" for="yourEmail">Your Email</label>
                  <input type="email" class="form-control" id="yourEmail" required placeholder="Enter Email Id">
                </div>
                <div class="mb-3">
                  <label class="form-label" for="mobileNumber">Mobile Number</label>
                  <input type="text" class="form-control" data-bv-field="number" id="mobileNumber" required
                    placeholder="Enter Mobile Number">
                </div>
                <div class="mb-3">
                  <label class="form-label" for="yourProblem">Your Query</label>
                  <textarea class="form-control" rows="5" id="yourProblem" required
                    placeholder="Specify your query"></textarea>
                </div>
                <button class="btn btn-primary" type="submit">Submit</button>
              </form>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="bg-white shadow-md rounded p-4">
              <h2 class="text-6 mb-4">FAQ</h2>
              <hr class="mx-n4 mb-4">
              <div class="accordion accordion-flush mt-n3" id="accordion">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1"
                      aria-expanded="true" aria-controls="collapse1">How can I make a account?</button>
                  </h2>
                  <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Lisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Is there any
                      registration fee?</button>
                  </h2>
                  <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Iisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Is my account
                      information safe?</button>
                  </h2>
                  <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">How does it
                      work?</button>
                  </h2>
                  <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Iisque Anim pariatur cliche reprehenderit, enim eiusmod high life
                      accusamus terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">I did not receive the
                      cashback</button>
                  </h2>
                  <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">Forgot my password!
                      What next?</button>
                  </h2>
                  <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">Closing Your
                      Account</button>
                  </h2>
                  <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
              </div>
              <hr class="mx-n4">
              <div class="d-grid"><a href="{{URL('/faq')}}" class="btn btn-link btn-sm"><u>Click Here for more FAQ</u></a>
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
  <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
      class="fa fa-chevron-up"></i></a>

  <!-- Script -->
  <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
  <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>