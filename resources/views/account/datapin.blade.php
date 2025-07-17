<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Favourites - Recharge & Bill Payment</title>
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
                                    <li><a class="dropdown-item" href="{{URL('account/favorites')}}"><i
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
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account/datapin')}}"><span
                                        class="me-2"><i class="fa fa-tachometer"
                                            aria-hidden="true"></i></span>Data Pin</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span class="me-2"><i
                                            class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span class="me-2"><i
                                            class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/history')}}"><span class="me-2"><i
                                            class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('signout')}}"><span
                                                class="me-2"><i class="fas fa-sign-out-alt"></i></span>Sign out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9 mx-auto">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4 class="mb-4">Manage Your DataPins</h4>
                                </div>
                                <div class="col-6 d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary btn-sm">Generate DataPin</button>
                                </div>
                            </div>
                    
                            <!-- Table showing a few recently used DataPins -->
                            <div class="table-responsive mt-4">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr class="text-muted">
                                            <th>#</th>
                                            <th>PIN</th>
                                            <th>Data Size</th>
                                            <th>Used By (Phone Number)</th>
                                            <th>Status</th>
                                            <th>Redeemed On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>1234-5678-9012</td>
                                            <td>1GB</td>
                                            <td>+2348012345678</td>
                                            <td><span class="badge bg-danger">Used</span></td>
                                            <td>2025-02-12 10:30 AM</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>2345-6789-0123</td>
                                            <td>500MB</td>
                                            <td>+2348098765432</td>
                                            <td><span class="badge bg-danger">Used</span></td>
                                            <td>2025-02-10 5:45 PM</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                    
                            <!-- Navigation Tabs -->
                            <ul class="nav nav-tabs mt-4" id="datapinTabs">
                                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#myPins">Unused Pins</a></li>
                                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#redeem">Used Pins</a></li>
                            </ul>
                    
                            <div class="tab-content mt-3">
                                <!-- Unused Pins Section -->
                                <div class="tab-pane fade show active" id="myPins">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>PIN</th>
                                                    <th>Data Size</th>
                                                    <th>Expiration</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>3456-7890-1234</td>
                                                    <td>2GB</td>
                                                    <td>2025-03-10</td>
                                                    <td><span class="badge bg-success">Unused</span></td>
                                                    <td class="text-center">
                                                        <div class="btn-group">
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-copy"></i>
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-danger">
                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                    
                                <!-- Used Pins Section -->
                                <div class="tab-pane fade" id="redeem">
                                    <div class="table-responsive mt-4">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr class="text-muted">
                                                    <th>#</th>
                                                    <th>PIN</th>
                                                    <th>Data Size</th>
                                                    <th>Used By (Phone Number)</th>
                                                    <th>Status</th>
                                                    <th>Redeemed On</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>1234-5678-9012</td>
                                                    <td>1GB</td>
                                                    <td>+2348012345678</td>
                                                    <td><span class="badge bg-danger">Used</span></td>
                                                    <td>2025-02-12 10:30 AM</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>2345-6789-0123</td>
                                                    <td>500MB</td>
                                                    <td>+2348098765432</td>
                                                    <td><span class="badge bg-danger">Used</span></td>
                                                    <td>2025-02-10 5:45 PM</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                    
                        </div>
                    </div>
                    <div class="container mt-5">
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-primary text-white text-center">
                                        <h4>Generate DataPin</h4>
                                    </div>
                                    <div class="card-body">
                                        <form id="generatePinForm">
                                            <!-- Pin Option -->
                                            <div class="mb-3">
                                                <label class="form-label">Enter Your Unique Pin (Optional)</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="customPin" placeholder="Enter unique PIN">
                                                    <button class="btn btn-outline-secondary" type="button" id="generateRandomPin">
                                                        <i class="fas fa-random"></i> Auto Generate
                                                    </button>
                                                </div>
                                            </div>
                    
                                            <!-- Data Size Selection -->
                                            <div class="mb-3">
                                                <label class="form-label">Select Data Size</label>
                                                <select class="form-select" id="dataSize">
                                                    <option value="500MB">500MB</option>
                                                    <option value="1GB">1GB</option>
                                                    <option value="2GB">2GB</option>
                                                    <option value="5GB">5GB</option>
                                                </select>
                                            </div>
                    
                                            <!-- Pin Usage Type -->
                                            <div class="mb-3">
                                                <label class="form-label">Usage Type</label>
                                                <select class="form-select" id="usageType">
                                                    <option value="single">Single Use</option>
                                                    <option value="multiple">Multiple Users</option>
                                                </select>
                                            </div>
                    
                                            <!-- Number of Pins to Generate -->
                                            <div class="mb-3">
                                                <label class="form-label">How Many Pins?</label>
                                                <input type="number" class="form-control" id="pinCount" min="1" value="1">
                                            </div>
                    
                                            <!-- Expiration Date -->
                                            <div class="mb-3">
                                                <label class="form-label">Expiration Date</label>
                                                <input type="date" class="form-control" id="expirationDate">
                                            </div>
                    
                                            <!-- Submit Button -->
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Generate DataPin</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                    
                                <!-- Generated Pins Display -->
                                <div class="mt-4" id="generatedPins" style="display: none;">
                                    <h5>Generated DataPins</h5>
                                    <ul class="list-group" id="pinList"></ul>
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
                "showDropdowns": true,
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