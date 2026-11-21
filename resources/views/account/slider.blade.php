<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon" />
    <title>Slide Manager - Tellar</title>
    <meta name="description" content="Tellar - Recharge &amp; Bill Payment">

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
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/owl.carousel/assets/owl.carousel.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        .slider-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .slider-hero h1 { color: #fff !important; }
        .slider-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .slider-stat { min-width: 7rem; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.1); border-radius: .75rem; }
        .slider-section { border: 1px solid #e6ebf2 !important; }
        .slider-table { min-width: 680px; }
        .slider-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .slider-table tbody tr:last-child td { border-bottom: 0; }
        .slider-preview { width: 100px; height: 64px; object-fit: cover; background: #f3f5f8; }
    </style>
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

    @php
        $openModal = in_array(old('_modal'), ['addOnboardingModal', 'addAppSliderModal', 'addWebSliderModal'], true)
            ? old('_modal')
            : null;
        $sliderTotal = $Onboarding->count() + $AppSliders->count() + $WebSliders->count();
        $activeSliderTotal = $Onboarding->where('status', 'active')->count()
            + $AppSliders->where('status', 'active')->count()
            + $WebSliders->where('status', 'active')->count();
    @endphp

    <!-- Document Wrapper
============================================= -->
    <div id="main-wrapper">

        <!-- Header
  ============================================= -->
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">

                        <!-- Logo -->
                        <div class="logo me-2 me-lg-3">
                            <a href="{{ URL('/') }}"><img src="{{ URL('images/logo.png') }}" alt="Tellar"
                                    width="120" /></a>
                        </div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation -->
                        @include('partials.public-navigation')
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span>
                        </button>
                        <div class="vr mx-2 h-25 my-auto"></div>

                        <!-- Login Signup -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li class="profile dropdown active">
                                    <a class="pe-0 dropdown-toggle" href="#" title="My Profile">
                                        <span class="d-none d-sm-inline-block">My Profile</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ ucfirst(Auth::user()->fName) }}
                                            {{ ucfirst(Auth::user()->lName) }}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/profile') }}"><i
                                                    class="fas fa-user"></i>Personal Information</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/favorites') }}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{ URL('account/history') }}"><i
                                                    class="fas fa-history"></i>Orders History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{ URL('/support') }}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('signout') }}"><i
                                                    class="fas fa-sign-out-alt"></i>Sign Out</a></li>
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
                        <!-- Nav Link -->
                        @include('account.partials.admin-navigation', ['active' => 'slider'])
                        <!-- Nav Link end -->
                    </div>

                    <div class="col-lg-9">
                        <div class="bg-white shadow-md rounded p-4">
                            <div class="slider-hero rounded p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                                <div>
                                    <p class="text-primary small fw-semibold text-uppercase mb-1">Content management</p>
                                    <h1 class="h3 mb-1">Slider manager</h1>
                                    <p class="text-muted mb-0">Manage banners shown across onboarding, the app, and website.</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <div class="slider-stat px-3 py-2 text-center">
                                        <span class="text-muted small d-block">Total sliders</span>
                                        <strong class="fs-5">{{ number_format($sliderTotal) }}</strong>
                                    </div>
                                    <div class="slider-stat px-3 py-2 text-center">
                                        <span class="text-muted small d-block">Active</span>
                                        <strong class="fs-5 text-success">{{ number_format($activeSliderTotal) }}</strong>
                                    </div>
                                </div>
                            </div>

                            {{-- Flash messages (full width, above the tables) --}}
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ Session::get('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if (Session::has('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ Session::get('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if (Session::has('info'))
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    {{ Session::get('info') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            {{-- Validation errors that did not come from one of the popups --}}
                            @if ($errors->any() && !$openModal)
                                <div class="alert alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <section class="slider-section border rounded p-3 p-md-4 mb-4">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                                    <div>
                                        <h2 class="h5 mb-1">Onboarding sliders</h2>
                                        <small class="text-muted">{{ $Onboarding->count() }} items · Shown during user onboarding</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#addOnboardingModal">
                                        <i class="fas fa-plus me-1" aria-hidden="true"></i>Add onboarding slider
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle slider-table mb-0">
                                    <thead class="table-light">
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
                                        @forelse ($Onboarding as $slider)
                                            <tr>
                                                <th>{{ $loop->iteration }}</th>
                                                <td>{{ $slider->sub_title }}</td>
                                                <td>{{ $slider->title }}</td>
                                                <td title="{{ $slider->description }}">{{ \Illuminate\Support\Str::limit($slider->description, 80) }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $slider->image) }}"
                                                        class="slider-preview rounded border" loading="lazy"
                                                        alt="{{ $slider->title ?: 'Onboarding slider' }}">
                                                </td>
                                                <td>
                                                    <span class="badge {{ $slider->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ ucfirst($slider->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        {{-- Activate / Deactivate --}}
                                                        @if ($slider->status === 'active')
                                                            <form action="{{ route('slider.inactive', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Deactivate" aria-label="Deactivate slider">
                                                                    <i class="fas fa-ban"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('slider.active', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Activate" aria-label="Activate slider">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- Delete --}}
                                                        <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this slider?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                title="Delete" aria-label="Delete slider">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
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
                            </section>

                            <section class="slider-section border rounded p-3 p-md-4 mb-4">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                                    <div>
                                        <h2 class="h5 mb-1">App dashboard sliders</h2>
                                        <small class="text-muted">{{ $AppSliders->count() }} items · Displayed in the mobile app</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                        data-bs-target="#addAppSliderModal">
                                        <i class="fas fa-plus me-1" aria-hidden="true"></i>Add app slider
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle slider-table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th class="text-center">Image</th>
                                            <th class="text-end">Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($AppSliders as $slider)
                                            <tr>
                                                <th>{{ $loop->iteration }}</th>
                                                <td class="text-center">
                                                    <img src="{{ asset('storage/' . $slider->image) }}"
                                                        class="slider-preview rounded border" loading="lazy" alt="App dashboard slider">
                                                </td>
                                                <td class="text-end">
                                                    @if ($slider->status === 'active')
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        {{-- Activate / Deactivate --}}
                                                        @if ($slider->status === 'active')
                                                            <form action="{{ route('slider.inactive', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Deactivate" aria-label="Deactivate slider">
                                                                    <i class="fas fa-ban"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('slider.active', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Activate" aria-label="Activate slider">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- Delete --}}
                                                        <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this slider?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                title="Delete" aria-label="Delete slider">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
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
                            </section>

                            <section class="slider-section border rounded p-3 p-md-4">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                                    <div>
                                        <h2 class="h5 mb-1">Website sliders</h2>
                                        <small class="text-muted">{{ $WebSliders->count() }} items · Banners shown on the website</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#addWebSliderModal">
                                        <i class="fas fa-plus me-1" aria-hidden="true"></i>Add website slider
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle slider-table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Section</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($WebSliders as $slider)
                                            <tr>
                                                <th>{{ $loop->iteration }}</th>
                                                <td>
                                                    <img src="{{ asset('storage/' . $slider->image) }}"
                                                        class="slider-preview rounded border" loading="lazy"
                                                        alt="{{ $slider->section ? $slider->section . ' slider' : 'Web slider' }}">
                                                </td>
                                                <td>{{ $slider->section }}</td>
                                                <td>
                                                    @if ($slider->status === 'active')
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        {{-- Activate / Deactivate --}}
                                                        @if ($slider->status === 'active')
                                                            <form action="{{ route('slider.inactive', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Deactivate" aria-label="Deactivate slider">
                                                                    <i class="fas fa-ban"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('slider.active', $slider->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                                    title="Activate" aria-label="Activate slider">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- Delete --}}
                                                        <form action="{{ route('slider.destroy', $slider->id) }}" method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this slider?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                title="Delete" aria-label="Delete slider">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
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
                </div>
            </div>
        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        @include('account.partials.footer')
        <!-- Footer end -->

    </div>
    <!-- Document Wrapper end -->

    <!-- ======================================= -->
    <!--     MODAL: ADD ONBOARDING SLIDER        -->
    <!-- ======================================= -->
    <div class="modal fade" id="addOnboardingModal" tabindex="-1" aria-labelledby="addOnboardingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('slider.onboard') }}" method="POST" enctype="multipart/form-data"
                class="modal-content" data-upload>
                @csrf
                <input type="hidden" name="_modal" value="addOnboardingModal">
                <div class="modal-header">
                    <h5 class="modal-title" id="addOnboardingModalLabel">Add Onboarding Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any() && $openModal === 'addOnboardingModal')
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="ob_subtitle">Sub Title</label>
                        <input type="text" id="ob_subtitle" name="subtitle" class="form-control"
                            value="{{ $openModal === 'addOnboardingModal' ? old('subtitle') : '' }}" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="ob_title">Title</label>
                        <input type="text" id="ob_title" name="title" class="form-control"
                            value="{{ $openModal === 'addOnboardingModal' ? old('title') : '' }}" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="ob_description">Description</label>
                        <textarea id="ob_description" name="description" class="form-control" rows="3"
                            maxlength="500" required>{{ $openModal === 'addOnboardingModal' ? old('description') : '' }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="ob_image">Image (999x450)</label>
                        <input type="file" id="ob_image" name="image" class="form-control" accept="image/*" required>
                        <div class="form-text">Choose the image again if the form was reloaded after an error.</div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Upload Slider</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================= -->
    <!--          MODAL: ADD APP SLIDER          -->
    <!-- ======================================= -->
    <div class="modal fade" id="addAppSliderModal" tabindex="-1" aria-labelledby="addAppSliderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('slider.app') }}" method="POST" enctype="multipart/form-data"
                class="modal-content" data-upload>
                @csrf
                <input type="hidden" name="_modal" value="addAppSliderModal">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAppSliderModalLabel">Add App Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any() && $openModal === 'addAppSliderModal')
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="app_image">Image (999x450)</label>
                        <input type="file" id="app_image" name="image" class="form-control" accept="image/*" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success" type="submit">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================= -->
    <!--          MODAL: ADD WEB SLIDER          -->
    <!-- ======================================= -->
    <div class="modal fade" id="addWebSliderModal" tabindex="-1" aria-labelledby="addWebSliderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('slider.web') }}" method="POST" enctype="multipart/form-data"
                class="modal-content" data-upload>
                @csrf
                <input type="hidden" name="_modal" value="addWebSliderModal">
                <div class="modal-header">
                    <h5 class="modal-title" id="addWebSliderModalLabel">Add Web Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any() && $openModal === 'addWebSliderModal')
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="web_section">Section</label>
                        @php $oldSection = $openModal === 'addWebSliderModal' ? old('section') : null; @endphp
                        <select id="web_section" name="section" class="form-select" required>
                            <option value="" disabled @selected(!$oldSection)>Choose Section</option>
                            <option value="Airtime" @selected($oldSection === 'Airtime')>Airtime</option>
                            <option value="Data" @selected($oldSection === 'Data')>Data</option>
                            <option value="Electricity" @selected($oldSection === 'Electricity')>Electricity</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="web_image">Image (2000x800 recommended)</label>
                        <input type="file" id="web_image" name="image" class="form-control" accept="image/*" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" type="submit">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        $(function () {
            // Re-open the popup that failed validation so the errors are visible.
            @if ($openModal && $errors->any())
                new bootstrap.Modal(document.getElementById(@json($openModal))).show();
            @endif

            // Stop double uploads: disable the submit button once the form is sent.
            $('form[data-upload]').on('submit', function () {
                var $btn = $(this).find('button[type="submit"]');
                $btn.prop('disabled', true).text('Uploading...');
            });

            // If the page is restored with the Back button, undo the disabled state.
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                $('form[data-upload] button[type="submit"]').prop('disabled', false).text('Upload');
            });
        });
    </script>
</body>

</html>