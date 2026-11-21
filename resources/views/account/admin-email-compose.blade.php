<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Compose - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .compose-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .compose-hero h1 { color: #fff !important; }
        .compose-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .compose-card { border: 1px solid #e7ebf1; }
        .compose-card-header { border-bottom: 1px solid #e9edf2; }
        .compose-label { font-size: .82rem; font-weight: 600; color: #39465a; }
        .compose-message { min-height: 280px; resize: vertical; }
        .compose-meta { background: #f7f9fc; border: 1px solid #e7ebf1; border-radius: .6rem; }
        @media (max-width: 575.98px) {
            .compose-actions { width: 100%; }
            .compose-actions .btn { flex: 1; }
        }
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
                <div class="compose-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <a class="small text-white text-decoration-none" href="{{ route('admin.emails') }}"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to mailbox</a>
                            <h1 class="h2 mt-3 mb-1">Compose email</h1>
                            <p class="text-muted mb-0">Write and send a direct message to one recipient.</p>
                        </div>
                        <span class="badge bg-light text-primary px-3 py-2"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>New message</span>
                    </div>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                <div class="compose-card bg-white shadow-md rounded">
                    <form method="POST" action="{{ route('admin.emails.compose.send') }}">
                        @csrf
                        <div class="compose-card-header d-flex align-items-center gap-2 px-4 py-3">
                            <i class="fas fa-envelope text-primary" aria-hidden="true"></i>
                            <span class="fw-semibold">New message</span>
                            <span class="small text-muted ms-auto">All fields marked required must be completed</span>
                        </div>
                        <div class="p-3 p-md-4">
                            <div class="compose-meta p-3 mb-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="compose-label form-label" for="compose-email">To <span class="text-danger">*</span></label>
                                        <input class="form-control" id="compose-email" name="email" type="email" maxlength="254" value="{{ old('email') }}" placeholder="customer@example.com" autocomplete="email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="compose-label form-label" for="compose-name">Recipient name <span class="small fw-normal text-muted">(optional)</span></label>
                                        <input class="form-control" id="compose-name" name="name" maxlength="120" value="{{ old('name') }}" placeholder="Customer name" autocomplete="name">
                                    </div>
                                    <div class="col-12">
                                        <label class="compose-label form-label" for="compose-template">Use a template <span class="small fw-normal text-muted">(optional)</span></label>
                                        <select class="form-select" id="compose-template" name="template_id">
                                            <option value="">Start with a blank email</option>
                                            @foreach ($templates as $template)
                                                <option value="{{ $template->id }}" data-subject="{{ $template->subject }}" data-body="{{ $template->body }}" @selected(old('template_id') == $template->id)>{{ $template->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="compose-label form-label" for="compose-subject">Subject <span class="text-danger">*</span></label>
                                <input class="form-control" id="compose-subject" name="subject" maxlength="255" value="{{ old('subject') }}" placeholder="Add a subject" required>
                            </div>
                            <div class="mb-4">
                                <label class="compose-label form-label" for="compose-body">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control compose-message" id="compose-body" name="body" rows="10" maxlength="10000" placeholder="Write your email here..." required>{{ old('body') }}</textarea>
                                <div class="d-flex flex-wrap justify-content-between gap-2 mt-2">
                                    <small class="form-text text-muted">Available placeholders: <code>&#123;&#123;name&#125;&#125;</code>, <code>&#123;&#123;email&#125;&#125;</code>, <code>&#123;&#123;subject&#125;&#125;</code>.</small>
                                    <small class="form-text text-muted">Maximum 10,000 characters</small>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <a class="btn btn-outline-secondary" href="{{ route('admin.emails') }}">Cancel</a>
                                <button class="btn btn-primary px-4" type="submit"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Send email</button>
                            </div>
                        </div>
                    </form>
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
<script>
    document.getElementById('compose-template')?.addEventListener('change', function () {
        const option = this.selectedOptions[0];
        if (!option.value) return;
        document.getElementById('compose-subject').value = option.dataset.subject || '';
        document.getElementById('compose-body').value = option.dataset.body || '';
    });
</script>
</body>
</html>
