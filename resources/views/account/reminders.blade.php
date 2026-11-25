<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill Reminders - Tellar</title>
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
    <style>
        .reminders-hero { background: linear-gradient(120deg, #102b55, #2254a2); color: #fff; }
        .reminders-hero h1 { color: #fff !important; }
        .reminders-hero .text-muted { color: rgba(255,255,255,.76) !important; }
        .reminders-mark { width: 3rem; height: 3rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: rgba(255,255,255,.14); color: #fff; }
        .reminders-panel { border: 1px solid #e6ebf2; }
        .reminders-table { min-width: 930px; }
        .reminders-table thead th { color: #687386; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .reminders-table tbody tr:last-child td { border-bottom: 0; }
        .reminder-actions { min-width: 210px; }
        .reminder-actions form { margin: 0; }
        .reminder-date { white-space: nowrap; }
        .reminder-service-icon { width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .55rem; background: #edf4ff; color: #2469a8; }
        .reminder-edit-form { min-width: 230px; }
        .reminder-summary { cursor: pointer; color: #2469a8; }
        /* Moderate, consistent field heights inside the reminder popup. */
        #reminderModal .form-select,
        #reminderModal .form-control {
            height: 40px !important;
            min-height: 0 !important;
            padding: 0.375rem 0.75rem !important;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        #reminderModal .form-select {
            padding-right: 2.25rem !important;
        }
        #reminderModal .form-label {
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }
    </style>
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

<div id="main-wrapper">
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
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-nav">
                        <span></span><span></span><span></span>
                    </button>
                    <nav class="login-signup navbar navbar-expand">
                        <ul class="navbar-nav"><li><a class="btn btn-sm btn-primary" href="{{ route('account') }}">Dashboard</a></li></ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                @include('account.partials.admin-navigation', ['active' => 'reminders'])
            </aside>
            <section class="col-lg-9">
                <div class="reminders-hero shadow-md rounded p-4 p-md-5 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="reminders-mark"><i class="fas fa-bell" aria-hidden="true"></i></span>
                            <div>
                                <h1 class="h2 mb-1">Bill reminders</h1>
                                <p class="text-muted mb-0">Stay on top of upcoming airtime, data, and electricity needs.</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#reminderModal">
                            <i class="fas fa-plus me-1" aria-hidden="true"></i>New reminder
                        </button>
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any() && old('_form') !== 'create')
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="reminders-panel bg-white shadow-md rounded p-3 p-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Your reminders</h2>
                            <p class="small text-muted mb-0">Notifications are sent by your selected channel. Optional autopay is available for airtime.</p>
                        </div>
                        <span class="badge bg-light text-dark">{{ number_format($reminders->total()) }} total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle reminders-table mb-0">
                            <thead>
                                <tr>
                                    <th>Reminder</th>
                                    <th>Recipient</th>
                                    <th>Next reminder</th>
                                    <th>Schedule</th>
                                    <th>Status</th>
                                    <th><span class="visually-hidden">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reminders as $reminder)
                                    @php
                                        $isMeter     = $reminder->service === 'electricity';
                                        $pattern     = $isMeter ? '[0-9]{10,13}' : '0[0-9]{10}';
                                        $maxLen      = $isMeter ? 13 : 11;
                                        $patternHint = $isMeter ? 'Enter a 10 to 13 digit meter number' : 'Enter an 11-digit phone number starting with 0';
                                        $freq        = $reminder->frequency ?? 'once';
                                        $channel     = $reminder->delivery_channel ?? 'email';
                                        // A one-time reminder that has already been sent cannot be resumed.
                                        $finishedOnce = $freq === 'once' && $reminder->sent_at && !$reminder->active;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="reminder-service-icon" aria-hidden="true">
                                                    <i class="fas {{ $reminder->service === 'electricity' ? 'fa-bolt' : ($reminder->service === 'data' ? 'fa-wifi' : 'fa-mobile-screen-button') }}"></i>
                                                </span>
                                                <div>
                                                    <div class="fw-semibold">{{ $reminder->label }}</div>
                                                    <small class="text-muted">{{ ucfirst($reminder->service) }}{{ $reminder->provider ? ' · '.$reminder->provider : '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap">{{ $reminder->recipient }}</td>
                                        <td class="reminder-date">
                                            <div>{{ $reminder->remind_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $reminder->remind_at->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            <div>{{ ucfirst($freq) }}</div>
                                            <small class="text-muted">{{ ucfirst($channel) }}{{ $reminder->autopay_enabled ? ' · Autopay' : '' }}</small>
                                        </td>
                                        <td>
                                            @if ($reminder->active)
                                                <span class="badge bg-primary">Scheduled</span>
                                            @elseif ($reminder->sent_at)
                                                <span class="badge bg-success">Sent</span>
                                            @else
                                                <span class="badge bg-secondary">Paused</span>
                                            @endif
                                        </td>
                                        <td class="reminder-actions">
                                            <div class="d-flex flex-wrap gap-1">
                                                <form method="POST" action="{{ route('account.reminders.purchase', $reminder->id) }}">
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary" type="submit"><i class="fas fa-cart-shopping me-1" aria-hidden="true"></i>Buy now</button>
                                                </form>
                                            {{-- Pause / Resume --}}
                                            @unless ($finishedOnce)
                                                <form method="POST" action="{{ route('account.reminders.toggle', $reminder->id) }}">
                                                    @csrf
                                                    <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $reminder->active ? 'Pause' : 'Resume' }}</button>
                                                </form>
                                            @endunless
                                            <details class="w-100 mt-1">
                                                <summary class="reminder-summary small mb-2">Edit reminder</summary>
                                                <form method="POST" action="{{ route('account.reminders.update', $reminder->id) }}" class="reminder-edit-form border rounded p-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <input class="form-control form-control-sm mb-1" name="label"
                                                           value="{{ $reminder->label }}" maxlength="80" required aria-label="Reminder name">
                                                    <input class="form-control form-control-sm mb-1" name="recipient"
                                                           value="{{ $reminder->recipient }}" inputmode="numeric" autocomplete="off"
                                                           maxlength="{{ $maxLen }}" pattern="{{ $pattern }}" title="{{ $patternHint }}"
                                                           required aria-label="{{ $isMeter ? 'Meter number' : 'Phone number' }}">
                                                    <input class="form-control form-control-sm mb-1" name="provider"
                                                           value="{{ $reminder->provider }}" maxlength="80" placeholder="Provider" aria-label="Network or provider">
                                                    <select class="form-select form-select-sm mb-1" name="frequency" required aria-label="Repeat">
                                                        <option value="once" @selected($freq === 'once')>Once</option>
                                                        <option value="weekly" @selected($freq === 'weekly')>Weekly</option>
                                                        <option value="monthly" @selected($freq === 'monthly')>Monthly</option>
                                                    </select>
                                                    <select class="form-select form-select-sm mb-1" name="delivery_channel" required aria-label="Delivery">
                                                        <option value="email" @selected($channel === 'email')>Email</option>
                                                        <option value="whatsapp" @selected($channel === 'whatsapp')>WhatsApp</option>
                                                        <option value="both" @selected($channel === 'both')>Email + WhatsApp</option>
                                                    </select>
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input" type="checkbox" name="autopay_enabled" value="1" id="autopay-{{ $reminder->id }}" @checked($reminder->autopay_enabled)>
                                                        <label class="form-check-label small" for="autopay-{{ $reminder->id }}">Autopay (airtime only)</label>
                                                    </div>
                                                    <input class="form-control form-control-sm mb-2" type="number" name="autopay_amount" min="50" step="1" value="{{ $reminder->autopay_amount }}" placeholder="Autopay amount">
                                                    <input class="form-control form-control-sm mb-2" type="datetime-local" name="remind_at"
                                                           value="{{ $reminder->remind_at->format('Y-m-d\TH:i') }}"
                                                           max="{{ now()->addYear()->format('Y-m-d\TH:i') }}"
                                                           required aria-label="Remind me at">
                                                    <button class="btn btn-sm btn-primary" type="submit">Save changes</button>
                                                </form>
                                            </details>

                                            {{-- Delete --}}
                                            <form class="mt-1" method="POST" action="{{ route('account.reminders.destroy', $reminder->id) }}"
                                                  onsubmit="return confirm('Delete this reminder?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fas fa-trash-can me-1" aria-hidden="true"></i>Delete</button>
                                            </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-5">
                                        <i class="fas fa-bell-slash fa-2x d-block mb-3" aria-hidden="true"></i>
                                        <span class="fw-semibold d-block text-dark">No reminders yet</span>
                                        Create a reminder to get notified before your next bill or top-up.
                                    </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($reminders->hasPages())
                        <div class="border-top mt-3 pt-3">{{ $reminders->links() }}</div>
                    @endif
                </div>
            </section>
        </div>
    </main>

    @include('account.partials.footer')
</div>
<!-- Document Wrapper end -->

{{-- ============ CREATE REMINDER MODAL ============ --}}
<div class="modal fade" id="reminderModal" tabindex="-1" aria-labelledby="reminderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        {{-- No "novalidate": the browser's required/pattern checks should run (the server validates too). --}}
        <form method="POST" action="{{ route('account.reminders.store') }}" class="modal-content" id="reminder-form">
            @csrf
            <input type="hidden" name="_form" value="create">
            <div class="modal-header">
                <h5 class="modal-title" id="reminderModalLabel">New bill reminder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if ($errors->any() && old('_form') === 'create')
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="service">Service</label>
                        <select class="form-select @error('service') is-invalid @enderror" id="service" name="service" required>
                            <option value="airtime" @selected(old('service', 'airtime') === 'airtime')>Airtime</option>
                            <option value="data" @selected(old('service') === 'data')>Data</option>
                            <option value="electricity" @selected(old('service') === 'electricity')>Electricity</option>
                        </select>
                        @error('service')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="label">Reminder name</label>
                        <input class="form-control @error('label') is-invalid @enderror" id="label" name="label"
                               value="{{ old('label') }}" maxlength="80" required placeholder="Home electricity token">
                        @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="recipient" id="recipient-label">Phone number</label>
                        <input class="form-control @error('recipient') is-invalid @enderror" id="recipient" name="recipient"
                               value="{{ old('recipient') }}" inputmode="numeric" autocomplete="off"
                               maxlength="11" pattern="0[0-9]{10}" title="Enter an 11-digit phone number starting with 0"
                               placeholder="08012345678" required>
                        @error('recipient')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="provider">Network / provider (optional)</label>
                        <input class="form-control @error('provider') is-invalid @enderror" id="provider" name="provider"
                               value="{{ old('provider') }}" maxlength="80" placeholder="MTN or Ikeja Electric">
                        @error('provider')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="frequency">Repeat</label>
                        <select class="form-select @error('frequency') is-invalid @enderror" id="frequency" name="frequency" required>
                            <option value="once" @selected(old('frequency', 'once') === 'once')>Once</option>
                            <option value="weekly" @selected(old('frequency') === 'weekly')>Every week</option>
                            <option value="monthly" @selected(old('frequency') === 'monthly')>Every month</option>
                        </select>
                        @error('frequency')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="delivery_channel">Delivery</label>
                        <select class="form-select @error('delivery_channel') is-invalid @enderror" id="delivery_channel" name="delivery_channel" required>
                            <option value="email" @selected(old('delivery_channel', 'email') === 'email')>Email</option>
                            <option value="whatsapp" @selected(old('delivery_channel') === 'whatsapp')>WhatsApp</option>
                            <option value="both" @selected(old('delivery_channel') === 'both')>Email and WhatsApp</option>
                        </select>
                        @error('delivery_channel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" id="autopay_enabled" name="autopay_enabled" value="1" @checked(old('autopay_enabled'))>
                            <label class="form-check-label" for="autopay_enabled">Pay automatically from wallet (airtime only)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="autopay_amount">Autopay amount (NGN)</label>
                        <input class="form-control @error('autopay_amount') is-invalid @enderror" id="autopay_amount" type="number" name="autopay_amount" min="50" step="1" value="{{ old('autopay_amount') }}" placeholder="500">
                        @error('autopay_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="remind_at">Remind me at</label>
                        <input class="form-control @error('remind_at') is-invalid @enderror" id="remind_at" type="datetime-local" name="remind_at"
                               value="{{ old('remind_at') }}"
                               min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}"
                               max="{{ now()->addYear()->format('Y-m-d\TH:i') }}" required>
                        @error('remind_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="form-text text-muted">Reminders send a notice through your selected channel. Airtime autopay only runs when enabled and may charge your wallet at the scheduled time.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="reminder-submit">Save reminder</button>
            </div>
        </form>
    </div>
</div>

<!-- Back to Top
============================================= -->
<a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
        class="fa fa-chevron-up"></i></a>

<!-- Script -->
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
<script>
    (function () {
        var modalEl = document.getElementById('reminderModal');
        var form = document.getElementById('reminder-form');
        var submitBtn = document.getElementById('reminder-submit');
        var service = document.getElementById('service');
        var recipient = document.getElementById('recipient');
        var label = document.getElementById('recipient-label');

        // Switch label, placeholder, length and validation pattern depending on the selected service.
        function sync() {
            if (service.value === 'electricity') {
                label.textContent = 'Meter number';
                recipient.placeholder = '12345678901';
                recipient.pattern = '[0-9]{10,13}';
                recipient.maxLength = 13;
                recipient.title = 'Enter a 10 to 13 digit meter number';
            } else {
                label.textContent = 'Phone number';
                recipient.placeholder = '08012345678';
                recipient.pattern = '0[0-9]{10}';
                recipient.maxLength = 11;
                recipient.title = 'Enter an 11-digit phone number starting with 0';
            }
            recipient.value = recipient.value.slice(0, recipient.maxLength);
        }

        // Keep digits only as the user types.
        recipient.addEventListener('input', function () {
            recipient.value = recipient.value.replace(/\D+/g, '').slice(0, recipient.maxLength);
        });
        service.addEventListener('change', sync);
        sync();

        // Focus the first field whenever the popup opens.
        modalEl.addEventListener('shown.bs.modal', function () {
            document.getElementById('label').focus();
        });

        // Stop double submits once the form passes the browser's checks.
        form.addEventListener('submit', function (e) {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';
        });

        // The Back button can restore the page with the button still disabled.
        window.addEventListener('pageshow', function (e) {
            if (!e.persisted) return;
            form.dataset.submitting = '0';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Save reminder';
        });

        @if ($errors->any() && old('_form') === 'create')
            // Re-open the popup so the user can see and fix validation errors.
            new bootstrap.Modal(modalEl).show();
        @endif
    })();
</script>
</body>
</html>
