<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#0d6efd">
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function () {});
    });
}
</script>
<header id="header">
    <div class="container">
        <div class="header-row">
            <div class="header-column justify-content-start">
                <div class="logo me-2 me-lg-3">
                    <a href="{{ route('home') }}"><img src="{{ URL('images/logo.png') }}" alt="Tellar" width="120"></a>
                </div>
            </div>
            <div class="header-column justify-content-end">
                @include('partials.public-navigation')
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav"
                    aria-label="Toggle navigation">
                    <span></span><span></span><span></span>
                </button>
                <div class="vr mx-2 h-25 my-auto"></div>
                <nav class="login-signup navbar navbar-expand">
                    <ul class="navbar-nav">
                        <li class="profile dropdown active">
                            <a class="pe-0 dropdown-toggle" href="#" title="My Profile">
                                <span class="d-none d-sm-inline-block">{{ ucfirst(Auth::user()->fName) }} {{ ucfirst(Auth::user()->lName) }}</span>
                                <span class="user-icon ms-sm-2"><i class="fas fa-user" aria-hidden="true"></i></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="text-center text-3 py-2">Hi, {{ ucfirst(Auth::user()->fName) }} {{ ucfirst(Auth::user()->lName) }}</li>
                                <li class="dropdown-divider mx-n3"></li>
                                <li><a class="dropdown-item" href="{{ route('account') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.notifications') }}"><i class="fas fa-bell"></i> Notifications
                                    @php($headerUnreadCount = Auth::user()->unreadNotifications()->count())
                                    @if ($headerUnreadCount > 0)<span class="badge bg-danger ms-1">{{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}</span>@endif
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="fas fa-user"></i> Personal Information</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.favorites') }}"><i class="fas fa-bookmark"></i> Favourites</a></li>
                                <li><a class="dropdown-item" href="{{ url('account/history') }}"><i class="fas fa-history"></i> Orders History</a></li>
                                <li class="dropdown-divider mx-n3"></li>
                                <li><a class="dropdown-item" href="{{ url('/support') }}"><i class="fas fa-life-ring"></i> Need Help?</a></li>
                                <li><a class="dropdown-item" href="{{ route('signout') }}"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>

<style>
    html[data-theme="dark"] body { background: #121826; color: #e6eaf2; }
    html[data-theme="dark"] .bg-white, html[data-theme="dark"] .card { background: #1b2436 !important; color: #e6eaf2; }
    html[data-theme="dark"] .text-muted { color: #9aa7bf !important; }
    html[data-theme="dark"] .form-control, html[data-theme="dark"] .form-select { background: #24304a; color: #e6eaf2; border-color: #3a4a6b; }
    html[data-theme="dark"] .table { color: #e6eaf2; }
    html[data-theme="dark"] .table thead th { color: #9aa7bf; }
</style>
<script>
    (function () {
        var stored = localStorage.getItem('tellar-theme');
        if (stored) document.documentElement.setAttribute('data-theme', stored);
        window.toggleTellarTheme = function () {
            var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', current);
            localStorage.setItem('tellar-theme', current);
        };
    })();
</script>
