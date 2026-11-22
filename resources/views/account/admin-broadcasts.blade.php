<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Broadcast Center - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .broadcast-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .broadcast-hero h1 { color: #fff !important; }
        .broadcast-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .broadcast-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .broadcast-mark-light { background: #eaf3fc; color: #2469a8; }
        .broadcast-summary { border: 1px solid #e6ebf2; border-radius: .7rem; }
        .broadcast-table { min-width: 760px; }
        .broadcast-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .broadcast-actions { white-space: nowrap; }
    </style>
</head>

<body>
    @include('account.partials.preloader')

    <div id="main-wrapper">

        @include('account.partials.header')

        <main class="container mt-4 mb-5">
            <div class="row g-4">
                <aside class="col-lg-3">
                    @include('account.partials.admin-navigation', ['active' => 'broadcasts'])
                </aside>

                <section class="col-lg-9">
                    @php
                        $formKey = old('_form');
                        $totalCampaigns = $campaigns instanceof \Illuminate\Pagination\AbstractPaginator
                            ? $campaigns->total()
                            : count($campaigns);
                    @endphp

                    {{-- Hero --}}
                    <div class="broadcast-hero shadow-md rounded p-4 p-md-5 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <span class="broadcast-mark"><i class="fas fa-bullhorn" aria-hidden="true"></i></span>
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                    <h1 class="h2 mb-0">Broadcast Center</h1>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#testModal">
                                            <i class="fas fa-vial me-1" aria-hidden="true"></i>Send test
                                        </button>
                                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createModal">
                                            <i class="fas fa-plus me-1" aria-hidden="true"></i>Create broadcast
                                        </button>
                                    </div>
                                </div>
                                <p class="text-muted mb-0">Send your own templates to opted-in users over Email, WhatsApp, or Telegram.</p>
                            </div>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any() && !$formKey)
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Summary --}}
                    <div class="broadcast-summary bg-white shadow-md rounded p-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="broadcast-mark broadcast-mark-light"><i class="fas fa-paper-plane" aria-hidden="true"></i></span>
                            <div>
                                <div class="small text-muted">Your broadcasts</div>
                                <div class="h5 mb-0">{{ number_format($totalCampaigns) }} saved</div>
                            </div>
                            <small class="text-muted ms-auto d-none d-sm-block">Pause, resume, cancel or retry a campaign from its actions.</small>
                        </div>
                    </div>

                    {{-- Campaign history --}}
                    <div class="bg-white shadow-md rounded p-3 p-md-4 mb-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle broadcast-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Channel</th>
                                        <th>Status</th>
                                        <th>Recipients</th>
                                        <th>Sent</th>
                                        <th>Failed</th>
                                        <th>Skipped</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($campaigns as $campaign)
                                        @php
                                            $badge = match ($campaign->status) {
                                                'completed' => 'success',
                                                'sending' => 'info',
                                                'queued', 'scheduled', 'importing' => 'warning text-dark',
                                                'paused' => 'secondary',
                                                'cancelled' => 'danger',
                                                default => 'secondary',
                                            };
                                            $progress = $campaign->total_recipients > 0
                                                ? round(($campaign->sent_count + $campaign->failed_count + $campaign->skipped_count) / $campaign->total_recipients * 100)
                                                : 0;
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $campaign->name }}
                                                <div class="progress mt-1" style="height:4px"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>
                                            </td>
                                            <td>{{ ucfirst($campaign->channel) }}</td>
                                            <td><span class="badge bg-{{ $badge }}">{{ ucfirst($campaign->status) }}</span></td>
                                            <td>{{ number_format($campaign->total_recipients) }}</td>
                                            <td>{{ number_format($campaign->sent_count) }}</td>
                                            <td>{{ number_format($campaign->failed_count) }}</td>
                                            <td>{{ number_format($campaign->skipped_count) }}</td>
                                            <td class="broadcast-actions">
                                                @if (in_array($campaign->status, ['queued', 'sending', 'scheduled'], true))
                                                    <form method="POST" action="{{ route('admin.broadcasts.pause', $campaign->id) }}" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-warning" type="submit" title="Pause" aria-label="Pause"><i class="fas fa-pause" aria-hidden="true"></i></button>
                                                    </form>
                                                @endif
                                                @if ($campaign->status === 'paused')
                                                    <form method="POST" action="{{ route('admin.broadcasts.resume', $campaign->id) }}" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-success" type="submit" title="Resume" aria-label="Resume"><i class="fas fa-play" aria-hidden="true"></i></button>
                                                    </form>
                                                @endif
                                                @if ($campaign->failed_count > 0)
                                                    <form method="POST" action="{{ route('admin.broadcasts.retry', $campaign->id) }}" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-primary ms-1" type="submit" title="Retry failed" aria-label="Retry failed"><i class="fas fa-rotate-right" aria-hidden="true"></i></button>
                                                    </form>
                                                @endif
                                                @if (in_array($campaign->status, ['queued', 'sending', 'scheduled', 'paused'], true))
                                                    <form method="POST" action="{{ route('admin.broadcasts.cancel', $campaign->id) }}" class="d-inline" onsubmit="return confirm('Cancel this broadcast?')">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-danger ms-1" type="submit" title="Cancel" aria-label="Cancel"><i class="fas fa-ban" aria-hidden="true"></i></button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-5">
                                                <i class="fas fa-bullhorn fa-2x d-block mb-3" aria-hidden="true"></i>
                                                <span class="fw-semibold d-block text-dark">No broadcasts yet</span>
                                                Create a broadcast to message your opted-in audience.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if (method_exists($campaigns, 'links'))
                            {{ $campaigns->links() }}
                        @endif
                    </div>

                    {{-- Templates --}}
                    <div class="bg-white shadow-md rounded p-3 p-md-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0">Templates</h2>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#templateModal">
                                <i class="fas fa-plus me-1" aria-hidden="true"></i>New template
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle broadcast-table mb-0" style="min-width:0">
                                <thead>
                                    <tr><th>Name</th><th>Channel</th><th>Subject</th><th>Active</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($templates as $template)
                                        <tr>
                                            <td class="fw-semibold">{{ $template->name }}</td>
                                            <td>{{ ucfirst($template->channel) }}</td>
                                            <td class="small">{{ $template->subject ?: '—' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $template->active ? 'success' : 'secondary' }}">{{ $template->active ? 'Yes' : 'No' }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">No templates yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="alert alert-light border small mb-0">
                        <i class="fas fa-shield-halved me-1" aria-hidden="true"></i>
                        Anti-ban safeguards: only opted-in contacts are included, destinations are deduplicated, delivery runs in small batches with randomized delays, chat channels pause during quiet hours, failed sends retry with backoff, and daily caps protect sender reputation. No WhatsApp/Telegram template billing is used — all messages are sent as plain text. Sending 1M recipients will take days or weeks by design; this is the safe way to avoid bans. Uploaded lists are imported asynchronously; only send to people who have consented, otherwise providers may ban the number.
                    </div>
                </section>
            </div>
        </main>

        @include('account.partials.footer')
    </div>

    <!-- ======================================= -->
    <!--         MODAL: CREATE BROADCAST         -->
    <!-- ======================================= -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.broadcasts.store') }}" enctype="multipart/form-data" id="create-form">
                    @csrf
                    <input type="hidden" name="_form" value="create">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createModalLabel">Create a broadcast</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any() && $formKey === 'create')
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="broadcast-name">Campaign name</label>
                                <input class="form-control" id="broadcast-name" name="name" maxlength="120" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="broadcast-channel">Channel</label>
                                <select class="form-select" name="channel" id="broadcast-channel" required>
                                    <option value="email" @selected(old('channel') === 'email')>Email</option>
                                    <option value="whatsapp" @selected(old('channel') === 'whatsapp')>WhatsApp</option>
                                    <option value="telegram" @selected(old('channel') === 'telegram')>Telegram</option>
                                    <option value="in_app" @selected(old('channel') === 'in_app')>In-app / Push</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="broadcast-template">Template (optional)</label>
                                <select class="form-select" name="template_id" id="broadcast-template">
                                    <option value="">Start with a blank message</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template->id }}" data-channel="{{ $template->channel }}" data-subject="{{ $template->subject }}" data-body="{{ $template->body }}" @selected((string) old('template_id') === (string) $template->id)>{{ $template->name }} ({{ $template->channel }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="broadcast-audience">Audience</label>
                                <select class="form-select" name="audience" id="broadcast-audience" required>
                                    @foreach ($audiences as $key => $label)
                                        <option value="{{ $key }}" @selected(old('audience', 'all_contacts') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" id="contact-list-row">
                                <label class="form-label" for="contact-list-select">Saved contact list</label>
                                <select class="form-select" name="contact_list_id" id="contact-list-select">
                                    <option value="">Upload a new list</option>
                                    @foreach ($contactLists as $list)
                                        <option value="{{ $list->id }}" data-channel="{{ $list->channel }}" @selected((string) old('contact_list_id') === (string) $list->id)>{{ $list->name }} ({{ ucfirst($list->channel) }}, {{ number_format($list->total_recipients) }} contacts)</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Used when Audience is an uploaded list. Saved lists are kept for reuse.</div>
                            </div>
                            <div class="col-md-6" id="contacts-file-row">
                                <label class="form-label" for="contacts-file">Contact list (CSV)</label>
                                <input class="form-control" id="contacts-file" type="file" name="contacts_file" accept=".csv,.txt,text/csv,text/plain">
                                <div class="form-text">Required for an uploaded-list audience unless a saved list is selected. Header row with <code>email</code>, <code>phone</code>/<code>number</code> or <code>telegram_id</code>/<code>chat_id</code>; optional <code>name</code>. Max 50MB.</div>
                            </div>
                            <div class="col-12" id="subject-row">
                                <label class="form-label" for="broadcast-subject">Subject (email only)</label>
                                <input class="form-control" name="subject" id="broadcast-subject" maxlength="255" value="{{ old('subject') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="broadcast-body">Message</label>
                                <textarea class="form-control" name="body" id="broadcast-body" rows="7" maxlength="20000" required>{{ old('body') }}</textarea>
                                <div class="form-text">Placeholders: &#123;&#123;name&#125;&#125;, &#123;&#123;first_name&#125;&#125;, &#123;&#123;email&#125;&#125;, &#123;&#123;phone&#125;&#125;, &#123;&#123;referral&#125;&#125;, &#123;&#123;app_url&#125;&#125;, &#123;&#123;preferences_url&#125;&#125; (email adds &#123;&#123;unsubscribe_url&#125;&#125;). Sent as plain text — no WhatsApp/Telegram template billing.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="scheduled_at">Schedule (optional)</label>
                                <input class="form-control" id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit" id="create-submit"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i>Queue broadcast</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ======================================= -->
    <!--            MODAL: SEND TEST             -->
    <!-- ======================================= -->
    <div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.broadcasts.test') }}">
                    @csrf
                    <input type="hidden" name="_form" value="test">
                    <div class="modal-header">
                        <h5 class="modal-title" id="testModalLabel">Send a test message to yourself</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any() && $formKey === 'test')
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label" for="test-channel">Channel</label>
                            <select class="form-select" id="test-channel" name="channel" required>
                                <option value="email" @selected($formKey === 'test' && old('channel') === 'email')>Email</option>
                                <option value="whatsapp" @selected($formKey === 'test' && old('channel') === 'whatsapp')>WhatsApp</option>
                                <option value="telegram" @selected($formKey === 'test' && old('channel') === 'telegram')>Telegram</option>
                                <option value="in_app" @selected($formKey === 'test' && old('channel') === 'in_app')>In-app / Push</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="test-subject">Subject (email)</label>
                            <input class="form-control" id="test-subject" name="subject" value="{{ $formKey === 'test' ? old('subject') : '' }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="test-body">Test message</label>
                            <textarea class="form-control" id="test-body" name="body" rows="4" required>{{ $formKey === 'test' ? old('body') : '' }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Send test</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ======================================= -->
    <!--           MODAL: NEW TEMPLATE           -->
    <!-- ======================================= -->
    <div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.broadcasts.templates.store') }}">
                    @csrf
                    <input type="hidden" name="_form" value="template">
                    <div class="modal-header">
                        <h5 class="modal-title" id="templateModalLabel">New template</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any() && $formKey === 'template')
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label" for="tpl-name">Template name</label>
                            <input class="form-control" id="tpl-name" name="name" value="{{ $formKey === 'template' ? old('name') : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="tpl-channel">Channel</label>
                            <select class="form-select" id="tpl-channel" name="channel" required>
                                <option value="email" @selected($formKey === 'template' && old('channel') === 'email')>Email</option>
                                <option value="whatsapp" @selected($formKey === 'template' && old('channel') === 'whatsapp')>WhatsApp</option>
                                <option value="telegram" @selected($formKey === 'template' && old('channel') === 'telegram')>Telegram</option>
                                <option value="in_app" @selected($formKey === 'template' && old('channel') === 'in_app')>In-app / Push</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="tpl-subject">Subject (email)</label>
                            <input class="form-control" id="tpl-subject" name="subject" value="{{ $formKey === 'template' ? old('subject') : '' }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="tpl-body">Message body</label>
                            <textarea class="form-control" id="tpl-body" name="body" rows="5" required>{{ $formKey === 'template' ? old('body') : '' }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Save template</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>
        (function () {
            const channelSelect = document.getElementById('broadcast-channel');
            const templateSelect = document.getElementById('broadcast-template');
            const subjectInput = document.getElementById('broadcast-subject');
            const subjectRow = document.getElementById('subject-row');
            const bodyInput = document.getElementById('broadcast-body');
            const contactListSelect = document.getElementById('contact-list-select');

            // <option hidden> is ignored by some browsers (e.g. Safari), so also toggle disabled.
            function filterOptionsByChannel(select) {
                const channel = channelSelect.value;
                Array.from(select.options).forEach(function (option) {
                    if (!option.value) return;
                    const match = option.dataset.channel === channel;
                    option.hidden = !match;
                    option.disabled = !match;
                });
                if (select.selectedOptions[0] && select.selectedOptions[0].disabled) {
                    select.value = '';
                }
            }

            function toggleSubject() {
                const isEmail = channelSelect.value === 'email';
                subjectRow.style.display = isEmail ? '' : 'none';
                subjectInput.disabled = !isEmail;
            }

            channelSelect.addEventListener('change', function () {
                filterOptionsByChannel(templateSelect);
                filterOptionsByChannel(contactListSelect);
                toggleSubject();
            });

            templateSelect.addEventListener('change', function () {
                const option = this.selectedOptions[0];
                if (!option || !option.value) return;
                if (option.dataset.subject) subjectInput.value = option.dataset.subject;
                if (option.dataset.body) bodyInput.value = option.dataset.body;
            });

            filterOptionsByChannel(templateSelect);
            filterOptionsByChannel(contactListSelect);
            toggleSubject();

            // ---- Prevent double queueing: disable the button once the broadcast is sent ----
            const form = document.getElementById('create-form');
            const submitBtn = document.getElementById('create-submit');
            const submitHtml = submitBtn.innerHTML;
            form.addEventListener('submit', function (e) {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Processing...';
            });

            // Back button can restore the page with the button still disabled.
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                form.dataset.submitting = '0';
                submitBtn.disabled = false;
                submitBtn.innerHTML = submitHtml;
            });

            // ---- Re-open the right popup if its form failed validation ----
            @if ($errors->any() && $formKey)
                (function () {
                    var ids = { create: 'createModal', test: 'testModal', template: 'templateModal' };
                    var id = ids[@json($formKey)];
                    if (id) new bootstrap.Modal(document.getElementById(id)).show();
                })();
            @endif
        })();
    </script>
</body>

</html>