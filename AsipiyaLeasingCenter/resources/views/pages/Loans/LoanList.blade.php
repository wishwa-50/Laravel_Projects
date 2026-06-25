@extends('layout.admin')

@section('head')
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<style>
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

    /* Select2 in Modal Visibility Fix */
    .select2-container--open {
        z-index: 9999 !important;
    }

    .select2-container--default .select2-selection--single {
        border-radius: 8px !important;
        border: 1px solid var(--asipiya-slate-200) !important;
        height: 42px !important;
        background: #fff !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding-left: 15px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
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

    .pagination .page-item.active .page-link {
        background-color: var(--asipiya-primary);
        border-color: var(--asipiya-primary);
    }

    .pagination .page-link {
        border-radius: 8px !important;
        margin: 0 3px;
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
                            <i class="ri-list-check-2 fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold">All Loans List</h4>
                            <small class="text-muted fw-medium text-uppercase ls-wider" style="font-size: 0.65rem;">Manage and view all customer loans</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <button type="button" id="btn-reset" class="btn btn-light rounded-pill px-4 border shadow-sm fw-medium">
                        <i class="ri-refresh-line me-1"></i> Reset View
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="premium-card p-4 mb-4 filter-section bg-white">
        <form id="filter-form" class="row g-3">
            @if($isHeadOffice)
            <div class="col-md-2">
                <label class="form-label-caps">Branch</label>
                <select id="filter-branch" name="branch_id" class="form-select select2">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                    @continue($branch['idBranch'] == session('branch_id'))
                    <option value="{{ $branch['idBranch'] }}">
                        {{ $branch['Name'] }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <label class="form-label-caps">Distribution Route</label>
                <select id="filter-route" name="route_id" class="form-select select2">
                    <option value="">All Regions</option>
                    @foreach($routes as $route)
                    <option value="{{ $route->id }}">{{ $route->route_name }} {{ $isHeadOffice ? '(' . ($branchMap[$route->branch_id] ?? 'Branch ' . $route->branch_id) . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-caps">Search Principal Customer</label>
                <select id="filter-customer" name="customer_id" class="form-select">
                    <option value="">Find by name or code...</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label-caps">Loan Status</label>
                <select id="filter-status" name="loan_status" class="form-select select2">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="settled">Settled</option>
                    <option value="write_off">Write-off</option>
                    <option value="arrears">Arrears</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label-caps">Date Range</label>
                <input type="text" class="form-control flatpickr-range bg-light border-0 px-3 py-2 rounded-3" id="filter-date-range" placeholder="Select Date Range">
            </div>
        </form>
    </div>

    <!-- Data Table Section -->
    <div class="premium-card overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="section-title mb-0 capitalize" style="font-size: 0.85rem; font-weight: 800; color: var(--asipiya-slate-600);">
                <i class="ri-list-check-2 me-2 text-primary"></i>Customer Loans Master
            </h6>
        </div>
        <div class="card-body p-0 ">
            <div class="table-responsive">
                <table id="loan-table" class="table modern-table table-hover align-middle w-100 table-responsive">
                    <thead>
                        <tr>
                            <th>Loan No</th>
                            @if($isHeadOffice)
                            <th>Branch</th>
                            @endif
                            <th>Customer</th>
                            <th>Route</th>
                            <th class="text-end">Loan Amount</th>
                            <th class="text-end">Balance</th>
                            <th class="text-center">Status</th>
                            <th>Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Loan Comment Modal -->
<div class="modal fade" id="loanCommentModal" tabindex="-1" aria-labelledby="loanCommentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning text-dark border-0 py-3">
                <h5 class="modal-title fw-bold" id="loanCommentModalLabel">
                    <i class="ri-chat-3-line me-2"></i> Loan Comments - <span id="comment_loan_no_display" class="text-dark"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <!-- Comment Form -->
                <form id="loanCommentForm" class="mb-4" action="{{ route('loan-comments.store') }}" method="POST" data-no-confirm="true">
                    @csrf
                    <input type="hidden" name="loan_id" id="comment_loan_id">
                    <div class="mb-3">
                        <label for="commentDescription" class="form-label fw-bold small text-muted text-uppercase">Add New Comment</label>
                        <textarea class="form-control rounded-3" name="description" id="commentDescription" rows="3" placeholder="Enter your comment here..." required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm" id="btnAddComment">
                            <i class="ri-add-line me-1"></i> Add Comment
                        </button>
                    </div>
                </form>

                <hr class="my-4 opacity-50">

                <!-- Comments List -->
                <div class="comments-list-container">
                    <h6 class="fw-bold mb-3 text-secondary uppercase ls-wider" style="font-size: 0.75rem;">Recent Comments History</h6>
                    <div id="commentsList" class="custom-scrollbar pr-2" style="max-height: 350px; overflow-y: auto;">
                        <div class="text-center py-5 text-muted">
                            <i class="ri-loader-4-line ri-spin fs-1 mb-2"></i>
                            <p class="mb-0">Loading comments...</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light py-3">
                <button type="button" class="btn btn-light border rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Close Panel</button>
            </div>
        </div>
    </div>
</div>

@include('pages.Loans.LoanModals')
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Init Select2
        $('.select2').not('#filter-customer').select2({
            width: '100%',
        });

        // Customer Select2 with AJAX
        $('#filter-customer').select2({
            width: '100%',
            placeholder: 'Search Customer...',
            allowClear: true,
            ajax: {
                url: "{{ route('customer-loans.search-customers') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    console.log(params);
                    return {
                        q: params.term, // search term
                        branch_id: $('#filter-branch').val() || null,
                        page: params.page
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                text: item.first_name + ' ' + item.last_name + ' (' + item.customer_code + ')',
                                id: item.id
                            }
                        })
                    };
                },
                cache: true
            }
        });

        // Init Flatpickr
        $(".flatpickr-range").flatpickr({
            mode: "range",
            dateFormat: "Y-m-d",
            defaultDate: null
        });

        // Init DataTable
        var table = $('#loan-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('loan.index') }}",
                data: function(d) {
                    d.branch_id = $('#filter-branch').val() || null;
                    d.route_id = $('#filter-route').val();
                    d.customer_id = $('#filter-customer').val();
                    d.loan_status = $('#filter-status').val();
                    d.date_range = $('#filter-date-range').val();
                }
            },
            columns: [{
                    data: 'loan_no',
                    name: 'loan_no',
                    render: function(data, type, row) {
                        return '<a href="/loan-view-np/' + row.id + '" class="text-primary fw-bold text-decoration-none"> ' + data + '</a>';
                    }
                },
                @if($isHeadOffice) {
                    data: 'branch_name',
                    name: 'branch_name',
                    render: function(data) {
                        return '<span class="fw-bold text-muted" style="font-size: 0.75rem;">' + data + '</span>';
                    }
                },
                @endif {
                    data: 'customer_name',
                    name: 'customer_name',
                    render: function(data) {
                        return '<div class="fw-bold text-dark">' + data + '</div>';
                    }
                },
                {
                    data: 'route_name',
                    name: 'route.route_name',
                    render: function(data) {
                        return '<span class="fw-bold text-dark">' + (data || '-') + '</span>';
                    }
                },
                {
                    data: 'loan_amount',
                    name: 'loan_amount',
                    className: 'text-end fw-medium'
                },
                {
                    data: 'total_balance',
                    name: 'total_balance',
                    className: 'text-end fw-bold text-primary'
                },
                {
                    data: 'loan_status',
                    name: 'loan_status',
                    className: 'text-center'
                },
                {
                    data: 'created_date_time',
                    name: 'created_date_time'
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
                [@if($isHeadOffice) 7 @else 6 @endif, 'desc']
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
        $('#filter-branch, #filter-route, #filter-customer, #filter-status').on('change', function() {
            table.draw();
        });

        $('#filter-date-range').on('change', function() {
            table.draw();
        });

        // Reset Button
        $('#btn-reset').on('click', function() {
            $('#filter-branch').val('').trigger('change');
            $('#filter-route').val('').trigger('change');
            $('#filter-customer').val('').trigger('change');
            $('#filter-status').val('ACTIVE').trigger('change');

            $('#filter-date-range').val('');
            if (document.querySelector("#filter-date-range")._flatpickr)
                document.querySelector("#filter-date-range")._flatpickr.clear();

            table.draw();
        });

        // --- Comment Logic ---
        $(document).on('click', '.btn-comment', function() {
            const id = $(this).data('id');
            const loanNo = $(this).data('loan-no');

            $('#comment_loan_id').val(id);
            $('#comment_loan_no_display').text(loanNo);
            $('#commentDescription').val('');
            $('#loanCommentModal').modal('show');
            fetchComments(id);
        });

        // Initialize Common AJAX Handlers
        handleAjaxFormSubmission('#loanCommentForm', function(response) {
            fetchComments($('#comment_loan_id').val());
        });

        handleAjaxFormSubmission('#loanChargeForm', function(response) {
            $('#loanChargeModal').modal('hide');
            table.draw();
        });

        function fetchComments(loanId) {
            const list = $('#commentsList');
            $.ajax({
                url: `/loan-comments/${loanId}`,
                method: "GET",
                success: function(response) {
                    if (response.success) {
                        list.empty();
                        if (response.data.length === 0) {
                            list.append('<div class="text-center py-5 text-muted opacity-50"><i class="ri-chat-delete-line fs-1 d-block mb-2"></i><p>No comments recorded yet.</p></div>');
                        } else {
                            response.data.forEach(comment => {
                                const date = new Date(comment.created_at).toLocaleString();
                                list.append(`
                                    <div class="card mb-3 border-0 bg-light rounded-4 shadow-sm hover-translate">
                                        <div class="card-body p-3">
                                            <p class="mb-2 text-dark" style="line-height: 1.5;">${comment.description}</p>
                                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-secondary-subtle">
                                                <span class="text-muted small fw-medium"><i class="ri-user-line me-1"></i> ${comment.user_name}</span>
                                                <span class="text-muted small fw-medium"><i class="ri-time-line me-1"></i> ${date}</span>
                                            </div>
                                        </div>
                                    </div>
                                `);
                            });
                        }
                    }
                }
            });
        }

        // --- Charge Logic ---
        $(document).on('click', '.btn-charge', function() {
            const id = $(this).data('id');
            const loanNo = $(this).data('loan-no');
            $('#charge_loan_id').val(id);
            $('#charge_loan_no_display').text(loanNo);
            $('#loanChargeForm')[0].reset();
            $('#chargeDesc').val('').trigger('change');
            $('#loanChargeModal').modal('show');
        });

        $('#chargeType').on('change', function() {
            const label = $(this).val() === 'percentage' ? 'Rate (%)' : 'Amount (LKR)';
            $('#chargeValLabel').text(label);
        });

        // Replaced by handleAjaxFormSubmission above
    });
</script>
@endpush