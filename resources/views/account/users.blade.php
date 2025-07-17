<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Transaction - Recharge & Bill Payment</title>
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
                                    <li><a class="dropdown-item" href="{{URL('account/transactions')}}"><i
                                                class="fas fa-user"></i>Transactions</a>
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
                            @if (Auth::user()->role == 2)
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account/users')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/transactions')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Transaction</a></li>
                            @endif
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/favorites')}}"><span
                                        class="me-2"><i class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/history')}}"><span
                                        class="me-2"><i class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('auth/signout')}}"><span
                                        class="me-2"><i class="fas fa-sign-out-alt"></i></span>Sign Out</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <div class="bg-white shadow-md rounded p-4">
                            <!-- Favourites
            ============================================= -->
                            <h4 class="mb-4">All Transaction</h4>
                            <hr class="mx-n4 mb-3">
                            <div class="py-4">
                                <form method="GET" action="">
                                  @csrf
                                  <div class="row justify-content-center">
                                    <div class="col-sm-10 col-lg-8 col-xl-7">
                                      <div class="row g-4 g-lg-0 search-input-2">
                                        <div class="col-lg-9 col-xl-10 form-group">
                                          <input type="text" class="form-control form-control-lg shadow" name="transid" id="mobilenumber" placeholder="Transaction ID, Email Address">
                                        </div>
                                        <div class="col-lg-3 col-xl-2 form-group d-grid"> 
                                          <button class="btn btn-primary shadow btn-lg" type="submit"><i class="fas fa-arrow-right"></i></button> 
                                        </div>
                                      </div>
                                      {{-- <div class="text-center mt-3 text-danger">{{ Session::get('error') }}</div> --}}
                                      {{-- <div class="text-center mt-3 text-danger">{{ $errors->first('transid') }}</div> --}}
                                    </div>
                                  </div>
                                </form>
                              </div>
                              <hr class="mx-n4">
                            <div class="table-responsive-lg">
                                <table class="table table-hover">
                                    <thead>
                                        <tr class="text-muted">
                                            <th>#</th>
                                            <th>Transaction ID</th>
                                            <th>Service</th>
                                            <th>Amount</th>
                                            <th>Date & Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    @if ($alltransact->count() > 0)
                                        @foreach($alltransact as $index => $transaction)
                                            <tbody>
                                                <tr>
                                                    <th scope="row">{{$index+1}}</th>
                                                    <td>
                                                        <a href="#" class="text-primary fw-bold" data-bs-toggle="collapse"
                                                           data-bs-target="#transactionDetails{{$transaction->id}}" 
                                                           onclick="fetchTransactionDetails('{{$transaction->id}}')">
                                                            {{ $transaction->order_id }}
                                                        </a>
                                                    </td>
                                                    <td>{{$transaction->type}}</td>
                                                    <td class="align-middle">@currency($transaction->amount)</td>
                                                    <td class="align-middle">
                                                        {{ \Carbon\Carbon::parse($transaction->updated_at)->diffForHumans() }}
                                                    </td>
                                                    <td class="text-warning">{{$transaction->status}}</td>
                                                </tr>
                                
                                                <!-- Collapsible Row for Transaction Details -->
                                                <tr id="transactionDetails{{$transaction->id}}" class="collapse">
                                                    <td colspan="6">
                                                        <div class="p-3 bg-light">
                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Type:
                                                                    <span class="text-3 d-block fw-bold" id="transactionType{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction ID:
                                                                    <span class="text-3 d-block fw-bold" id="transactionId{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Status:
                                                                    <span class="text-3 d-block fw-bold" id="transactionStatus{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Transaction Date:
                                                                    <span class="text-3 d-block fw-bold" id="transactionDate{{$transaction->id}}">-</span>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            
                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Reference Number:
                                                                    <span class="text-3 d-block fw-bold" id="referenceNumber{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Trace ID:
                                                                    <span class="text-3 d-block fw-bold" id="traceId{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Amount:
                                                                    <span class="text-3 d-block fw-bold" id="transactionAmount{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3">
                                                                    <button class="btn btn-danger btn-sm px-4" onclick="refundTransaction('{{$transaction->id}}')">Refund</button>
                                                                </div>
                                                            </div>
                                                            <hr>
                                
                                                            <div class="row">
                                                                <div class="col-6 col-lg-3 text-muted">Customer ID:
                                                                    <span class="text-3 d-block fw-bold" id="customerId{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Email:
                                                                    <span class="text-3 d-block fw-bold" id="customerEmail{{$transaction->id}}">-</span>
                                                                </div>
                                                                <div class="col-6 col-lg-3 text-muted">Channel:
                                                                    <span class="text-3 d-block fw-bold" id="transactionChannel{{$transaction->id}}">-</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                
                                            </tbody>
                                        @endforeach
                                    @else
                                        <td colspan="6" class="text-muted text-5 text-center">No Transactions found!</td>
                                    @endif
                                </table>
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
        function fetchTransactionDetails(transactionId) {
            $.ajax({
                url: "/account/transactions/" + transactionId, // Backend route
                type: "GET",
                success: function(response) {
                    $("#transactionId" + transactionId).text(response.order_id);
                    $("#transactionType" + transactionId).text(response.type);
                    $("#transactionStatus" + transactionId).text(response.status);
                    $("#transactionDate" + transactionId).text(response.created_at);
                    $("#referenceNumber" + transactionId).text(response.reference);
                    $("#traceId" + transactionId).text(response.trace_id);
                    $("#transactionAmount" + transactionId).text(response.amount);
                    $("#customerId" + transactionId).text(response.customer_id);
                    $("#customerEmail" + transactionId).text(response.email);
                    $("#transactionChannel" + transactionId).text(response.channel);
                },
                error: function(error) {
                    console.error("Error fetching transaction details:", error);
                }
            });
        }
    
        function refundTransaction(transactionId) {
            if (confirm("Are you sure you want to refund this transaction?")) {
                $.ajax({
                    url: "/account/transactions/refund/" + transactionId,
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        alert("Transaction refunded successfully!");
                    },
                    error: function(error) {
                        console.error("Refund failed:", error);
                        alert("Refund failed. Please try again.");
                    }
                });
            }
        }
    </script>    
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>