<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Profile - Recharge & Bill Payment</title>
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
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/daterangepicker/daterangepicker.css') }}" />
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
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{URL('images/logo.png')}}"
                                    alt="Tellar" width="120" /></a></div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
          ============================================= -->
                        <nav class="primary-menu navbar navbar-expand-lg">
                            <div id="header-nav" class="collapse navbar-collapse">
                                <ul class="navbar-nav">
                                    <li><a href="{{URL('/')}}">Home</a></li>
                                    <li><a href="{{URL('/datadial')}}">DataDial</a></li>
                                    <li><a href="{{URL('/status')}}">Status</a></li>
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
                                <li class="profile dropdown active"><a class="pe-0 dropdown-toggle" href="#"
                                        title="My Profile"><span class="d-none d-sm-inline-block">My Profile</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span></a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ucfirst(Auth::user()->fName)}} {{ucfirst(Auth::user()->lName)}}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('account/profile')}}"><i
                                                    class="fas fa-user"></i>Personal Information</a>
                                        </li>
                                        <li><a class="dropdown-item" href="{{URL('favourites')}}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{URL('account/history')}}"><i
                                                    class="fas fa-history"></i>Orders
                                                History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('/help')}}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('signout')}}"><i class="fas fa-sign-out-alt"></i>Sign Out</a></li>
                                    </ul>
                                </li>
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
                <div class="row">
                    <div class="col-lg-3">
                        <!-- Nav Link
          ============================================= -->
                        <ul class="nav nav-pills alternate flex-lg-column mb-3 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="{{URL('account')}}"><span
                                        class="me-2"><i class="fa fa-tachometer"
                                            aria-hidden="true"></i></span>DashBoard</a></li>
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account/profile')}}"><span class="me-2"><i
                                            class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span class="me-2"><i
                                            class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/history')}}"><span class="me-2"><i
                                            class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('auth/signout')}}"><span
                                                class="me-2"><i class="fas fa-sign-out-alt"></i></span>Sign Out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item"> <a class="nav-link active" id="profile-info-tab" data-bs-toggle="tab"
                                    href="#profile-info" role="tab" aria-controls="profile-info"
                                    aria-selected="true">Profile</a> </li>
                            {{-- <li class="nav-item"> <a class="nav-link" id="card-info-tab" data-bs-toggle="tab"
                                    href="#card-info" role="tab" aria-controls="card-info" aria-selected="true">Card
                                    Info</a> </li> --}}
                            <li class="nav-item"> <a class="nav-link" id="changepass-tab" data-bs-toggle="tab"
                                    href="#changepass" role="tab" aria-controls="changepass"
                                    aria-selected="false">Change Password</a> </li>
                            <li class="nav-item"> <a class="nav-link" id="noti-tab" data-bs-toggle="tab" href="#noti"
                                    role="tab" aria-controls="noti" aria-selected="false">Notifications</a> </li>
                        </ul>
                        <div class="tab-content my-3" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-info" role="tabpanel"
                                aria-labelledby="profile-info-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Personal Information
              ============================================= -->
                                    <h4 class="mb-4">Personal Information</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <form id="personalInformation" method="post">
                                                <div class="mb-3">
                                                    <label class="form-label" for="fullName">Full Name</label>
                                                    <input type="text" value="{{ucfirst(Auth::user()->fName)}} {{ucfirst(Auth::user()->lName)}}" disabled class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="mobileNumber">Mobile Number</label>
                                                    <input type="text" value="{{ucfirst(Auth::user()->number)}}" disabled class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="emailID">Email ID</label>
                                                    <input type="text" value="{{ucfirst(Auth::user()->email)}}"
                                                        class="form-control" disabled>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-lg-4 mt-4 mt-lg-0 ">
                                            <!-- Privacy Information
          ============================================= -->
                                            <div class="bg-light-2 rounded p-4">
                                                <h3 class="text-4 mb-2">We value your Privacy</h3>
                                                <p class="mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="#">Privacy Policy</a>.</p>
                                                <hr class="mx-n4">
                                                <h3 class="text-4 mb-3">Billing Enquiries</h3>
                                                <p class="mb-0">Do not hesitate to reach our <a href="{{ URL('support') }}">support
                                                        team</a> if you have any
                                                    queries.
                                                </p>
                                            </div>
                                            <!-- Privacy Information end -->
                                        </div>
                                    </div>
                                    <!-- Personal Information end -->
                                </div>
                            </div>
                            <div class="tab-pane fade" id="card-info" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">

                                    <!-- Credit or Debit Cards
                                  ============================================= -->
                                    <h4 class="mb-4">Credit or Debit Cards</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card account-card-primary text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-4151</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/24</span> <span
                                                        class="bg-white text-0 text-body fw-500 rounded-pill d-inline-block px-2 lh-base opacity-8 ms-auto">Primary</span>
                                                </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/visa.png" alt="visa"
                                                        title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-6296</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/23</span> </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/mastercard.png"
                                                        alt="mastercard" title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-6296</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/23</span> </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/mastercard.png"
                                                        alt="mastercard" title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4"> <a href=""
                                                data-bs-target="#add-new-card-details" data-bs-toggle="modal"
                                                class="account-card-new d-flex align-items-center rounded h-100 p-3 mb-4 mb-lg-0">
                                                <p class="w-100 text-center lh-base py-3 my-4"> <span class="text-3"><i
                                                            class="fas fa-plus-circle"></i></span> <span
                                                        class="d-block text-body text-3">Add New
                                                        Card</span> </p>
                                            </a> </div>
                                    </div>
                                    <!-- Edit Card Details Modal
                                  ================================== -->
                                    <div id="edit-card-details" class="modal fade" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-400">Update Card</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form id="updateCard" method="post">
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <label class="form-label" for="edircardNumber">Card
                                                                    Number</label>
                                                                <div class="input-group"> <span
                                                                        class="input-group-text"><img class="ms-auto"
                                                                            src="images/payment/visa.png" alt="visa"
                                                                            title=""></span>
                                                                    <input type="text" class="form-control"
                                                                        data-bv-field="edircardNumber"
                                                                        id="edircardNumber" disabled
                                                                        value="XXXXXXXXXXXX4151"
                                                                        placeholder="Card Number">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label class="form-label" for="editexpiryDate">Expiry
                                                                    Date</label>
                                                                <input id="editexpiryDate" type="text"
                                                                    class="form-control" data-bv-field="editexpiryDate"
                                                                    required value="07/24" placeholder="MM/YY">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label class="form-label" for="editcvvNumber">CVV <span
                                                                        class="text-info ms-1" data-bs-toggle="tooltip"
                                                                        title="For Visa/Mastercard, the three-digit CVV number is printed on the signature panel on the back of the card immediately after the card's account number. For American Express, the four-digit CVV number is printed on the front of the card above the card account number."><i
                                                                            class="fas fa-question-circle"></i></span></label>
                                                                <input id="editcvvNumber" type="password"
                                                                    class="form-control" data-bv-field="editcvvNumber"
                                                                    required value="321" placeholder="CVV (3 digits)">
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label" for="editcardHolderName">Card
                                                                    Holder Name</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="editcardHolderName"
                                                                    id="editcardHolderName" required
                                                                    value="Smith Rhodes" placeholder="Card Holder Name">
                                                            </div>
                                                            <div class="col-12 d-grid mt-4">
                                                                <button class="btn btn-primary" type="submit">Update
                                                                    Card</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Add New Card Details Modal
                                ================================== -->
                                    <div id="add-new-card-details" class="modal fade" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-400">Add a Card</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form id="addCard" method="post">
                                                        <div class="btn-group d-flex mb-3" role="group">
                                                            <input type="radio" class="btn-check" name="options"
                                                                id="option1" autocomplete="off" checked>
                                                            <label
                                                                class="btn btn-outline-secondary btn-sm shadow-none w-100"
                                                                for="option1">Debit</label>
                                                            <input type="radio" class="btn-check" name="options"
                                                                id="option2" autocomplete="off">
                                                            <label
                                                                class="btn btn-outline-secondary btn-sm shadow-none w-100"
                                                                for="option2">Credit</label>
                                                        </div>
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <div>
                                                                    <label for="cardType" class="form-label">Card
                                                                        Type</label>
                                                                    <select id="cardType" class="form-select"
                                                                        required="">
                                                                        <option value="">Card Type</option>
                                                                        <option>Visa</option>
                                                                        <option>MasterCard</option>
                                                                        <option>American Express</option>
                                                                        <option>Discover</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="cardNumber" class="form-label">Card
                                                                    Number</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="cardnumber" id="cardNumber" required
                                                                    value="" placeholder="Card Number">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="expiryDate" class="form-label">Expiry
                                                                    Date</label>
                                                                <input id="expiryDate" type="text" class="form-control"
                                                                    data-bv-field="expiryDate" required value=""
                                                                    placeholder="MM/YY">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="cvvNumber" class="form-label">CVV <span
                                                                        class="text-info ms-1" data-bs-toggle="tooltip"
                                                                        title="For Visa/Mastercard, the three-digit CVV number is printed on the signature panel on the back of the card immediately after the card's account number. For American Express, the four-digit CVV number is printed on the front of the card above the card account number."><i
                                                                            class="fas fa-question-circle"></i></span></label>
                                                                <input id="cvvNumber" type="password"
                                                                    class="form-control" data-bv-field="cvvnumber"
                                                                    required value="" placeholder="CVV (3 digits)">
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="cardHolderName" class="form-label">Card
                                                                    Holder Name</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="cardholdername" id="cardHolderName"
                                                                    required value="" placeholder="Card Holder Name">
                                                            </div>
                                                            <div class="col-12 d-grid mt-4">
                                                                <button class="btn btn-primary" type="submit">Add
                                                                    Card</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Credit or Debit Cards End -->

                                </div>
                            </div>
                            <div class="tab-pane fade" id="changepass" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Change Password
              ============================================= -->
                                    <h4 class="mb-4">Change Password</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row g-4">
                                        <div class="col-lg-8">
                                            <form id="changePassword" method="post">
                                                <div class="mb-3">
                                                    <label class="form-label" for="existingPassword">Existing
                                                        Password</label>
                                                    <input type="text" class="form-control"
                                                        data-bv-field="existingpassword" id="existingPassword" required
                                                        placeholder="Existing Password">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="newPassword">New Password</label>
                                                    <input type="text" class="form-control" data-bv-field="newpassword"
                                                        id="newPassword" required placeholder="New Password">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="existingPassword">Confirm
                                                        Password</label>
                                                    <input type="text" class="form-control"
                                                        data-bv-field="confirmgpassword" id="confirmPassword" required
                                                        placeholder="Confirm Password">
                                                </div>
                                                <button class="btn btn-primary" type="submit">Update Password</button>
                                            </form>
                                        </div>
                                        <div class="col-lg-4">
                                            <!-- Privacy Information
          ============================================= -->
                                            <div class="bg-light-2 rounded p-4">
                                                <h3 class="text-4 mb-2">We value your Privacy</h3>
                                                <p class="mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="#">Privacy Policy</a>.</p>
                                                <hr class="mx-n4">
                                                <h3 class="text-4 mb-3">Billing Enquiries</h3>
                                                <p class="mb-0">Do not hesitate to reach our <a href="{{ URL('support')}}">support
                                                        team</a> if you have any
                                                    queries.
                                                </p>
                                            </div>
                                            <!-- Privacy Information end -->
                                        </div>
                                    </div>
                                    <!-- Change Password end -->
                                </div>
                            </div>
                            <div class="tab-pane fade" id="noti" role="tabpanel" aria-labelledby="noti-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Notifications
                  ============================================= -->
                                    <h4 class="mb-1">Notifications</h4>
                                    <p class="lead text-3 text-muted">Select subscriptions to be delivered to your
                                        register Email Id.</p>
                                    <hr class="mx-n4 mb-4">
                                    <form id="notifications" method="post">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="announcements" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark"
                                                for="announcements">Announcements</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Be the first to know about
                                                new features and other
                                                news.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="sendPayment" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark" for="sendPayment">Mobile
                                                Recharge</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send an email when I send a
                                                topup.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="receiveApayment" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="receiveApayment">Bill
                                                Payment</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when our
                                                bill payment
                                                successfully.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="requestPayment" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark"
                                                for="requestPayment">Booking</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when your
                                                booking confirmed.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="problemWithPayment" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="problemWithPayment">Have a
                                                problem with a
                                                payment</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when have a
                                                problem with a
                                                payment.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="specialOffers" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="specialOffers">Special
                                                Offers</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Receive last-minute offers
                                                from us.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="reviewSurveys" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="reviewSurveys">Review
                                                Surveys</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Share your payment experience
                                                to better inform
                                                users.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <button class="btn btn-primary mt-1" type="submit">Save Changes</button>
                                    </form>
                                    <!-- Notifications end -->
                                </div>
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
    <script src="{{URL('vendor/daterangepicker/moment.min.js')}}"></script>
    <script src="{{URL('vendor/daterangepicker/daterangepicker.js')}}"></script>
    <script>
        $(function () {
            'use strict';
            // Birth Date
            $('#birthDate').daterangepicker({
                singleDatePicker: true,
                autoApply: true,
                showDropdowns: true,
                autoUpdateInput: false,
                maxDate: moment().add(0, 'days'),
            }, function (chosen_date) {
                $('#birthDate').val(chosen_date.format('MM-DD-YYYY'));
            });
        });
    </script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>