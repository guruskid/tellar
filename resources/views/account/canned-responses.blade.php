<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <title>Canned Responses - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'canned-responses'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h1 class="h3 mb-0">Canned responses</h1>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addResponseModal">
                            <i class="fas fa-plus me-1" aria-hidden="true"></i>Add response
                        </button>
                    </div>

                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>Shortcut</th><th>Body</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($responses as $response)
                                <tr>
                                    <td><code>{{ $response->shortcut }}</code></td>
                                    <td>{{ $response->body }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('account.canned-responses.destroy', $response->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <p class="mb-3">No canned responses.</p>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addResponseModal">
                                            <i class="fas fa-plus me-1" aria-hidden="true"></i>Add response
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

    <!-- Add Response Modal -->
    <div class="modal fade" id="addResponseModal" tabindex="-1" aria-labelledby="addResponseLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('account.canned-responses.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title h5 mb-0" id="addResponseLabel">Add response</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="response-shortcut">Shortcut</label>
                                <input id="response-shortcut" class="form-control" name="shortcut" value="{{ old('shortcut') }}" placeholder="/greeting" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="response-body">Response text</label>
                                <textarea id="response-body" class="form-control" name="body" rows="4" placeholder="Response text" required>{{ old('body') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Add Response Modal end -->

    @include('account.partials.footer')
</div>
<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('addResponseModal');

        // Reopen the modal if the server returned validation errors
        @if ($errors->any())
            new bootstrap.Modal(modalEl).show();
        @endif

        // Clear the form and any stale error box when the modal closes
        modalEl.addEventListener('hidden.bs.modal', function () {
            var form = modalEl.querySelector('form');
            form.querySelector('[name="shortcut"]').value = '';
            form.querySelector('[name="body"]').value = '';
            var alertBox = modalEl.querySelector('.alert-danger');
            if (alertBox) { alertBox.remove(); }
        });
    });
</script>
</body>
</html>