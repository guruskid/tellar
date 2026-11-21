<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Email center - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .mail-center-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .mail-center-hero h1 { color: #fff !important; }
        .mail-center-hero .text-muted { color: rgba(255,255,255,.72) !important; }
        .mail-nav-link { border: 1px solid #e6eaf0; border-radius: .65rem; color: #536174; }
        .mail-nav-link.active { background: #edf4ff; border-color: #b7d0f7; color: #1556a5; }
        .mail-message-card { border: 1px solid #e8edf3; border-radius: .75rem; }
        .mail-message-card + .mail-message-card { margin-top: .75rem; }
        .mail-avatar { width: 2.6rem; height: 2.6rem; flex: 0 0 2.6rem; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #edf4ff; color: #1556a5; }
        .mail-message-content { white-space: pre-wrap; overflow-wrap: anywhere; max-height: 280px; overflow: auto; color: #39465a; background: #f3f6fa; border-radius: .5rem; padding: .85rem 1rem; }
        .mail-message-snippet { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
    </style>
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'emails'])</aside>
            <section class="col-lg-9">
                <div class="mail-center-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                        <div>
                            <h1 class="h2 mb-2">Email center</h1>
                            <p class="text-muted mb-0">A single place to manage support conversations and outreach.</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <a class="btn btn-warning btn-sm" href="{{ route('admin.emails.compose') }}"><i class="fas fa-pen me-1" aria-hidden="true"></i>Compose</a>
                            <a class="btn btn-light btn-sm" href="{{ route('admin.emails.campaigns') }}"><i class="fas fa-bullhorn me-1" aria-hidden="true"></i>Campaigns</a>
                            <a class="btn btn-light btn-sm" href="{{ route('admin.emails.templates') }}"><i class="fas fa-file-lines me-1" aria-hidden="true"></i>Templates</a>
                            <form method="POST" action="{{ route('admin.emails.sync') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-light btn-sm" type="submit" @disabled(!$imapConfigured)>
                                    <i class="fas fa-rotate me-1" aria-hidden="true"></i>Sync mailbox
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @unless ($imapConfigured)
                    <div class="alert alert-warning">
                        <i class="fas fa-triangle-exclamation me-1" aria-hidden="true"></i>
                        IMAP is not configured. Set <code>SUPPORT_IMAP_HOST</code>, <code>SUPPORT_IMAP_USERNAME</code> and
                        <code>SUPPORT_IMAP_PASSWORD</code> — or the existing <code>MAIL_*</code> values — then run
                        <code>php artisan optimize</code>.
                    </div>
                @endunless

                <div class="bg-white shadow-md rounded p-3 p-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Mailbox</h2>
                            <p class="small text-muted mb-0">
                                Sent mail is archived automatically; inbox messages sync from IMAP.
                                @if ($lastSyncedAt)
                                    <span class="text-nowrap">Last sync {{ $lastSyncedAt->diffForHumans() }}@if ($lastSyncResult && array_key_exists('imported', $lastSyncResult)) · {{ number_format((int) $lastSyncResult['imported']) }} new @endif</span>
                                @else
                                    <span class="text-nowrap">Not synced yet.</span>
                                @endif
                            </p>
                        </div>
                        <form method="GET" action="{{ route('admin.emails') }}" class="d-flex gap-2">
                            <input type="hidden" name="mailbox" value="{{ $mailbox }}">
                            <label class="visually-hidden" for="email-search">Search email</label>
                            <input class="form-control form-control-sm" id="email-search" name="search" value="{{ $search }}" maxlength="254" placeholder="Search email..." style="min-width:220px">
                            <button class="btn btn-primary btn-sm" type="submit" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i></button>
                            @if ($search !== '')<a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.emails', ['mailbox' => $mailbox]) }}">Clear</a>@endif
                        </form>
                    </div>
                    <div class="d-flex flex-wrap gap-2 border-bottom pb-3 mb-3">
                        <a class="mail-nav-link text-decoration-none px-3 py-2 {{ $mailbox === 'inbox' ? 'active' : '' }}" href="{{ route('admin.emails', ['mailbox' => 'inbox', 'search' => $search ?: null]) }}">
                            <i class="fas fa-inbox me-1" aria-hidden="true"></i>Inbox <span class="badge bg-secondary ms-1">{{ number_format($inboxCount) }}</span>
                        </a>
                        <a class="mail-nav-link text-decoration-none px-3 py-2 {{ $mailbox === 'sent' ? 'active' : '' }}" href="{{ route('admin.emails', ['mailbox' => 'sent', 'search' => $search ?: null]) }}">
                            <i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Sent <span class="badge bg-secondary ms-1">{{ number_format($sentCount) }}</span>
                        </a>
                        <a class="mail-nav-link text-decoration-none px-3 py-2 {{ $mailbox === 'all' ? 'active' : '' }}" href="{{ route('admin.emails', ['mailbox' => 'all', 'search' => $search ?: null]) }}">
                            <i class="fas fa-envelope-open-text me-1" aria-hidden="true"></i>All mail
                        </a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h6 text-muted mb-0">{{ ucfirst($mailbox) }} messages</h3>
                        <small class="text-muted">{{ $emails->total() }} total</small>
                    </div>
                    @forelse ($emails as $email)
                        <article class="mail-message-card p-3">
                            <div class="d-flex gap-3">
                                <span class="mail-avatar" aria-hidden="true"><i class="fas {{ $email->direction === 'inbound' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i></span>
                                <div class="flex-grow-1 min-width-0">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <div class="text-break">
                                            <span class="fw-semibold">{{ $email->direction === 'inbound' ? ($email->sender ?: 'Unknown sender') : ($email->recipient ?: 'Unknown recipient') }}</span>
                                            <span class="badge {{ $email->direction === 'inbound' ? 'bg-primary' : 'bg-light text-dark' }} ms-1">{{ $email->direction === 'inbound' ? 'Received' : 'Sent' }}</span>
                                        </div>
                                        <small class="text-muted text-nowrap">{{ $email->received_at?->format('d M Y, H:i') ?? $email->created_at?->format('d M Y, H:i') }}</small>
                                    </div>
                                    <div class="small text-muted text-break mt-1">
                                        <span>From {{ $email->sender ?: '—' }}</span>
                                        <span class="mx-1">·</span>
                                        <span>To {{ $email->recipient ?: '—' }}</span>
                                    </div>
                                    <h4 class="h6 mt-2 mb-2">
                                        <a class="text-decoration-none text-dark" href="{{ route('admin.emails.show', $email->id) }}">
                                            {{ $email->subject ?: '(no subject)' }}
                                        </a>
                                    </h4>
                                    <p class="small text-muted mail-message-snippet mb-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags((string) $email->body), 220) ?: 'No message content available.' }}
                                    </p>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.emails.show', $email->id) }}">
                                        <i class="fas fa-envelope-open-text me-1" aria-hidden="true"></i>Read email
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="text-center rounded bg-light py-5 px-3">
                            <i class="fas fa-inbox fa-2x text-muted mb-3" aria-hidden="true"></i>
                            <h3 class="h6">Nothing in this mailbox yet</h3>
                            <p class="small text-muted mb-0">{{ $search !== '' ? 'Try another search or clear the current filter.' : 'New messages will appear here when available.' }}</p>
                        </div>
                    @endforelse
                    @if ($emails->hasPages())
                        <div class="border-top mt-3 pt-3">{{ $emails->links() }}</div>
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
