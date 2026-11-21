<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Email campaigns - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .campaign-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .campaign-hero h1 { color: #fff !important; }
        .campaign-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .campaign-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .campaign-create-card .campaign-icon { background: #eaf3fc; color: #2469a8; }
        .campaign-create-card { border: 1px solid #e6ebf2; }
        .campaign-note { border-left: 3px solid #2b74c8; background: #f3f7fc; }
        .campaign-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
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
                <div class="campaign-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="campaign-icon"><i class="fas fa-bullhorn" aria-hidden="true"></i></span>
                            <div>
                                <a class="small text-white text-decoration-none" href="{{ route('admin.emails') }}"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to mailbox</a>
                                <h1 class="h2 mt-2 mb-1">Email campaigns</h1>
                                <p class="text-muted mb-0">Reach verified users who remain subscribed.</p>
                            </div>
                        </div>
                        <a class="btn btn-light btn-sm" href="{{ route('admin.emails.templates') }}"><i class="fas fa-file-lines me-1" aria-hidden="true"></i>Manage templates</a>
                    </div>
                </div>
                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

                <div class="campaign-create-card bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="campaign-icon bg-light text-primary"><i class="fas fa-paper-plane" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Create a campaign</h2>
                            <p class="small text-muted mb-0">Choose an active template and give this send a name.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.emails.campaigns.store') }}">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold" for="campaign-name">Campaign name</label>
                                <input class="form-control" id="campaign-name" name="name" maxlength="120" value="{{ old('name') }}" placeholder="e.g. November service update" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold" for="campaign-template">Email template</label>
                                <select class="form-select" id="campaign-template" name="template_id" required>
                                    <option value="">Choose an active template</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template->id }}" @selected(old('template_id') == $template->id)>{{ $template->name }} — {{ $template->subject }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-grid">
                                <button class="btn btn-primary" type="submit" @disabled($templates->isEmpty())><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Queue</button>
                            </div>
                        </div>
                        @if ($templates->isEmpty())
                            <div class="small text-muted mt-2">There are no active templates. <a href="{{ route('admin.emails.templates') }}">Create or activate a template</a> before starting a campaign.</div>
                        @endif
                    </form>
                    <div class="campaign-note rounded p-3 mt-4 small">
                        <div class="fw-semibold mb-1"><i class="fas fa-circle-info text-primary me-1" aria-hidden="true"></i>Who receives this campaign?</div>
                        Delivery is scheduled in batches for verified users who have not unsubscribed. Unverified and unsubscribed users are excluded, and delivery failures are recorded.
                    </div>
                </div>

                <div class="bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div><h2 class="h5 mb-1">Campaign history</h2><p class="small text-muted mb-0">Delivery progress for your 50 most recent campaigns.</p></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle campaign-table mb-0">
                            <thead><tr><th>Campaign</th><th>Template</th><th>Status</th><th>Recipients</th><th>Sent</th><th>Failed</th><th>Created</th></tr></thead>
                            <tbody>
                            @forelse ($campaigns as $campaign)
                                @php
                                    $campaignBadge = match ($campaign->status) {
                                        'completed' => 'success',
                                        'sending' => 'info',
                                        'queued' => 'warning text-dark',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $campaign->name }}</td>
                                    <td>{{ $campaign->template?->name ?: 'Deleted template' }}</td>
                                    <td><span class="badge bg-{{ $campaignBadge }}">{{ ucfirst($campaign->status) }}</span></td>
                                    <td>{{ number_format($campaign->recipients_count) }}</td>
                                    <td>{{ number_format($campaign->sent_count) }}</td>
                                    <td>{{ number_format($campaign->failed_count) }}</td>
                                    <td class="text-nowrap">{{ $campaign->created_at?->format('d M Y, H:i') ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-5"><i class="fas fa-bullhorn fa-2x d-block mb-3" aria-hidden="true"></i><span class="fw-semibold d-block text-dark">No campaigns yet</span>Use the campaign form above to schedule your first send.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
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
