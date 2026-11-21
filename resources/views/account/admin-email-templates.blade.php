<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Email templates - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .template-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .template-hero h1 { color: #fff !important; }
        .template-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .template-icon { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .template-create-icon { background: #eaf3fc; color: #2469a8; }
        .template-stat { border: 1px solid #e6ebf2; border-radius: .7rem; }
        .template-item { border: 1px solid #e6ebf2; border-radius: .7rem; }
        .template-item + .template-item { margin-top: .75rem; }
        .template-summary { cursor: pointer; list-style: none; }
        .template-summary::-webkit-details-marker { display: none; }
        .template-summary::after { content: "\f078"; font-family: "Font Awesome 6 Free"; font-weight: 900; color: #758195; }
        .template-item[open] .template-summary::after { content: "\f077"; }
        .template-body { white-space: pre-wrap; overflow-wrap: anywhere; }
        .template-editor { border-top: 1px solid #e6ebf2; }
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
                <div class="template-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="template-icon"><i class="fas fa-file-lines" aria-hidden="true"></i></span>
                            <div>
                                <a class="small text-white text-decoration-none" href="{{ route('admin.emails.campaigns') }}"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to campaigns</a>
                                <h1 class="h2 mt-2 mb-1">Email templates</h1>
                                <p class="text-muted mb-0">Reusable messages for support replies, direct email, and campaigns.</p>
                            </div>
                        </div>
                        <a class="btn btn-light btn-sm" href="{{ route('admin.emails') }}"><i class="fas fa-inbox me-1" aria-hidden="true"></i>Mailbox</a>
                    </div>
                </div>

                @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="template-stat bg-white p-3 h-100">
                            <div class="small text-muted">Total templates</div>
                            <div class="h4 mb-0">{{ number_format($templates->count()) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="template-stat bg-white p-3 h-100">
                            <div class="small text-muted">Active templates</div>
                            <div class="h4 mb-0">{{ number_format($templates->where('active', true)->count()) }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="template-icon template-create-icon"><i class="fas fa-plus" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 mb-1">Create a template</h2>
                            <p class="small text-muted mb-0">Save a reusable subject and message.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.emails.templates.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold" for="new-template-name">Template name</label>
                                <input class="form-control" id="new-template-name" name="name" maxlength="120" value="{{ old('name') }}" placeholder="e.g. Welcome message" required>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-semibold" for="new-template-subject">Subject</label>
                                <input class="form-control" id="new-template-subject" name="subject" maxlength="255" value="{{ old('subject') }}" placeholder="Email subject line" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="new-template-body">Message</label>
                                <textarea class="form-control" id="new-template-body" name="body" rows="6" maxlength="10000" placeholder="Write the reusable message..." required>{{ old('body') }}</textarea>
                                <small class="form-text text-muted">Placeholders: <code>&#123;&#123;name&#125;&#125;</code>, <code>&#123;&#123;email&#125;&#125;</code>, <code>&#123;&#123;subject&#125;&#125;</code>, <code>&#123;&#123;unsubscribe_url&#125;&#125;</code>.</small>
                            </div>
                            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <small class="text-muted">New templates are available immediately.</small>
                                <button class="btn btn-primary" type="submit"><i class="fas fa-plus me-1" aria-hidden="true"></i>Save template</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Saved templates</h2>
                            <p class="small text-muted mb-0">Select a template to review or edit its content and availability.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ $templates->count() }} total</span>
                    </div>
                    @forelse ($templates as $template)
                        <details class="template-item">
                            <summary class="template-summary d-flex align-items-center justify-content-between gap-3 p-3">
                                <span class="min-width-0">
                                    <span class="d-block fw-semibold">{{ $template->name }}</span>
                                    <small class="d-block text-muted text-truncate">{{ $template->subject }}</small>
                                </span>
                                <span class="badge bg-{{ $template->active ? 'success' : 'secondary' }}">{{ $template->active ? 'Active' : 'Inactive' }}</span>
                            </summary>
                            <div class="template-editor p-3">
                                <div class="small text-muted mb-3">Message preview</div>
                                <div class="template-body bg-light rounded p-3 mb-3">{{ $template->body }}</div>
                                <form method="POST" action="{{ route('admin.emails.templates.update', $template->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="row g-3">
                                    <div class="col-md-5"><label class="form-label fw-semibold" for="template-name-{{ $template->id }}">Template name</label><input class="form-control" id="template-name-{{ $template->id }}" name="name" maxlength="120" value="{{ $template->name }}" required></div>
                                    <div class="col-md-7"><label class="form-label fw-semibold" for="template-subject-{{ $template->id }}">Subject</label><input class="form-control" id="template-subject-{{ $template->id }}" name="subject" maxlength="255" value="{{ $template->subject }}" required></div>
                                    <div class="col-12"><label class="form-label fw-semibold" for="template-body-{{ $template->id }}">Message</label><textarea class="form-control" id="template-body-{{ $template->id }}" name="body" rows="5" maxlength="10000" required>{{ $template->body }}</textarea></div>
                                    <div class="col-md-8 d-flex align-items-center">
                                        <input type="hidden" name="active" value="0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="active" value="1" id="template-active-{{ $template->id }}" @checked($template->active)>
                                            <label class="form-check-label" for="template-active-{{ $template->id }}">Available for replies, composing, and campaigns</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-md-end"><button class="btn btn-sm btn-primary" type="submit">Save changes</button></div>
                                </div>
                                </form>
                            </div>
                        </details>
                    @empty
                        <div class="text-center rounded bg-light py-5 px-3">
                            <i class="fas fa-file-circle-plus fa-2x text-muted mb-3" aria-hidden="true"></i>
                            <h3 class="h6">No templates yet</h3>
                            <p class="small text-muted mb-0">Create a template above to use it in replies, direct email, and campaigns.</p>
                        </div>
                    @endforelse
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
