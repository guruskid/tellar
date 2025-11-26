<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Slide Manager - Recharge & Bill Payment</title>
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
                            <li class="nav-item"><a class="nav-link" href="{{URL('account')}}"><span class="me-2"><i
                                            class="fa fa-tachometer" aria-hidden="true"></i></span>DashBoard</a></li>
                            @if (Auth::user()->role == 2)
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('account/profile')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>All Transaction</a></li>
                            <li class="nav-item"><a class="nav-link active" href="{{URL('account/slider')}}"><span
                                        class="me-2"><i class="fas fa-user"></i></span>Slider</a></li>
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

                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-4">Manage Sliders</h4>
                                </div>

                                <div class="col-md-6">

                                    @if (Session::has('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ Session::get('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    @endif

                                    @if (Session::has('error'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ Session::get('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    @endif

                                    @if (Session::has('info'))
                                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                                        {{ Session::get('info') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    @endif

                                </div>
                            </div>


                            <hr class="mx-n4 mb-4">

                            <!-- ============================= -->
                            <!-- ONBOARDING SLIDERS SECTION -->
                            <!-- ============================= -->
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="text-5">OnBoarding Sliders</h4>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <a href="#" class="btn btn-sm" style="background:#0d6efd; color:white;"
                                        data-bs-toggle="modal" data-bs-target="#addOnboardingModal">
                                        + Add Onboarding Slider
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive mt-2 mb-4">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Sub Title</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($Onboarding as $key => $slider)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>
                                            <td>{{ $slider->sub_title }}</td>
                                            <td>{{ $slider->title }}</td>
                                            <td>{{ $slider->description }}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $slider->image) }}" width="80"
                                                    class="rounded border">
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $slider->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ ucfirst($slider->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end d-flex justify-content-end gap-2">

                                                {{-- Activate / Deactivate --}}
                                                @if ($slider->status === 'active')
                                                <form action="{{ route('slider.inactive', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Deactivate">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <form action="{{ route('slider.active', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Activate">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                @endif

                                                {{-- Delete --}}
                                                <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this slider?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>

                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No sliders available.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <hr class="mx-n4 mb-4">


                            <!-- ============================= -->
                            <!-- APP DASHBOARD SLIDERS -->
                            <!-- ============================= -->
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="text-5">App Dashboard Sliders</h4>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <a href="#" class="btn btn-sm" style="background:#198754; color:white;"
                                        data-bs-toggle="modal" data-bs-target="#addAppSliderModal">
                                        + Add App Slider
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive mt-2 mb-4">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="text-center">Image</th>
                                            <th class="text-end">Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($AppSliders as $key => $slider)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>

                                            <td class="text-center">
                                                <img src="{{ asset('storage/' . $slider->image) }}" width="95"
                                                    class="rounded border">
                                            </td>

                                            <td class="text-end">
                                                @if ($slider->status === 'active')
                                                <span class="badge bg-success">Active</span>
                                                @else
                                                <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>

                                            <td class="text-end d-flex justify-content-end gap-2">

                                                {{-- Activate / Deactivate --}}
                                                @if ($slider->status === 'active')
                                                <form action="{{ route('slider.inactive', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Deactivate">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <form action="{{ route('slider.active', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Activate">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                @endif

                                                {{-- Delete --}}
                                                <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this slider?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>

                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No sliders available.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <hr class="mx-n4 mb-4">


                            <!-- ============================= -->
                            <!-- WEB SLIDERS -->
                            <!-- ============================= -->
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="text-5">Web Sliders</h4>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <a href="#" class="btn btn-sm" style="background:#ffc107; color:black;"
                                        data-bs-toggle="modal" data-bs-target="#addWebSliderModal">
                                        + Add Web Slider
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive mt-2">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Section</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($WebSliders as $key => $slider)
                                        <tr>
                                            <th>{{ $key + 1 }}</th>

                                            <td>
                                                <img src="{{ asset('storage/' . $slider->image) }}" width="120"
                                                    class="rounded border">
                                            </td>

                                            <td>{{ $slider->section }}</td>

                                            <td>
                                                @if ($slider->status === 'active')
                                                <span class="badge bg-success">Active</span>
                                                @else
                                                <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>

                                            <td class="text-end d-flex justify-content-end gap-2">

                                                {{-- Activate / Deactivate --}}
                                                @if ($slider->status === 'active')
                                                <form action="{{ route('slider.inactive', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Deactivate">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <form action="{{ route('slider.active', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="Activate">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                @endif

                                                {{-- Delete --}}
                                                <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this slider?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No sliders available.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>


                    <!-- ======================================= -->
                    <!--          MODAL: ADD ONBOARDING SLIDER  -->
                    <!-- ======================================= -->
                    <div class="modal fade" id="addOnboardingModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('slider.onboard') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Onboarding Slider</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Sub Title</label>
                                        <input type="text" name="subtitle" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="3" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Image (999x450)</label>
                                        <input type="file" name="image" class="form-control" accept="image/*" required>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-primary" type="submit">Upload Slider</button>
                                </div>
                            </form>
                        </div>
                    </div>


                    <!-- ======================================= -->
                    <!--          MODAL: ADD APP SLIDER         -->
                    <!-- ======================================= -->
                    <div class="modal fade" id="addAppSliderModal" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{route('slider.app')}}" method="POST" enctype="multipart/form-data" class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add App Slider</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Image (999x450)</label>
                                        <input type="file" name="image" class="form-control" accept="image/*" required>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-success" type="submit">Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>


                    <!-- ======================================= -->
                    <!--          MODAL: ADD WEB SLIDER         -->
                    <!-- ======================================= -->
                    <div class="modal fade" id="addWebSliderModal" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('slider.web') }}" method="POST" enctype="multipart/form-data"
                                class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Web Slider</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    {{-- Slider Type --}}
                                    <div class="mb-3">
                                        <label class="form-label">Section</label>
                                        <select name="section" class="form-select" required>
                                            <option value="" disabled selected> Choose Section</option>
                                            <option value="Airtime">Airtime</option>
                                            <option value="Data">Data</option>
                                            <option value="Electricity">Electricity</option>
                                        </select>
                                    </div>

                                    {{-- Image Upload --}}
                                    <div class="mb-3">
                                        <label class="form-label">Image (2000x800 recommended)</label>
                                        <input type="file" name="image" class="form-control" accept="image/*" required>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-warning" type="submit">Upload</button>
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