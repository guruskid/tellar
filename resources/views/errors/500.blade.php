<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png')}}" rel="icon" />
    <title>Server Internal Error</title>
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

    <div id="main-wrapper" class="h-100">
        <!-- Header
  ============================================= -->
        <header id="header" class="bg-transparent header-text-light border-0 py-4">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <!-- Logo
          ============================= -->
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a> </div>
                        <!-- Logo end -->
                    </div>
                </div>
            </div>
        </header>
        <!-- Header End -->

        <section class="d-flex flex-column min-vh-100">
            <div class="container text-center my-auto py-5">
                <div class="row mt-5">
                    <div class="col-lg-10 mx-auto">
                        <div class="row justify-content-center">
                            <div class="col-sm-4">
                                <div class="maintenance-img">
                                    <img src="{{URL('images/maintenance.png')}}" alt="" class="img-fluid mx-auto d-block">
                                </div>
                            </div>
                        </div>
                        <h2 class="mt-5">Internal Server Error</h2>
                        {{-- <img src="{{URL('simages/maintenance.png')}}" class="img-fluid mx-auto d-block" alt=""> --}}
                        <div>
                            <p class="text-6 text-muted">We apologize for the inconvenience.</p>
                        </div>
                        <div class="mt-5">
                            <a href="{{ URL()->previous()}}" class="btn btn-primary">Go Back</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid shadow bg-white py-2">
                <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
            </div>
        </section>
    </div>

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>


    <!-- Script -->
    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>