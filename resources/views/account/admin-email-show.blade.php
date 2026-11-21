<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>{{ $email->subject ?: 'Email' }} - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .mail-read-shell { border: 1px solid #e8edf3; border-radius: 1rem; background: #fff; overflow: hidden; }
        .mail-read-head { padding: clamp(1.1rem, 3vw, 1.6rem); border-bottom: 1px solid #edf1f6; background: linear-gradient(135deg, #f8fbff, #eff5fb); }
        .mail-read-subject { color: #1b304d; font-size: clamp(1.2rem, 2.5vw, 1.6rem); font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
        .mail-read-badge { padding: .45rem .7rem; font-size: .72rem; font-weight: 650; }
        .mail-read-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: .9rem 1.4rem; margin: 0; padding: 1.1rem clamp(1.1rem, 3vw, 1.6rem); border-bottom: 1px solid #edf1f6; background: #fbfcfe; }
        .mail-read-meta dt { margin-bottom: .15rem; color: #7b8a9e; font-size: .72rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .mail-read-meta dd { margin-bottom: 0; color: #263b57; font-size: .87rem; font-weight: 600; overflow-wrap: anywhere; }
        .mail-read-body-wrap { padding: clamp(1.15rem, 3vw, 1.75rem); }
        .mail-read-body { max-width: 78ch; color: #2c3e56; font-size: .94rem; line-height: 1.8; white-space: pre-wrap; overflow-wrap: anywhere; }
        .mail-read-body:empty::before { color: #8a97a8; content: "No message content available."; }
        .mail-read-frame { display: block; width: 100%; min-height: 320px; border: 0; border-radius: .6rem; background: #fff; }
        .mail-read-note { border-left: 3px solid #d8e4f1; padding: .15rem 0 .15rem 1rem; color: #6a7a8e; }
        .mail-reply { border-top: 1px solid #edf1f6; padding: clamp(1.1rem, 3vw, 1.6rem); background: #fbfcfe; }
        .mail-reply form { max-width: 720px; }
        .mail-back-link { text-decoration: none; font-weight: 600; }
        @media print {
            #header, #footer, #back-to-top, #preloader, .no-print { display: none !important; }
            .col-lg-9 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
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
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <a class="mail-back-link text-primary" href="{{ route('admin.emails', ['mailbox' => $mailbox]) }}">
                        <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to {{ $mailbox }}
                    </a>
                    <div class="d-flex gap-2 no-print">
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="window.print()">
                            <i class="fas fa-print me-1" aria-hidden="true"></i>Print
                        </button>
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <article class="mail-read-shell shadow-md">
                    <header class="mail-read-head">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div class="small text-muted mb-2">
                                    <span class="badge bg-{{ $email->direction === 'inbound' ? 'primary' : 'secondary' }} mail-read-badge">
                                        <i class="fas {{ $email->direction === 'inbound' ? 'fa-arrow-down' : 'fa-arrow-up' }} me-1" aria-hidden="true"></i>
                                        {{ $email->direction === 'inbound' ? 'Received' : 'Sent' }}
                                    </span>
                                    <span class="ms-2">{{ $email->folder ?: ucfirst($mailbox) }}</span>
                                </div>
                                <h1 class="mail-read-subject mb-0">{{ $email->subject ?: '(no subject)' }}</h1>
                            </div>
                            <span class="text-muted small text-nowrap">
                                {{ $email->received_at?->format('d M Y, H:i') ?? $email->created_at?->format('d M Y, H:i') }}
                            </span>
                        </div>
                    </header>

                    <dl class="mail-read-meta">
                        <div>
                            <dt>From</dt>
                            <dd>{{ $email->sender ?: 'Unknown sender' }}</dd>
                        </div>
                        <div>
                            <dt>To</dt>
                            <dd>{{ $email->recipient ?: 'Unknown recipient' }}</dd>
                        </div>
                        <div>
                            <dt>Direction</dt>
                            <dd>{{ $email->direction === 'inbound' ? 'Inbound mail' : 'Outbound mail' }}</dd>
                        </div>
                        <div>
                            <dt>Folder</dt>
                            <dd>{{ $email->folder ?: ucfirst($mailbox) }}</dd>
                        </div>
                        @if ($email->message_id)
                            <div>
                                <dt>Message ID</dt>
                                <dd class="fw-normal small">{{ $email->message_id }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mail-read-body-wrap">
                        @php
                            $frameDocument = $email->body_html
                                ? '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><base target="_blank"><style>html{background:#fff}body{margin:0;padding:20px;font-family:Arial,Helvetica,sans-serif;color:#2c3e56;line-height:1.65;overflow-wrap:anywhere}img{max-width:100%;height:auto}table{max-width:100%}</style></head><body>'.$email->body_html.'</body></html>'
                                : null;
                        @endphp
                        @if ($frameDocument)
                            <iframe
                                class="mail-read-frame"
                                title="Email body"
                                sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox"
                                srcdoc="{{ $frameDocument }}"
                                data-mail-frame
                            ></iframe>
                            <p class="mail-read-note small mb-0 mt-3">
                                <i class="fas fa-shield-halved me-1" aria-hidden="true"></i>
                                HTML email is shown in a sandboxed frame.
                            </p>
                        @else
                            <div class="mail-read-body">{{ $email->body ?: 'No message content available.' }}</div>
                        @endif
                    </div>

                    @if ($email->direction === 'inbound' && $email->sender)
                        <div class="mail-reply no-print">
                            <h2 class="h6 mb-3"><i class="fas fa-reply me-1 text-primary" aria-hidden="true"></i>Reply to {{ $email->sender }}</h2>
                            <form method="POST" action="{{ route('admin.emails.reply', $email->id) }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email->sender }}">
                                <input type="hidden" name="name" value="{{ $email->user ? trim($email->user->fName . ' ' . $email->user->lName) : $email->sender }}">

                                <div class="row g-2 mb-2">
                                    <div class="col-md-8">
                                        <label class="form-label small mb-1" for="reply-subject">Subject</label>
                                        <input class="form-control form-control-sm" id="reply-subject" name="subject" maxlength="255" value="{{ old('subject', $replySubject) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1" for="email-template">Template (optional)</label>
                                        <select class="form-select form-select-sm" id="email-template" name="template_id">
                                            <option value="">No template</option>
                                            @foreach ($replyTemplates as $template)
                                                <option value="{{ $template['id'] }}"
                                                        data-subject="{{ $template['subject'] }}"
                                                        data-body="{{ $template['body'] }}">
                                                    {{ $template['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <label class="form-label small mb-1" for="reply-body">Message</label>
                                <textarea class="form-control form-control-sm" id="reply-body" name="body" rows="7" maxlength="10000" placeholder="Write your reply...">{{ old('body') }}</textarea>

                                <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                                    <button class="btn btn-sm btn-primary" type="submit">
                                        <i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Send reply
                                    </button>
                                    <small class="text-muted">Leave the message blank to use the selected template, or type your own reply.</small>
                                </div>
                            </form>
                        </div>
                    @endif
                </article>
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
    (function () {
        document.querySelectorAll('[data-mail-frame]').forEach(function (frame) {
            var resize = function () {
                try {
                    var doc = frame.contentDocument;
                    if (!doc || !doc.body) {
                        return;
                    }
                    var height = Math.max(doc.body.scrollHeight, doc.documentElement.scrollHeight);
                    frame.style.height = Math.min(Math.max(height + 8, 320), 4000) + 'px';
                } catch (error) {
                    // Keep the default height if the document is unavailable.
                }
            };

            frame.addEventListener('load', function () {
                resize();
                if (window.ResizeObserver && frame.contentDocument && frame.contentDocument.body) {
                    new ResizeObserver(resize).observe(frame.contentDocument.body);
                }
            });
        });

        var templateSelect = document.getElementById('email-template');
        if (templateSelect) {
            templateSelect.addEventListener('change', function () {
                var option = templateSelect.options[templateSelect.selectedIndex];
                if (!option || !option.value) {
                    return;
                }

                var subject = document.getElementById('reply-subject');
                var body = document.getElementById('reply-body');
                if (subject && option.dataset.subject) {
                    subject.value = option.dataset.subject;
                }
                if (body && option.dataset.body) {
                    body.value = option.dataset.body;
                }
            });
        }
    })();
</script>
</body>
</html>
