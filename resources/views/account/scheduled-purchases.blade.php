<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Scheduled Purchases - Tellar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ URL('css/stylesheet.css') }}">
</head>
<body>
@include('account.partials.preloader')
<div id="main-wrapper">
    @include('account.partials.header')
    <main class="container mt-4 mb-5">
        <div class="row g-4">
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'scheduled-purchases'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h1 class="h3 mb-0">Scheduled purchases</h1>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#schedulePurchaseModal">
                            <i class="fas fa-calendar-plus me-1" aria-hidden="true"></i>Schedule purchase
                        </button>
                    </div>

                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Type</th><th>Frequency</th><th>Next run</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($schedules as $schedule)
                                <tr>
                                    <td>{{ ucfirst($schedule->type) }}</td>
                                    <td>{{ ucfirst($schedule->frequency) }}</td>
                                    <td>{{ $schedule->next_run_at?->format('M d, Y H:i') }}</td>
                                    <td>{{ ucfirst($schedule->status) }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('account.scheduled-purchases.destroy', $schedule->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <p class="mb-3">No scheduled purchases.</p>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#schedulePurchaseModal">
                                            <i class="fas fa-calendar-plus me-1" aria-hidden="true"></i>Schedule purchase
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Schedule Purchase Modal -->
    <div class="modal fade" id="schedulePurchaseModal" tabindex="-1" aria-labelledby="schedulePurchaseLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('account.scheduled-purchases.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title h5 mb-0" id="schedulePurchaseLabel">Schedule purchase</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="schedule-type">Type</label>
                                <select id="schedule-type" class="form-select" name="type" required>
                                    <option value="airtime" @selected(old('type') === 'airtime')>Airtime</option>
                                    <option value="data" @selected(old('type') === 'data')>Data</option>
                                    <option value="electricity" @selected(old('type') === 'electricity')>Electricity</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="schedule-frequency">Frequency</label>
                                <select id="schedule-frequency" class="form-select" name="frequency" required>
                                    <option value="once" @selected(old('frequency') === 'once')>Once</option>
                                    <option value="weekly" @selected(old('frequency') === 'weekly')>Weekly</option>
                                    <option value="monthly" @selected(old('frequency') === 'monthly')>Monthly</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="schedule-next-run">Next run</label>
                                <input id="schedule-next-run" class="form-control" type="datetime-local" name="next_run_at" value="{{ old('next_run_at') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="schedule-payload">Details</label>
                                <textarea id="schedule-payload" class="form-control" name="payload" rows="3" placeholder='{"amount":500,"number":"080...","service_id":"..."}' required>{{ old('payload') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Schedule Purchase Modal end -->

    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('schedulePurchaseModal');

        // Reopen the modal if the server returned validation errors
        @if ($errors->any())
            new bootstrap.Modal(modalEl).show();
        @endif

        // Clear the form and any stale error box when the modal closes
        modalEl.addEventListener('hidden.bs.modal', function () {
            var form = modalEl.querySelector('form');
            form.querySelector('[name="type"]').selectedIndex = 0;
            form.querySelector('[name="frequency"]').selectedIndex = 0;
            form.querySelector('[name="next_run_at"]').value = '';
            form.querySelector('[name="payload"]').value = '';
            var alertBox = modalEl.querySelector('.alert-danger');
            if (alertBox) { alertBox.remove(); }
        });
    });
</script>
</body>
</html>