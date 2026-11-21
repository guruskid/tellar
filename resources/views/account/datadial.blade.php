<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ URL('/images/favicon.png') }}" rel="icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DataDial - Tellar</title>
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
            <aside class="col-lg-3">@include('account.partials.admin-navigation', ['active' => 'datadial'])</aside>
            <section class="col-lg-9">
                <div class="bg-white shadow-md rounded p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h1 class="h3 mb-1">DataDial Top-up</h1>
                            <p class="small text-muted mb-0">Save the numbers you use for DataDial and top them up quickly.</p>
                        </div>
                        <button type="button" id="addEntryButton" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#addDataDialModal">
                            <i class="fas fa-plus-circle me-1" aria-hidden="true"></i>New DataDial Number
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Caller Number</th>
                                    <th>Data Top-Up Number</th>
                                    <th>Network Provider</th>
                                    <th>Data Plan</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($entries as $entry)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $entry->call_number }}</td>
                                        <td>{{ $entry->data_number }}</td>
                                        <td>{{ $entry->network }}</td>
                                        <td>{{ $entry->data_plan }}</td>
                                        <td>{{ \Carbon\Carbon::parse($entry->created_at)->diffForHumans() }}</td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-btn"
                                                data-id="{{ $entry->id }}">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No DataDial numbers saved yet.</td>
                                    </tr>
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

<div id="addDataDialModal" class="modal fade" tabindex="-1" aria-labelledby="addDataDialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDataDialModalLabel">Add New DataDial Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="dataDialError" role="alert"></div>

                <form id="newDataDialForm" onsubmit="return false;">
                    <div class="mb-3">
                        <label for="modalCallNumber" class="form-label">Caller Number</label>
                        <input type="tel" class="form-control" id="modalCallNumber" inputmode="numeric"
                            maxlength="11" pattern="0[0-9]{10}" autocomplete="off"
                            placeholder="Number you will call from, e.g. 08012345678" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalDataTopNumber" class="form-label">Data Top-Up Number</label>
                        <input type="tel" class="form-control" id="modalDataTopNumber" inputmode="numeric"
                            maxlength="11" pattern="0[0-9]{10}" autocomplete="off"
                            placeholder="Number to receive data, e.g. 08012345678" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalNetworkProvider" class="form-label">Network Provider</label>
                        <select id="modalNetworkProvider" class="form-select" required>
                            <option value="">Select your network</option>
                            @foreach ($networks as $network)
                                <option value="{{ str_replace(' ', '', $network) }}">{{ $network }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- One data-plan list per network; only the chosen network's list is shown --}}
                    @foreach ($networks as $network)
                        @php $networkKey = str_replace(' ', '', $network); @endphp
                        <div class="mb-3 data-plan-container" data-network-key="{{ $networkKey }}" style="display: none;">
                            <label for="dataPlan{{ $networkKey }}" class="form-label">{{ $network }} Data Plan</label>
                            <select id="dataPlan{{ $networkKey }}" class="form-select datanetwork-select">
                                <option value="" selected disabled>Select a {{ $network }} Data Plan</option>
                                @foreach ($dataprice as $plan)
                                    @if ($plan->network == $network)
                                        <option value="{{ $plan->datasize }}"
                                            data-service-id="{{ $plan->service_id }}"
                                            data-service-code="{{ $plan->productCode }}">
                                            {{ $plan->datasize }} - {{ $plan->validity }}
                                            (&#8358;{{ number_format((float) ($isAgent ? $plan->agentPrice : $plan->price)) }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveDataDialButton" class="btn btn-primary btn-sm">Save DataDial Entry</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL('vendor/owl.carousel/owl.carousel.min.js') }}"></script>
<script src="{{ URL('js/theme.js') }}"></script>
<script>
    $(function () {
        'use strict';

        var csrf = $('meta[name="csrf-token"]').attr('content');
        var dataDialUrl = @json(url('account/datadial'));
        var phonePattern = /^0\d{10}$/;
        var saveLabel = 'Save DataDial Entry';

        // ---- Show only the chosen network's plan list ----
        $('#modalNetworkProvider').on('change', function () {
            var key = $(this).val();
            $('.data-plan-container').hide().find('select').prop('selectedIndex', 0);
            $('.data-plan-container').filter(function () {
                return $(this).data('network-key') === key;
            }).show();
        });

        // ---- Save a new DataDial entry ----
        function showError(message) {
            $('#dataDialError').text(message).removeClass('d-none');
        }

        $('#saveDataDialButton').on('click', function () {
            var $btn = $(this);
            var callNumber = $.trim($('#modalCallNumber').val());
            var topUpNumber = $.trim($('#modalDataTopNumber').val());
            var network = $('#modalNetworkProvider').val();

            var $option = $('.data-plan-container:visible select option:selected');
            var dataPlan = $option.val() || '';
            var serviceId = $option.data('service-id') || '';
            var serviceCode = $option.data('service-code') || '';

            $('#dataDialError').addClass('d-none');

            if (!callNumber || !topUpNumber || !network || !dataPlan) {
                showError('Please fill all required fields.');
                return;
            }
            if (!phonePattern.test(callNumber) || !phonePattern.test(topUpNumber)) {
                showError('Enter valid 11-digit phone numbers, for example 08012345678.');
                return;
            }

            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: dataDialUrl,
                type: 'POST',
                contentType: 'application/json',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': csrf },
                data: JSON.stringify({
                    call_number: callNumber,
                    top_up_number: topUpNumber,
                    network: network,
                    data_plan: dataPlan,
                    dataservice: serviceId,
                    dataproductcode: serviceCode
                })
            }).done(function () {
                window.location.reload();
            }).fail(function (xhr) {
                var res = xhr.responseJSON || {};
                var message = res.error || res.message || 'Could not save this entry. Please try again.';
                if (res.errors) {
                    var first = Object.values(res.errors)[0];
                    if (first && first[0]) message = first[0];
                }
                showError(message);
                $btn.prop('disabled', false).text(saveLabel);
            });
        });

        // Clear the popup whenever it closes.
        $('#addDataDialModal').on('hidden.bs.modal', function () {
            $('#newDataDialForm')[0].reset();
            $('.data-plan-container').hide();
            $('#dataDialError').addClass('d-none');
            $('#saveDataDialButton').prop('disabled', false).text(saveLabel);
        });

        // ---- Delete an entry ----
        $(document).on('click', '.delete-btn', function () {
            var $btn = $(this);
            var id = $btn.data('id');
            if (!confirm('Are you sure you want to delete this entry?')) return;

            $btn.prop('disabled', true);

            $.ajax({
                url: dataDialUrl + '/' + encodeURIComponent(id),
                type: 'DELETE',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': csrf }
            }).done(function () {
                window.location.reload();
            }).fail(function (xhr) {
                var res = xhr.responseJSON || {};
                alert(res.error || res.message || 'Could not delete this entry. Please try again.');
                $btn.prop('disabled', false);
            });
        });
    });
</script>
</body>
</html>
