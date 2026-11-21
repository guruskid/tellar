<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>403 - Access denied | Tellar</title>
    <meta name="description" content="You do not have permission to access this Tellar page.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
    @include('account.partials.preloader')

    <div id="main-wrapper">
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <div class="logo">
                            <a href="{{ route('home') }}"><img src="{{ URL('/images/logo.png') }}" alt="Tellar" width="120"></a>
                        </div>
                    </div>
                    <div class="header-column justify-content-end">
                        @include('partials.public-navigation')
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav" aria-label="Toggle navigation">
                            <span></span><span></span><span></span>
                        </button>
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                @auth
                                    <li><a class="btn btn-sm btn-primary" href="{{ route('account') }}">Dashboard</a></li>
                                @else
                                    @if (Route::has('signin'))
                                        <li><a href="{{ route('signin') }}">Sign In</a></li>
                                    @endif
                                    @if (Route::has('signup'))
                                        <li class="align-items-center h-auto ms-sm-2"><a class="btn btn-sm btn-primary" href="{{ route('signup') }}">Sign Up</a></li>
                                    @endif
                                @endauth
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <main id="content">
            <section class="section">
                <div class="container text-center py-5">
                    <div class="mb-4 text-primary" aria-hidden="true"><i class="fas fa-lock fa-4x"></i></div>
                    <h1 class="display-2 fw-600 mb-0">403</h1>
                    <h2 class="h3 fw-600 mb-3">Access denied</h2>
                    <p class="text-muted mb-4">You don’t have permission to view this page. If you think you should have access, please contact support.</p>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary shadow-none px-4 m-2">Go to home</a>
                    @auth
                        <a href="{{ route('account') }}" class="btn btn-primary shadow-none px-4 m-2">Back to dashboard</a>
                    @else
                        <a href="{{ route('signin') }}" class="btn btn-primary shadow-none px-4 m-2">Sign in</a>
                    @endauth
                </div>
            </section>
        </main>

        <footer id="footer">
            <div class="container">
                <div class="footer-copyright">
                    <p class="copyright-text">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)" aria-label="Back to top">
        <i class="fa fa-chevron-up" aria-hidden="true"></i>
    </a>
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
</body>
</html>
