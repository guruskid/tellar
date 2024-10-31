<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Payment - Recharge & Bill Payment, Booking HTML5 Template</title>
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
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.theme.default.min.css')}}" />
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
                            <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a>
                        </div><!-- Logo end -->

                    </div>

                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
        ============================================= -->
                        <nav class="primary-menu navbar navbar-expand-lg">
                            <div id="header-nav" class="collapse navbar-collapse">
                                <ul class="navbar-nav">
                                    <li class="active"><a href="{{URL('/')}}">Home</a></li>
                                    <li><a href="{{URL('/status')}}">Status</a></li>
                                    <li><a href="{{URL('/faq')}}">FAQs</a></li>
                                    <li><a href="{{URL('/support')}}">Support</a></li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button
    =============================== -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <!-- Login Signup
    =============================== -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li><a href="{{ URL('signin')}}">Sign In</a> </li>
                                <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary"
                                        href="{{URL('signup')}}">Sign
                                        Up</a></li>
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
            <div class="container">
                <div class="row my-5">
                    <div class="col-lg-11 mx-auto">
                        <!-- Steps Progress bar
        ============================================= -->
                        <div class="row widget-steps justify-content-center">
                            <div class="col-3 step complete">
                                <div class="step-name">Summary</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="recharge-order-summary.html" class="step-dot"></a>
                            </div>
                            <div class="col-3 step active">
                                <div class="step-name">Payment</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="#" class="step-dot"></a>
                            </div>
                            <div class="col-3 step disabled">
                                <div class="step-name">Done</div>
                                <div class="progress">
                                    <div class="progress-bar"></div>
                                </div>
                                <a href="#" class="step-dot"></a>
                            </div>
                        </div>
                        <!-- Steps Progress bar end -->

                    </div>
                    <div class="col-lg-12 text-center mt-5">
                        <h2 class="text-8">Select a Payment Mode</h2>
                    </div>
                    <div class="col-lg-10 mx-auto mt-3">
                        <div class="bg-white shadow-sm rounded p-4 p-lg-5">
                            <div class="row gx-5">
                                <div class="col-md-7 col-lg-7 order-1 order-md-0">
                                    <ul class="nav nav-tabs mb-4 nav-fill" id="myTab" role="tablist">
                                        <li class="nav-item"> <a class="nav-link text-4 lh-lg active" id="first-tab"
                                                data-bs-toggle="tab" href="#firstTab" role="tab"
                                                aria-controls="firstTab" aria-selected="true">Credit/Debit Cards</a>
                                        </li>
                                        <li class="nav-item"> <a class="nav-link text-4 lh-lg" id="second-tab"
                                                data-bs-toggle="tab" href="#secondTab" role="tab"
                                                aria-controls="secondTab" aria-selected="false">PayPal</a> </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContentVertical">
                                        <!-- Cards Details
                ============================================= -->
                                        <div class="tab-pane fade show active" id="firstTab" role="tabpanel"
                                            aria-labelledby="first-tab">
                                            <h3 class="text-5 mb-4">Enter Card Details</h3>
                                            <form id="payment" method="post">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label" for="cardNumber">Enter Debit / Credit
                                                            Card Number</label>
                                                        <input type="text" class="form-control"
                                                            data-bv-field="cardnumber" id="cardNumber" required
                                                            placeholder="Card Number">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div>
                                                            <label class="form-label" for="expiryMonth">Expiry
                                                                Month</label>
                                                            <select id="expiryMonth" class="form-select" required="">
                                                                <option value="">Expiry Month</option>
                                                                <option value="1">January</option>
                                                                <option value="2">February</option>
                                                                <option value="3">March</option>
                                                                <option value="1">April</option>
                                                                <option value="1">May</option>
                                                                <option value="1">June</option>
                                                                <option value="1">July</option>
                                                                <option value="1">August</option>
                                                                <option value="1">September</option>
                                                                <option value="1">October</option>
                                                                <option value="1">November</option>
                                                                <option value="1">December</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div>
                                                            <label class="form-label" for="expiryYear">Expiry
                                                                Year</label>
                                                            <select id="expiryYear" class="form-select" required="">
                                                                <option value="">Expiry Year</option>
                                                                <option>2018</option>
                                                                <option>2019</option>
                                                                <option>2020</option>
                                                                <option>2021</option>
                                                                <option>2022</option>
                                                                <option>2023</option>
                                                                <option>2024</option>
                                                                <option>2025</option>
                                                                <option>2026</option>
                                                                <option>2027</option>
                                                                <option>2028</option>
                                                                <option>2029</option>
                                                                <option>2030</option>
                                                                <option>2031</option>
                                                                <option>2032</option>
                                                                <option>2033</option>
                                                                <option>2034</option>
                                                                <option>2035</option>
                                                                <option>2036</option>
                                                                <option>2037</option>
                                                                <option>2038</option>
                                                                <option>2039</option>
                                                                <option>2040</option>
                                                                <option>2041</option>
                                                                <option>2042</option>
                                                                <option>2043</option>
                                                                <option>2044</option>
                                                                <option>2045</option>
                                                                <option>2046</option>
                                                                <option>2047</option>
                                                                <option>2048</option>
                                                                <option>2049</option>
                                                                <option>2050</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label class="form-label" for="cvvNumber">CVV</label>
                                                        <input type="text" class="form-control"
                                                            data-bv-field="cvvnumber" id="cvvNumber" required
                                                            placeholder="CVV Number">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label" for="cardHolderName">Card Holder
                                                            Name</label>
                                                        <input type="text" class="form-control"
                                                            data-bv-field="cardholdername" id="cardHolderName" required
                                                            placeholder="Card Holder Name">
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-check">
                                                            <input id="save-card" name="savecard"
                                                                class="form-check-input" type="checkbox">
                                                            <label class="form-check-label" for="save-card">Save my card
                                                                Details.</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 d-grid"> <a class="btn btn-primary"
                                                            href="{{URL('recharge-payment-success')}}">Proceed to Pay
                                                            $135</a> </div>
                                                </div>
                                            </form>
                                        </div>
                                        <!-- Cards Details end -->

                                        <!-- Pay via Paypal
                ============================================= -->
                                        <div class="tab-pane fade" id="secondTab" role="tabpanel"
                                            aria-labelledby="second-tab">
                                            <div class="text-center"> <img class="img-fluid"
                                                    src="images/paypal-logo.png" alt="Paypal Logo"
                                                    title="Pay easily, fast and secure with PayPal.">
                                                <p class="lead">Pay easily, fast and secure with PayPal.</p>
                                            </div>
                                            <p class="alert alert-info mb-4"><i class="fas fa-info-circle"></i> You will
                                                be redirected to
                                                PayPal to complete your payment securely.</p>
                                            <div class="d-grid"><a
                                                    class="btn btn-primary d-flex align-items-center justify-content-center"
                                                    href="{{URL('recharge-payment-success')}}"><i
                                                        class="fab fa-paypal fa-2x me-2"></i> Pay via
                                                    PayPal</a></div>
                                        </div>
                                        <!-- Pay via Paypal end -->
                                    </div>
                                </div>
                                <div class="col-md-5 col-lg-5 order-0 order-md-1">

                                    <!-- Payable Amount
                ============================================= -->
                                    <div class="bg-light-2 rounded p-4 mb-4">
                                        <h3 class="text-5 mb-4">Payable Amount</h3>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">Amount <span
                                                    class="float-end text-4 fw-500 text-dark">$150</span></li>
                                            <li class="mb-2">Discount <span class="text-success">(10% Off!)</span> <span
                                                    class="float-end text-4 fw-500 text-dark">-$15</span></li>
                                        </ul>
                                        <hr>
                                        <div class="text-dark text-4 fw-500 py-1"> Total Amount<span
                                                class="float-end text-7">$135</span>
                                        </div>
                                    </div>
                                    <!-- Payable Amount end -->

                                    <!-- Pay via Paypal
                ============================================= -->
                                    <div class="bg-light-2 rounded p-4 d-none d-md-block">
                                        <h3 class="text-5 mb-3">We value your Privacy.</h3>
                                        <p class="mb-0">We will not sell or distribute your information. Read our <a
                                                href="#">Privacy
                                                Policy</a>.</p>
                                    </div>
                                    <!-- Cards Details end -->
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
                            <p class="copyright-text text-center text-lg-start mt-0 mb-2 mb-lg-0">Copyright ©
                                {{ now()->year }}. All Rights Reserved.</p>
                        </div>
                        <div class="col-lg d-flex align-items-center align-items-lg-end flex-column">
                            <ul class="social-icons social-icons-sm social-icons-colored">
                                <li class="social-icons-facebook"><a data-bs-toggle="tooltip"
                                        href="http://www.facebook.com/" target="_blank" title="Facebook"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li class="social-icons-twitter"><a data-bs-toggle="tooltip"
                                        href="http://www.twitter.com/" target="_blank" title="Twitter"><i
                                            class="fab fa-twitter"></i></a></li>
                                <li class="social-icons-linkedin"><a data-bs-toggle="tooltip"
                                        href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i
                                            class="fab fa-linkedin-in"></i></a></li>
                                <li class="social-icons-youtube"><a data-bs-toggle="tooltip"
                                        href="http://www.youtube.com/" target="_blank" title="Youtube"><i
                                            class="fab fa-youtube"></i></a></li>
                                <li class="social-icons-instagram"><a data-bs-toggle="tooltip"
                                        href="http://www.instagram.com/" target="_blank" title="Instagram"><i
                                            class="fab fa-instagram"></i></a></li>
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