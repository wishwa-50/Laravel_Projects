@extends('layout.admin')

@section('head')
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<!-- Reuse Customer CSS for consistent styling -->
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />

<style>
    /* Specific overrides for this page if needed, otherwise rely on external CSS */
    .table-modern thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e9ecef;
    }

    .btn-primary-soft {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border: none;
        transition: all 0.2s;
    }

    .btn-primary-soft:hover {
        background-color: rgba(13, 110, 253, 0.2);
        color: #0b5ed7;
        transform: translateY(-1px);
    }

    /* Modal Styling Overrides */
    .modal-backdrop {
        background-color: transparent !important;
        opacity: 0 !important;
    }

    .modal-content {
        background-color: #ffffff !important;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-1 mt-1">
    <div class="row g-4">
        <div class="col-12">
            <!-- Sticky Action Bar / Header -->
            <div id="sticky-action" class="sticky-action mb-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <h4 class="mb-0 fw-bold">Field Structure History</h4>
                                <small class="text-muted">View logs of field structure changes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <!-- Filters -->
                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-md-3">
                            <label class="form-label small text-muted fw-bold text-uppercase">Structure Level</label>
                            <select class="form-select select2" id="filter-entity-type">
                                <option value="">All Levels</option>
                                <option value="route">Route</option>
                                <option value="center">Center</option>
                                <option value="group">Group</option>
                                <option value="member">Member</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted fw-bold text-uppercase" id="lbl-entity-id">Entity Name</label>
                            <select class="form-select select2" id="filter-entity-id">
                                <option value="">Select Level First</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted fw-bold text-uppercase">Date Range</label>
                            <input type="text" class="form-control flatpickr-range bg-light border-0" id="filter-date-range" placeholder="Select Date Range">
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary w-100 fw-bold rounded-pill" id="btn-filter">
                                    <i class="bi bi-funnel me-1"></i> Filter
                                </button>
                                <button class="btn btn-light w-100 fw-bold rounded-pill border" id="btn-reset">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table id="history-table" class="table table-hover table-modern-premium align-middle w-100">
                            <thead class="bg-light text-secondary">
                                <tr class="text-uppercase small fw-bold">
                                    <!-- <th>#</th> -->
                                    <th>Date Time</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>User</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg bg-white">
            <div class="modal-header border-bottom-0 p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-activity fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Activity Details</h5>
                        <small class="text-muted">Full record of changes</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 my-3">
                <table class="table table-bordered mb-0">
                    <tbody id="modal-details-body">
                        <!-- JS will populate -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Init Select2
        $('.select2').select2({
            width: '100%',
            theme: 'bootstrap-5'
        });

        // Init Flatpickr
        $(".flatpickr-range").flatpickr({
            mode: "range",
            dateFormat: "Y-m-d",
            defaultDate: [new Date().fp_incr(-30), new Date()] // Last 30 days default
        });

        // Dynamic Dropdown Logic
        $('#filter-entity-type').on('change', function() {
            let type = $(this).val();
            let $entityDropdown = $('#filter-entity-id');
            let $label = $('#lbl-entity-id');

            // Clear current options
            $entityDropdown.empty().append('<option value="">Loading...</option>');

            if (!type) {
                $label.text('Entity Name');
                $entityDropdown.empty().append('<option value="">Select Level First</option>');
                return;
            }

            // Update Label
            $label.text(type.charAt(0).toUpperCase() + type.slice(1) + ' Name');

            // Fetch Data
            $.ajax({
                url: "{{ route('field-structure.history') }}",
                data: {
                    action: 'get_entities',
                    entity_type: type
                }, // Using same route with action param
                success: function(data) {
                    $entityDropdown.empty().append('<option value="">All ' + $label.text() + 's</option>');
                    if (data && data.length > 0) {
                        $.each(data, function(key, val) {
                            $entityDropdown.append('<option value="' + val.id + '">' + val.name + '</option>');
                        });
                    }
                },
                error: function() {
                    $entityDropdown.empty().append('<option value="">Error Loading</option>');
                }
            });
        });

        // Init DataTable
        var table = $('#history-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('field-structure.history') }}",
                data: function(d) {
                    d.entity_type = $('#filter-entity-type').val();
                    d.entity_id = $('#filter-entity-id').val();
                    d.date_range = $('#filter-date-range').val();
                }
            },
            columns: [{
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'entity_type',
                    name: 'entity_type'
                },
                {
                    data: 'description',
                    name: 'description'
                },
                {
                    data: 'user_name',
                    name: 'user_name'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                }
            ],
            order: [
                [1, 'desc']
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records..."
            },
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf><"table-responsive"t><"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: []
        });

        // Filter Button
        $('#btn-filter').on('click', function() {
            table.draw();
        });

        // Reset Button
        $('#btn-reset').on('click', function() {
            $('#filter-entity-type').val('').trigger('change');
            $('#filter-date-range').val(''); // Clear date
            // Reset Date Picker visual
            if (document.querySelector("#filter-date-range")._flatpickr)
                document.querySelector("#filter-date-range")._flatpickr.clear();

            table.draw();
        });

        // View Details
        $(document).on('click', '.js-view-details', function() {
            let id = $(this).data('id');
            // Ajax to get data
            $.ajax({
                url: "/field-structure/history/" + id,
                type: 'GET',
                success: function(res) {
                    if (res.success) {
                        let d = res.data;
                        let html = '';

                        // Basic Info
                        let date = new Date(d.created_at);
                        let formattedDate = date.toLocaleString('en-US', {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });

                        html += `<tr><th width="30%" class="bg-white text-secondary small text-uppercase py-3">Date</th><td class="fw-bold py-3">${formattedDate}</td></tr>`;
                        html += `<tr><th class="bg-white text-secondary small text-uppercase py-3">Action</th><td class="py-3"><span class="badge bg-primary text-white">${d.action.toUpperCase()}</span></td></tr>`;
                        html += `<tr><th class="bg-white text-secondary small text-uppercase py-3">Entity</th><td class="py-3"><span class="fw-bold text-dark">${d.entity_type.toUpperCase()}</span> <span class="text-muted mx-1">-</span> ${d.entity_name || 'N/A'}</td></tr>`;
                        html += `<tr><th class="bg-white text-secondary small text-uppercase py-3">User</th><td class="py-3">${d.user_name || 'System'} <span class="text-muted small">(${d.user_id})</span></td></tr>`;

                        // Parse Details
                        let detailsObj = d.details;
                        // Controller now handles JSON decoding and officer name resolution

                        let detailsHtml = '<div class="table-responsive mt-2"><table class="table table-sm table-borderless mb-0">';

                        let hasDetails = false;
                        if (detailsObj && typeof detailsObj === 'object' && !Array.isArray(detailsObj)) {
                            $.each(detailsObj, function(key, val) {
                                hasDetails = true;
                                let keyName = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                                let valDisplay = val;

                                if (val === null) valDisplay = '<span class="text-muted fst-italic">Empty</span>';
                                else if (val === true) valDisplay = '<span class="badge bg-success">Yes</span>';
                                else if (val === false) valDisplay = '<span class="badge bg-danger">No</span>';
                                else if (Array.isArray(val)) valDisplay = '<span class="font-monospace">' + val.join(', ') + '</span>';
                                else if (typeof val === 'object') valDisplay = '<pre class="m-0 small bg-light p-2 rounded">' + JSON.stringify(val, null, 2) + '</pre>';

                                detailsHtml += `<tr><td class="fw-bold text-secondary w-50">${keyName}</td><td>${valDisplay}</td></tr>`;
                            });
                        } else {
                            let content = (detailsObj && typeof detailsObj === 'object') ? JSON.stringify(detailsObj) : (detailsObj || 'No changes recorded');
                            detailsHtml += `<tr><td colspan="2">${content}</td></tr>`;
                            if (detailsObj) hasDetails = true;
                        }
                        detailsHtml += '</table></div>';

                        if (hasDetails) {
                            html += `<tr><th class="bg-white text-secondary small text-uppercase py-3" style="vertical-align: top;">Changed Data</th><td class="py-3">${detailsHtml}</td></tr>`;
                        }

                        html += `<tr><th class="bg-white text-secondary small text-uppercase py-3">IP Address</th><td class="py-3">${d.ip_address}</td></tr>`;

                        $('#modal-details-body').html(html);

                        var myModal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
                        myModal.show();
                    }
                }
            });
        });
    });
</script>
@endsection