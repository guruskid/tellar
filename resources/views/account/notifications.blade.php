<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Notifications - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .notifications-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .notifications-hero h1 { color: #fff !important; }
        .notifications-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .notification-list { overflow: hidden; }
        .notification-item { border-bottom: 1px solid #e9edf2; }
        .notification-item:last-child { border-bottom: 0; }
        .notification-item.unread { background: #f5f9ff; border-left: 3px solid #2878c7; }
        .notification-icon { width: 2.75rem; height: 2.75rem; flex: 0 0 2.75rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; }
        .notification-icon.unread { background: #e2efff; color: #1d64a6; }
        .notification-icon.read { background: #f0f2f5; color: #758195; }
        .notification-body { white-space: pre-wrap; overflow-wrap: anywhere; }
        .notification-pagination .pagination { margin-bottom: 0; flex-wrap: wrap; }
        @media (max-width: 575.98px) {
            .notification-actions { width: 100%; }
            .notification-actions form, .notification-actions button { flex: 1; }
        }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'notifications'])</aside>
            <section class="col-lg-9">
                <div class="notifications-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="notification-icon unread"><i class="fas fa-bell" aria-hidden="true"></i></span>
                            <div>
                            <h1 class="h2 mb-1">Notifications</h1>
                            <p class="text-muted mb-0">Transaction updates, reminders and account alerts.</p>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <span class="small text-white-50">{{ number_format($notifications->total()) }} total</span>
                            <form method="POST" action="{{ route('account.notifications.read-all') }}">
                            @csrf
                                <button class="btn btn-light btn-sm" type="submit"><i class="fas fa-check-double me-1" aria-hidden="true"></i>Mark all as read</button>
                            </form>
                        </div>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

                <div class="notification-list bg-white shadow-md rounded">
                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                        <h2 class="h5 mb-0">Recent updates</h2>
                        <small class="text-muted">{{ $notifications->count() }} on this page</small>
                    </div>
                    @forelse ($notifications as $notification)
                        <article class="notification-item d-flex gap-3 p-3 p-md-4 {{ $notification->isRead() ? '' : 'unread' }}">
                            <span class="notification-icon {{ $notification->isRead() ? 'read' : 'unread' }}" aria-hidden="true">
                                <i class="fas fa-bell"></i>
                            </span>
                            <div class="flex-grow-1 min-width-0">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <h3 class="h6 mb-0">{{ $notification->title }}</h3>
                                        @unless ($notification->isRead())
                                            <span class="badge rounded-pill bg-primary">New</span>
                                        @endunless
                                    </div>
                                    <time class="small text-muted text-nowrap" datetime="{{ $notification->created_at?->toIso8601String() }}">
                                        {{ $notification->created_at?->diffForHumans() }}
                                    </time>
                                </div>
                                @if ($notification->body)
                                    <p class="notification-body text-muted mb-3 mt-2">{{ $notification->body }}</p>
                                @endif
                                <div class="notification-actions d-flex flex-wrap align-items-center gap-2">
                                    @if ($notification->url)
                                        <form method="POST" action="{{ route('account.notifications.read', $notification->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-primary" type="submit"><i class="fas fa-arrow-up-right-from-square me-1" aria-hidden="true"></i>Open update</button>
                                        </form>
                                    @endif
                                    @unless ($notification->isRead())
                                        <form method="POST" action="{{ route('account.notifications.read', $notification->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Mark as read</button>
                                        </form>
                                    @endunless
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-5 px-3">
                            <span class="notification-icon read mx-auto mb-3"><i class="fas fa-bell-slash" aria-hidden="true"></i></span>
                            <h2 class="h5">You’re all caught up</h2>
                            <p class="text-muted mb-0">Updates about your transactions and account will appear here.</p>
                        </div>
                    @endforelse

                    @if ($notifications->hasPages())
                        <div class="notification-pagination border-top p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <small class="text-muted">
                                Showing {{ $notifications->firstItem() }}–{{ $notifications->lastItem() }} of {{ number_format($notifications->total()) }}
                            </small>
                            {{ $notifications->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </main>
    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
</body>
</html>