@extends('layout.admin')

@section('head')
<!-- Select2 CSS for styling match -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

<style>
    /* Styling based on ActiveLoan.blade.php */
    :root {
        --asipiya-primary: #4f46e5;
        --asipiya-primary-soft: rgba(79, 70, 229, 0.08);
        --asipiya-slate-50: #f8fafc;
        --asipiya-slate-100: #f1f5f9;
        --asipiya-slate-200: #e2e8f0;
        --asipiya-slate-400: #94a3b8;
        --asipiya-slate-600: #475569;
        --asipiya-slate-800: #1e293b;
    }

    .premium-container {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--asipiya-slate-800);
    }

    .premium-card {
        background: #fff;
        border: 1px solid var(--asipiya-slate-200);
        border-radius: 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    /* Filters Section */
    .filter-section {
        background: var(--asipiya-slate-50);
        border-radius: 1.25rem;
        padding: 1.5rem;
        border: 1px solid var(--asipiya-slate-100);
    }

    .form-label-caps {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.075em;
        color: var(--asipiya-slate-600);
        margin-bottom: 0.5rem;
        display: block;
    }

    .select2-container--default .select2-selection--single {
        border-radius: 8px !important;
        border: 1px solid var(--asipiya-slate-200) !important;
        height: 38px !important;
        background: #fff !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 15px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    /* Table Styling */
    .modern-table thead th {
        background-color: var(--asipiya-slate-50);
        padding: 1rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--asipiya-slate-200);
        color: var(--asipiya-slate-600);
        white-space: nowrap;
    }

    .modern-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--asipiya-slate-100);
        vertical-align: middle;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .btn-action-pill {
        border-radius: 50px !important;
        font-weight: 600;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }

    .badge-modern {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 100px;
    }

    .sticky-header {
        position: sticky;
        top: 70px;
        z-index: 100;
        margin-top: -1.5rem;
        padding: 0.75rem 0;
    }

    .pagination .page-item.active .page-link {
        background-color: var(--asipiya-primary);
        border-color: var(--asipiya-primary);
    }

    .pagination .page-link {
        border-radius: 8px !important;
        margin: 0 3px;
    }

    .dataTables_filter input {
        border-radius: 50px !important;
        padding: 0.5rem 1.25rem !important;
        border: 1px solid var(--asipiya-slate-200) !important;
        background: var(--asipiya-slate-50) !important;
        width: 250px !important;
    }

    .dataTables_length select {
        border-radius: 50px !important;
        padding: 0.25rem 1rem !important;
        border: 1px solid var(--asipiya-slate-200) !important;
    }

    .dataTables_wrapper {
        font-family: Inter, sans-serif;
        padding: 1.5rem;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 0 0 !important;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 premium-container pb-1">
    <!-- Header Section -->
    <div class="sticky-header mb-1 mt-1">
        <div class="premium-card p-3">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: var(--asipiya-primary-soft); color: var(--asipiya-primary) !important;">
                            <i class="ri-history-line fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold">User Activity Logs</h4>
                            <small class="text-muted fw-medium text-uppercase ls-wider" style="font-size: 0.65rem;">Track and monitor user actions</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm fw-medium">
                        <i class="ri-refresh-line me-1"></i> Reset View
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="premium-card p-4 mb-4 filter-section bg-white">
        <form id="filter-form" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label-caps">User Name</label>
                <input type="text" id="filter-user-name" name="user_name" class="form-control" style="border-radius: 8px; height: 38px; border-color: var(--asipiya-slate-200);" placeholder="Search by name...">
            </div>
            <div class="col-md-3">
                <label class="form-label-caps">Event</label>
                <select id="filter-event" name="event" class="form-select select2">
                    <option value="">All Events</option>
                    <option value="created">Created</option>
                    <option value="updated">Updated</option>
                    <option value="deleted">Deleted</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-caps">Date</label>
                <input type="date" id="filter-date" name="date" class="form-control" style="border-radius: 8px; height: 38px; border-color: var(--asipiya-slate-200);">
            </div>
            <div class="col-md-2">
                <button type="button" id="btn-apply-filters" class="btn btn-primary w-100" style="border-radius: 8px; height: 38px; font-weight: 600; background-color: var(--asipiya-primary); border: none;">Apply Filters</button>
            </div>
        </form>
    </div>

    <!-- Data Table Section -->
    <div class="premium-card overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="section-title mb-0 capitalize" style="font-size: 0.85rem; font-weight: 800; color: var(--asipiya-slate-600);">
                <i class="ri-list-check-2 me-2 text-primary"></i>Recent Activities
            </h6>
        </div>
        <div class="card-body p-0 ">
            <div class="table-responsive">
                <table id="activity-table" class="table modern-table table-hover align-middle w-100 table-responsive mb-0">
                    <thead>
                        <tr>
                            <th>No/ID</th>
                            <th>User (Causer)</th>
                            <th>Event Type</th>
                            <th>Changed Data</th>
                            <th>Description</th>
                            <th>Date & Time</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Activity Details Modal -->
<div class="modal fade" id="activityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable overflow-hidden">
        <div class="modal-content premium-card border-0">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="ri-information-line me-2 text-primary"></i>Activity Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-white p-4">
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label-caps text-muted">Causer</label>
                        <div id="modal-causer" class="fw-bold text-dark fs-5"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-caps text-muted">Event Date & Time</label>
                        <div id="modal-datetime" class="fw-medium text-dark"></div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label-caps text-muted">Action context</label>
                        <div class="d-flex align-items-center gap-2">
                            <span id="modal-event-badge" class="badge"></span>
                            <span id="modal-subject-type" class="text-dark fw-bold"></span>
                            <span class="text-muted ms-1" id="modal-subject-id-container">#<span id="modal-subject-id"></span></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-caps text-muted">Short Description</label>
                        <div id="modal-description" class="text-dark fw-medium"></div>
                    </div>
                </div>

                <label class="form-label-caps text-muted mb-2">Detailed Properties / Data</label>
                <div class="p-0 rounded-3 overflow-hidden" style="border: 1px solid var(--asipiya-slate-200); max-height: 400px; overflow-y: auto;">
                    <div id="modal-properties" class="mb-0 bg-white"></div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-white">
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-medium border bg-white text-dark shadow-sm" data-bs-dismiss="modal">Close Window</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Init Select2
        $('.select2').select2({
            width: '100%',
        });

        // Init DataTable
        var table = $('#activity-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('activity-logs.index') }}",
                data: function(d) {
                    d.user_name = $('#filter-user-name').val();
                    d.event = $('#filter-event').val();
                    d.date = $('#filter-date').val();
                }
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                    render: function(data) {
                        return '<span class="fw-bold text-dark">#' + data + '</span>';
                    }
                },
                {
                    data: 'causer_name',
                    name: 'causer_name',
                    render: function(data) {
                        return '<div class="text-dark">' + (data || 'System') + '</div>';
                    }
                },
                {
                    data: 'event',
                    name: 'event',
                    render: function(data) {
                        let badgeClass = 'bg-secondary';
                        let eventStr = (data || '').toLowerCase();
                        if (eventStr === 'null' || !eventStr) return '<span class="text-muted"><i class="ri-subtract-line"></i></span>';
                        if (eventStr === 'created') badgeClass = 'bg-success';
                        else if (eventStr === 'updated') badgeClass = 'bg-primary';
                        else if (eventStr === 'deleted') badgeClass = 'bg-danger';
                        else if (eventStr === 'login') badgeClass = 'bg-info';

                        return '<span class="badge ' + badgeClass + ' badge-modern text-uppercase">' + data + '</span>';
                    }
                },
                {
                    data: 'subject_type_name',
                    name: 'subject_type_name',
                    render: function(data, type, row) {
                        if (!data || data === 'null') return '<span class="text-muted"><i class="ri-subtract-line"></i></span>';
                        let html = '<div class="fw-medium text-dark">' + data + '</div>';
                        
                        if (row.subject_name) {
                            html += '<small class="text-muted">' + row.subject_name + '</small>';
                        } else if (row.subject_id) {
                            html += '<small class="text-muted">ID: ' + row.subject_id + '</small>';
                        }
                        
                        return html;
                    }
                },
                {
                    data: 'description',
                    name: 'description',
                    render: function(data) {
                        return '<span class="text-muted text-truncate d-inline-block" style="max-width: 250px;" title="' + data + '">' + data + '</span>';
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data, type, row) {
                        return '<div class="text-dark fw-medium" style="font-size: 0.85rem;">' + row.formatted_date + ' <span class="text-muted ms-2">' + row.formatted_time + '</span></div>';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            order: [
                [0, 'desc']
            ],
            language: {
                search: "",
                searchPlaceholder: "Universal search...",
                lengthMenu: "_MENU_ entries",
                paginate: {
                    previous: '<i class="ri-arrow-left-s-line"></i>',
                    next: '<i class="ri-arrow-right-s-line"></i>'
                }
            }
        });

        // Filter Handlers
        $('#btn-apply-filters').on('click', function() {
            table.draw();
        });

        // View Activity Details Modal
        $('body').on('click', '.view-activity-btn', function() {
            let id = $(this).data('id');
            let btn = $(this);
            let originalContent = btn.html();

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

            $.ajax({
                url: '/report/activity-logs/' + id,
                type: 'GET',
                success: function(response) {
                    $('#modal-causer').text(response.causer);
                    $('#modal-datetime').text(response.created_at);
                    $('#modal-description').text(response.description);
                    $('#modal-subject-type').text(response.subject_type || '-');

                    if (response.subject_name) {
                        $('#modal-subject-id').text(response.subject_name + (response.subject_id ? ' (ID: ' + response.subject_id + ')' : ''));
                        $('#modal-subject-id-container').show();
                    } else if (response.subject_id) {
                        $('#modal-subject-id').text('ID: ' + response.subject_id);
                        $('#modal-subject-id-container').show();
                    } else {
                        $('#modal-subject-id-container').hide();
                    }

                    // Set badge style
                    let badgeClass = 'bg-secondary';
                    let eventName = (response.event || '').toLowerCase();
                    if (eventName === 'created') badgeClass = 'bg-success';
                    else if (eventName === 'updated') badgeClass = 'bg-primary';
                    else if (eventName === 'deleted') badgeClass = 'bg-danger';
                    else if (eventName === 'login') badgeClass = 'bg-info';

                    $('#modal-event-badge').removeClass().addClass('badge ' + badgeClass + ' text-uppercase badge-modern').text(response.event);

                    let props = response.properties || {};
                    let propsHtml = '';

                    // Remove causer_name if it exists since it's displayed elsewhere
                    let propsToDisplay = Object.assign({}, props);
                    delete propsToDisplay.causer_name;

                    if (Object.keys(propsToDisplay).length === 0) {
                        propsHtml = '<div class="p-4 text-muted text-center bg-white"><i class="ri-information-line fs-3 d-block mb-2 text-primary"></i>No additional details recorded for this event.</div>';
                    } else if (propsToDisplay.old || propsToDisplay.attributes) {
                        // Spatie Activitylog format (model events)
                        propsHtml += '<div class="table-responsive m-0"><table class="table table-hover mb-0" style="font-size: 0.85rem;">';
                        propsHtml += '<thead class="bg-white border-bottom"><tr><th class="py-2 px-3 text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Field</th>';

                        let hasOld = !!propsToDisplay.old;
                        let hasNew = !!propsToDisplay.attributes;

                        if (hasOld) propsHtml += '<th class="py-2 px-3 text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Old Value</th>';
                        if (hasNew) propsHtml += '<th class="py-2 px-3 text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">New Value</th>';
                        propsHtml += '</tr></thead><tbody>';

                        let allKeys = new Set();
                        if (hasOld) Object.keys(propsToDisplay.old).forEach(k => allKeys.add(k));
                        if (hasNew) Object.keys(propsToDisplay.attributes).forEach(k => allKeys.add(k));

                        function formatVal(v) {
                            if (v === undefined) return '-';
                            if (v === null) return '<em class="text-muted">null</em>';

                            // Check if it's already an object
                            if (typeof v === 'object') {
                                let nestedHtml = '<div class="bg-light p-3 rounded-3 border border-light-subtle w-100">';
                                for (let nKey in v) {
                                    let nDisplayKey = nKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                                    let nVal = v[nKey];
                                    if (nVal === null) nVal = '<em class="text-muted">null</em>';
                                    nestedHtml += '<div class="d-flex mb-2 pb-2 border-bottom border-light-subtle last-0"><span class="fw-bold text-muted me-3" style="min-width: 140px;">' + nDisplayKey + ':</span><span class="text-dark fw-medium text-break">' + nVal + '</span></div>';
                                }
                                nestedHtml += '</div>';
                                return nestedHtml;
                            }

                            if (typeof v === 'string') {
                                // Check for ISO dates
                                if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d+Z$/.test(v)) {
                                    let d = new Date(v);
                                    if (!isNaN(d)) return d.toLocaleString('en-GB', {
                                        dateStyle: 'medium',
                                        timeStyle: 'short'
                                    });
                                }

                                // Check for JSON strings
                                let trimmed = v.trim();
                                if ((trimmed.startsWith('{') && trimmed.endsWith('}')) || (trimmed.startsWith('[') && trimmed.endsWith(']'))) {
                                    try {
                                        let parsed = JSON.parse(v);
                                        let nestedHtml = '<div class="bg-light p-3 rounded-3 border border-light-subtle w-100">';

                                        if (Array.isArray(parsed)) {
                                            nestedHtml += '<ul class="list-unstyled mb-0 ps-3">';
                                            parsed.forEach((item, index) => {
                                                let displayItem = (item === null) ? '<em class="text-muted">null</em>' : item;
                                                nestedHtml += '<li class="mb-1"><span class="fw-bold text-muted me-2">' + (index + 1) + '.</span><span class="text-dark fw-medium text-break">' + displayItem + '</span></li>';
                                            });
                                            nestedHtml += '</ul>';
                                        } else {
                                            for (let nKey in parsed) {
                                                let nDisplayKey = nKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                                                let nVal = parsed[nKey];
                                                if (nVal === null) nVal = '<em class="text-muted">null</em>';
                                                else if (typeof nVal === 'object') nVal = JSON.stringify(nVal); // Basic nested handling
                                                nestedHtml += '<div class="d-flex mb-2 pb-2 border-bottom border-light-subtle last-0"><span class="fw-bold text-muted me-3" style="min-width: 140px;">' + nDisplayKey + ':</span><span class="text-dark fw-medium text-break">' + nVal + '</span></div>';
                                            }
                                        }

                                        nestedHtml += '</div>';
                                        return nestedHtml;
                                    } catch (e) {
                                        // Not valid JSON, return as string
                                        return '<span class="text-break">' + v + '</span>';
                                    }
                                }
                            }

                            return '<span class="text-break">' + v + '</span>';
                        }

                        allKeys.forEach(key => {
                            if (['created_at', 'updated_at', 'deleted_at'].includes(key)) return;

                            let displayKey = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                            propsHtml += '<tr>';
                            propsHtml += '<td class="fw-bold text-dark px-3 align-middle bg-white" style="width: 25%;">' + displayKey + '</td>';

                            if (hasOld) {
                                let oldValRaw = propsToDisplay.old[key];
                                let oldVal = formatVal(oldValRaw);

                                let isChanged = hasNew && propsToDisplay.attributes[key] !== propsToDisplay.old[key];
                                let tColor = isChanged ? 'text-danger' : 'text-muted';
                                let deco = isChanged ? '<del>' : '<span>';
                                let decoClose = isChanged ? '</del>' : '</span>';

                                propsHtml += '<td class="px-3 align-middle bg-danger bg-opacity-10 border-end" style="width: 37.5%;"><span class="' + tColor + '">' + deco + oldVal + decoClose + '</span></td>';
                            }

                            if (hasNew) {
                                let newValRaw = propsToDisplay.attributes[key];
                                let newVal = formatVal(newValRaw);

                                let isChanged = hasOld && propsToDisplay.attributes[key] !== propsToDisplay.old[key];
                                let bgClass = isChanged ? 'bg-success bg-opacity-10' : 'bg-white';
                                let tColor = isChanged ? 'fw-bold text-success' : 'text-dark';

                                propsHtml += '<td class="px-3 align-middle ' + bgClass + '" style="width: 37.5%;"><span class="' + tColor + '">' + newVal + '</span></td>';
                            }

                            propsHtml += '</tr>';
                        });
                        propsHtml += '</tbody></table></div>';
                    } else {
                        // Generic object handling
                        propsHtml += '<div class="table-responsive m-0"><table class="table table-hover mb-0" style="font-size: 0.85rem;"><tbody>';
                        for (let key in propsToDisplay) {
                            if (['created_at', 'updated_at', 'deleted_at'].includes(key)) continue;

                            let displayKey = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                            let valRaw = propsToDisplay[key];

                            // Re-use logic for formatting values to catch nested generic objects + JSON strings
                            let val = '';
                            if (valRaw === undefined) val = '-';
                            else if (valRaw === null) val = '<em class="text-muted">null</em>';
                            else if (typeof valRaw === 'object') {
                                let nestedHtml = '<div class="bg-light p-3 rounded-3 border border-light-subtle w-100">';
                                for (let nKey in valRaw) {
                                    let nDisplayKey = nKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                                    let nVal = valRaw[nKey];
                                    if (nVal === null) nVal = '<em class="text-muted">null</em>';
                                    nestedHtml += '<div class="d-flex mb-2 pb-2 border-bottom border-light-subtle last-0"><span class="fw-bold text-muted me-3" style="min-width: 140px;">' + nDisplayKey + ':</span><span class="text-dark fw-medium text-break">' + nVal + '</span></div>';
                                }
                                nestedHtml += '</div>';
                                val = nestedHtml;
                            } else if (typeof valRaw === 'string') {
                                if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d+Z$/.test(valRaw)) {
                                    let d = new Date(valRaw);
                                    if (!isNaN(d)) val = d.toLocaleString('en-GB', {
                                        dateStyle: 'medium',
                                        timeStyle: 'short'
                                    });
                                } else {
                                    let trimmed = valRaw.trim();
                                    if ((trimmed.startsWith('{') && trimmed.endsWith('}')) || (trimmed.startsWith('[') && trimmed.endsWith(']'))) {
                                        try {
                                            let parsed = JSON.parse(valRaw);
                                            let nestedHtml = '<div class="bg-light p-3 rounded-3 border border-light-subtle w-100">';

                                            if (Array.isArray(parsed)) {
                                                nestedHtml += '<ul class="list-unstyled mb-0 ps-3">';
                                                parsed.forEach((item, index) => {
                                                    let displayItem = (item === null) ? '<em class="text-muted">null</em>' : item;
                                                    nestedHtml += '<li class="mb-1"><span class="fw-bold text-muted me-2">' + (index + 1) + '.</span><span class="text-dark fw-medium text-break">' + displayItem + '</span></li>';
                                                });
                                                nestedHtml += '</ul>';
                                            } else {
                                                for (let nKey in parsed) {
                                                    let nDisplayKey = nKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                                                    let nVal = parsed[nKey];
                                                    if (nVal === null) nVal = '<em class="text-muted">null</em>';
                                                    else if (typeof nVal === 'object') nVal = JSON.stringify(nVal);
                                                    nestedHtml += '<div class="d-flex mb-2 pb-2 border-bottom border-light-subtle last-0"><span class="fw-bold text-muted me-3" style="min-width: 140px;">' + nDisplayKey + ':</span><span class="text-dark fw-medium text-break">' + nVal + '</span></div>';
                                                }
                                            }

                                            nestedHtml += '</div>';
                                            val = nestedHtml;
                                        } catch (e) {
                                            val = '<span class="text-break">' + valRaw + '</span>';
                                        }
                                    } else {
                                        val = '<span class="text-break">' + valRaw + '</span>';
                                    }
                                }
                            } else {
                                val = '<span class="text-break">' + valRaw + '</span>';
                            }

                            propsHtml += '<tr><td class="fw-bold text-muted px-3 align-middle bg-white" style="width: 30%;">' + displayKey + '</td><td class="text-dark bg-white px-3 align-middle">' + val + '</td></tr>';
                        }
                        propsHtml += '</tbody></table></div>';
                    }

                    $('#modal-properties').html(propsHtml);

                    btn.prop('disabled', false).html(originalContent);
                    $('#activityModal').modal('show');
                },
                error: function() {
                    btn.prop('disabled', false).html(originalContent);
                    // Standard fallback alert
                    alert('Error loading activity details. Please try again.');
                }
            });
        });
    });
</script>
@endpush