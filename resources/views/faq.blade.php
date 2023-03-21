<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon" />
  <title>FAQ - Recharge & Bill Payment</title>
  <meta name="description" content="Tellar - Recharge & Bill Payment.">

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
                <li ><a href="{{URL('/')}}">Home</a></li>
                <li ><a href="{{URL('/status')}}">Status</a></li>
                <li class="active"><a href="{{URL('/faq')}}">FAQs</a></li>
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
        <div class="bg-white shadow-md rounded p-4">
          <h3 class="text-6 mb-4">Get answers to your queries</h3>
          <hr class="mx-n4 mb-4">
          <div class="row">
            <div class="col-md-3">
              <h3 class="text-5 fw-400">Recharge & Bill</h3>
            </div>
            <div class="col-md-9">
              <div class="accordion accordion-flush" id="accordion">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">Recharge not done but my money
                      deducted.</button>
                  </h2>
                  <div id="faq1" class="accordion-collapse collapse" aria-labelledby="heading1"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Lisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">I was recharging and got this
                      message: ‘Pending State’</button>
                  </h2>
                  <div id="faq2" class="accordion-collapse collapse" aria-labelledby="heading2"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Iisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">I was not able to
                      recharge</button>
                  </h2>
                  <div id="faq3" class="accordion-collapse collapse" aria-labelledby="heading3"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">I recharged on a wrong
                      number.</button>
                  </h2>
                  <div id="faq4" class="accordion-collapse collapse" aria-labelledby="heading4"
                    data-bs-parent="#accordion">
                    <div class="accordion-body"> Iisque Anim pariatur cliche reprehenderit, enim eiusmod high life
                      accusamus terry richardson ad squid. </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-md-3">
              <h3 class="text-5 fw-400">Booking</h3>
            </div>
            <div class="col-md-9">
              <div class="accordion accordion-flush" id="accordionBooking">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">How can i cancel my
                      booking?</button>
                  </h2>
                  <div id="faq5" class="accordion-collapse collapse" aria-labelledby="heading5"
                    data-bs-parent="#accordionBooking">
                    <div class="accordion-body"> Lisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">How do I print my e-ticket?
                    </button>
                  </h2>
                  <div id="faq6" class="accordion-collapse collapse" aria-labelledby="heading6"
                    data-bs-parent="#accordionBooking">
                    <div class="accordion-body"> Iisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet.</div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq7" aria-controls="faq7">Do I need an ID Proof while booking a train
                      ticket?</button>
                  </h2>
                  <div id="faq7" class="accordion-collapse collapse" aria-labelledby="heading7"
                    data-bs-parent="#accordionBooking">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8"> Why are seats priced
                      differently on the same bus?</button>
                  </h2>
                  <div id="faq8" class="accordion-collapse collapse" aria-labelledby="heading8"
                    data-bs-parent="#accordionBooking">
                    <div class="accordion-body"> Iisque Anim pariatur cliche reprehenderit, enim eiusmod high life
                      accusamus terry richardson ad squid. </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-md-3">
              <h3 class="text-5 fw-400">Payments</h3>
            </div>
            <div class="col-md-9">
              <div class="accordion accordion-flush" id="accordionPayments">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading9">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq9" aria-expanded="false" aria-controls="faq9">How do I pay?</button>
                  </h2>
                  <div id="faq9" class="accordion-collapse collapse" aria-labelledby="heading9"
                    data-bs-parent="#accordionPayments">
                    <div class="accordion-body"> Lisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading10">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq10" aria-expanded="false" aria-controls="faq10">How do I pay using a
                      credit/debit card?</button>
                  </h2>
                  <div id="faq10" class="accordion-collapse collapse" aria-labelledby="heading10"
                    data-bs-parent="#accordionPayments">
                    <div class="accordion-body"> Iisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading11">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq11" aria-expanded="false" aria-controls="faq11">Can I use my bank's Internet
                      Banking feature to make a payment?</button>
                  </h2>
                  <div id="faq11" class="accordion-collapse collapse" aria-labelledby="heading11"
                    data-bs-parent="#accordionPayments">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading12">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq12" aria-expanded="false" aria-controls="faq12">Are there any hidden charges
                      (Octroi or Tax)? </button>
                  </h2>
                  <div id="faq12" class="accordion-collapse collapse" aria-labelledby="heading12"
                    data-bs-parent="#accordionPayments">
                    <div class="accordion-body"> Iisque Anim pariatur cliche reprehenderit, enim eiusmod high life
                      accusamus terry richardson ad squid. </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-md-3">
              <h3 class="text-5 fw-400">My Account</h3>
            </div>
            <div class="col-md-9">
              <div class="accordion accordion-flush" id="accordionAccount">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading13">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq13" aria-expanded="false" aria-controls="faq13">Is there any registration
                      fee?</button>
                  </h2>
                  <div id="faq13" class="accordion-collapse collapse" aria-labelledby="heading13"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Iisque persius interesset his et, in quot quidam persequeris vim, ad
                      mea essent possim iriure. Mutat tacimates id sit. Ridens mediocritatem ius an, eu nec magna
                      imperdiet. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading14">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq14" aria-expanded="false" aria-controls="faq14">Is my account information
                      safe?</button>
                  </h2>
                  <div id="faq14" class="accordion-collapse collapse" aria-labelledby="heading14"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading15">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq15" aria-expanded="false" aria-controls="faq15">How does it work?</button>
                  </h2>
                  <div id="faq15" class="accordion-collapse collapse" aria-labelledby="heading15"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Iisque Anim pariatur cliche reprehenderit, enim eiusmod high life
                      accusamus terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading16">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq16" aria-expanded="false" aria-controls="faq16">I did not receive the
                      cashback</button>
                  </h2>
                  <div id="faq16" class="accordion-collapse collapse" aria-labelledby="heading16"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading17">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq17" aria-expanded="false" aria-controls="faq17">Forgot my password! What
                      next?</button>
                  </h2>
                  <div id="faq17" class="accordion-collapse collapse" aria-labelledby="heading17"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading18">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq18" aria-expanded="false" aria-controls="faq18">Closing Your Account</button>
                  </h2>
                  <div id="faq18" class="accordion-collapse collapse" aria-labelledby="heading18"
                    data-bs-parent="#accordionAccount">
                    <div class="accordion-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus
                      terry richardson ad squid. </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="text-center my-3 my-md-5">
            <p class="text-4 mb-3">Can't find what you're looking for? Our customer care team are here to help</p>
            <a href="{{URL('/support')}}" class="btn btn-primary">Contact Customer Care</a>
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