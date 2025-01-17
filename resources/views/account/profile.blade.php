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
                            <li class="nav-item"> <a class="nav-link" id="datadial-tab" data-bs-toggle="tab"
                                    href="#datadial" role="tab" aria-controls="datadial"
                                    aria-selected="false">DataDial</a> </li>
                            <li class="nav-item"> <a class="nav-link" id="changepass-tab" data-bs-toggle="tab"
                                    href="#changepass" role="tab" aria-controls="changepass"
                                    aria-selected="false">Change Password</a> </li>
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
                            <div class="tab-pane fade" id="datadial" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <h4 class="mb-4">DataDial Top-up</h4>
                                    <hr class="mx-n4 mb-4">
                                    
                                    <!-- Table for Displaying Entries -->
                                    <div class="table-responsive mt-4">
                                        <table class="table table-bordered table-striped">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Call Number</th>
                                                    <th>Data Top-Up Number</th>
                                                    <th>Network Provider</th>
                                                    <th>Data Plan</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            @if(isset($dataDial))
    {{ dd($dataDial) }}
@endif
                                            {{-- @if(isset($dataDial) && $dataDial->count() > 0)
                                            @foreach($dataDial as $index => $dataDials)
                                                <tbody>
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $dataDials->callNumber }}</td>
                                                        <td>{{ $dataDials->dataNumber }}</td>
                                                        <td>{{ $dataDials->networkProvider }}</td>
                                                        <td>{{ $dataDials->dataPlan }}</td>
                                                        <td>
                                                            <button class="btn btn-danger btn-sm" onclick="deleteEntry({{ $dataDials->id }})">Delete</button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-muted text-5 text-center">No Transactions found!</td>
                                                </tr>
                                            @endif --}}
                                            <tbody id="dataDialEntries">
                                                <tr>
                                                    <td>1</td>
                                                    <td>08123456789</td>
                                                    <td>08098765432</td>
                                                    <td>MTN</td>
                                                    <td>1GB - ₦1,000</td>
                                                    <td>
                                                        <button class="btn btn-danger btn-sm" onclick="deleteEntry(1)">Delete</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Add New Entry Button -->
                                    <div class="text-center">
                                        <button id="addEntryButton" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDataDialModal">
                                            <i class="fas fa-plus-circle"></i> New DataDial Number
                                        </button>
                                    </div>
                                    
                                    <!-- Modal for Adding a New DataDial Entry -->
                                    <div id="addDataDialModal" class="modal fade" tabindex="-1" aria-labelledby="addDataDialModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addDataDialModalLabel">Add New DataDial Entry</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="newDataDialForm">
                                                        <!-- Call Number Field -->
                                                        <div class="mb-3">
                                                            <label for="modalCallNumber" class="form-label">Call Number</label>
                                                            <input 
                                                                type="tel" 
                                                                class="form-control" 
                                                                id="modalCallNumber" 
                                                                placeholder="Enter the number to call (optional)">
                                                        </div>
                                                        
                                                        <!-- Data Top-Up Number Field -->
                                                        <div class="mb-3">
                                                            <label for="modalDataTopNumber" class="form-label">Data Top-Up Number</label>
                                                            <input 
                                                                type="tel" 
                                                                class="form-control" 
                                                                id="modalDataTopNumber" 
                                                                placeholder="Enter the number for data top-up (required)" 
                                                                required>
                                                        </div>
                                                        
                                                        <!-- Network Provider Field -->
                                                        <div class="mb-3">
                                                            <label for="modalNetworkProvider" class="form-label">Network Provider</label>
                                                            <select id="modalNetworkProvider" class="form-select" required>
                                                                <option value="">Select your network</option>
                                                                <option value="MTN">MTN</option>
                                                                <option value="Airtel">Airtel</option>
                                                                <option value="Glo">Glo</option>
                                                                <option value="9mobile">9mobile</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <!-- Data Plan Field -->
                                                        <div class="mb-3">
                                                            <label for="modalDataPlan" class="form-label">Data Plan</label>
                                                            <select id="modalDataPlan" class="form-select" required>
                                                                <option value="">Select a data plan</option>
                                                                <option value="100MB">100MB - ₦100</option>
                                                                <option value="500MB">500MB - ₦500</option>
                                                                <option value="1GB">1GB - ₦1,000</option>
                                                                <option value="2GB">2GB - ₦2,000</option>
                                                            </select>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" id="saveDataDialButton" class="btn btn-primary btn-sm">Save DataDial Entry</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
        const entries = []; // Store entries here

    function addDataDialEntry(callNumber, topUpNumber, network, dataPlan) {
        const id = entries.length + 1; // Increment ID for each new entry
        const newEntry = {
            id,
            callNumber,
            topUpNumber,
            network,
            dataPlan
        };
        entries.push(newEntry);
        renderTable();
    }

    function renderTable() {
        const tableBody = document.getElementById("dataDialEntries");
        tableBody.innerHTML = ""; // Clear current table entries

        entries.forEach((entry, index) => {
            const row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${entry.callNumber || "N/A"}</td>
                    <td>${entry.topUpNumber}</td>
                    <td>${entry.network}</td>
                    <td>${entry.dataPlan}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteEntry(${entry.id})">Delete</button>
                    </td>
                </tr>
            `;
            tableBody.innerHTML += row;
        });
    }

    function deleteEntry(id) {
        const index = entries.findIndex(entry => entry.id === id);
        if (index > -1) {
            entries.splice(index, 1); // Remove the entry from the array
            renderTable(); // Re-render the table
        }
    }

    // Handle Save Button Click
    document.getElementById("saveDataDialButton").addEventListener("click", function () {
        const callNumber = document.getElementById("modalCallNumber").value || null;
        const topUpNumber = document.getElementById("modalDataTopNumber").value;
        const network = document.getElementById("modalNetworkProvider").value;
        const dataPlan = document.getElementById("modalDataPlan").value;

        // Validation for required fields
        if (!topUpNumber || !network || !dataPlan) {
            alert("Please fill all required fields.");
            return;
        }

        addDataDialEntry(callNumber, topUpNumber, network, dataPlan);
        // Close the modal after saving
        const modal = bootstrap.Modal.getInstance(document.getElementById("addDataDialModal"));
        modal.hide();

        // Clear the form
        document.getElementById("newDataDialForm").reset();
    }); 
    </script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>