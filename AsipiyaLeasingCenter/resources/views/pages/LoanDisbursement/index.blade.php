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
        /* background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px); */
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
        /* color: var(--asipiya-slate-600); */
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
                        <div class="bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                            <i class="ri-hand-coin-line fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold">Disbursement Queue</h4>
                            <small class="text-muted fw-medium text-uppercase ls-wider" style="font-size: 0.65rem;">Process Approved Capital Issuance</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <button type="button" id="reset-filters" class="btn btn-light rounded-pill px-4 border shadow-sm">
                        <i class="ri-refresh-line me-1"></i> Reset View
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="premium-card p-4 mb-4">
        <form id="filter-form" class="row g-3">
            <div class="col-md-3">
                <label class="form-label-caps">Distribution Route</label>
                <select id="route_id" name="route_id" class="form-select select2">
                    <option value="">All Regions</option>
                    @foreach($routes as $route)
                    <option value="{{ $route->id }}">{{ $route->route_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-caps">Operational Center</label>
                <select id="center_id" name="center_id" class="form-select select2">
                    <option value="">All Local Centers</option>
                    @foreach($centers as $center)
                    <option value="{{ $center->id }}">{{ $center->center_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label-caps">Search Principal Customer</label>
                <select id="customer_id" name="customer_id" class="form-select select2">
                    <option value="">Find by name or code...</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }} [{{ $customer->customer_code }}]</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <!-- Data Table Section -->
    <div class="premium-card overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="section-title mb-0 capitalize" style="font-size: 0.85rem; font-weight: 800; color: var(--asipiya-slate-600);">
                <i class="ri-list-check-2 me-2 text-primary"></i>Pending Disbursement List
            </h6>
        </div>
        <div class="card-body p-0 ">
            <div class="table-responsive">
                <table id="disbursement-table" class="table modern-table table-hover align-middle w-100 table-responsive">
                    <thead>
                        <tr>
                            <th>Loan No</th>
                            <th>Customer No</th>
                            <th>Route</th>
                            <th>Center</th>
                            <th class="text-end">Loan Amount</th>
                            <th class="text-end">Other Chargers</th>
                            <th class="text-end">Disbursement Amount</th>
                            <th>Product</th>
                            <th>Cash Issue Type</th>
                            <th>Customer</th>
                            <th>NIC</th>
                            <th>Contact No</th>
                            <th>Customer's Bank</th>
                            <th>Customer's Account No</th>
                            <th>Lending Officer</th>
                            <th>Credit Officer</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Change Payment Modal -->
<div class="modal fade" id="changePaymentModal" aria-labelledby="changePaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 bg-white" style="overflow: hidden;">
            <div class="modal-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="changePaymentModalLabel" style="font-size: 1.1rem; overflow: hidden;">
                    <i class="ri-bank-card-line text-info me-2 fs-4"></i>Change Payment Type
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="changePaymentForm">
                @csrf
                <div class="modal-body px-4 pt-3 pb-4 bg-white">
                    <input type="hidden" id="payment_loan_id" name="loan_id">

                    <!-- Current Payment Method -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Current Payment Method</label>
                        <div id="current_payment_text" class="fw-medium text-dark ps-2" style="font-size: 0.95rem;">-</div>
                    </div>

                    <!-- New Payment Method Dropdown -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Change Payment Method</label>
                        @php
                        // Robust handling of allowedModes
                        $allowedArray = (isset($allowedModes) && is_array($allowedModes)) ? $allowedModes : ['cash', 'bank_deposit'];

                        // Map legacy or shorter keys if they somehow still exist
                        $allowedArray = array_map(function($m) { return $m === 'bank' ? 'bank_deposit' : $m; }, $allowedArray);
                        @endphp
                        <select class="form-select select2" id="payment_type" name="payment_type" required>
                            <option value="">Select an option</option>
                            @if(in_array('cash', $allowedArray))
                            <option value="cash">Cash Payment</option>
                            @endif
                            @if(in_array('bank_deposit', $allowedArray) || in_array('bank', $allowedArray))
                            <option value="bank_deposit">Bank Deposit</option>
                            @endif
                        </select>
                    </div>

                    <!-- Bank Account Details Container -->
                    <div id="bank_account_container" class="p-3 bg-light rounded-3 border" style="display: none; border-color: #f3f4f6;">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase d-flex justify-content-between align-items-center" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">
                                <span>Select Bank Account</span>
                                <button type="button" class="btn btn-link p-0 text-primary text-decoration-none" id="toggleAddBank" style="font-size: 0.75rem; text-transform: none;">
                                    <i class="ri-add-line"></i> Add New
                                </button>
                            </label>
                            <select class="form-select form-select-sm" id="bank_account_id" name="bank_account_id" style="border-radius: 6px;">
                                <option value="">Select a bank</option>
                            </select>
                        </div>

                        <!-- Current Bank Info Display -->
                        <div id="selected_bank_info" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 justify-content-center text-center">
                                    <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.65rem;letter-spacing: 0.5px;">Account Number</label>
                                    <div id="display_account_number" class="fw-medium text-dark ps-1 small"></div>
                                </div>
                                <div class="col-md-6 justify-content-center text-center">
                                    <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.65rem;letter-spacing: 0.5px;">Branch</label>
                                    <div id="display_branch_name" class="fw-medium text-dark ps-1 small"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Add New Bank Form (Hidden by default) -->
                        <div id="add_bank_form" class="mt-3 p-3 bg-white rounded-3 border border-primary-subtle" style="display: none;">
                            <h6 class="fw-bold mb-3 d-flex align-items-center" style="font-size: 0.85rem; color: #4f46e5;">
                                <i class="ri-add-circle-line me-2"></i>Add New Bank Account
                            </h6>
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label small mb-1">Bank Name</label>
                                    <select id="new_bank_name" class="form-control form-control-sm select2-modal">
                                        <option value="">Search Bank...</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small mb-1">Branch</label>
                                    <select id="new_branch" class="form-control form-control-sm select2-modal" disabled>
                                        <option value="">Select Branch</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small mb-1">Account Number</label>
                                    <input type="text" id="new_account_number" class="form-control form-control-sm" placeholder="Enter account number">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small mb-1">Account Holder Name</label>
                                    <input type="text" id="new_account_name" class="form-control form-control-sm" placeholder="Enter holder name">
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-primary-common btn-sm flex-grow-1" id="saveNewBankBtn">
                                            <i class="ri-save-line me-1"></i>Save Account
                                        </button>
                                        <button type="button" class="btn btn-light btn-sm" id="cancelAddBank">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 bg-white px-4 pb-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light px-4 rounded-pill border fw-medium" data-bs-dismiss="modal" style="background-color: #f8fafc; color: #1e293b;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm fw-medium" id="btn-save-payment" style="background-color: #2563eb; border-color: #2563eb;">Save Changes</button>
                </div>
        </div>
        </form>
    </div>
</div>

<!-- Delete Loan Modal -->
<div class="modal fade" id="deleteLoanModal" aria-labelledby="deleteLoanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 bg-white" style="overflow: hidden;">
            <div class="modal-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-danger d-flex align-items-center" id="deleteLoanModalLabel">
                    <i class="ri-error-warning-line text-danger me-2 fs-4"></i>Delete Loan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteLoanForm">
                @csrf
                <div class="modal-body bg-white px-4 pt-3 pb-4">
                    <input type="hidden" id="delete_loan_id" name="loan_id">
                    <div class="mb-3">
                        <p class="text-muted small mb-3">Are you sure you want to delete loan <span id="delete_loan_no_display" class="fw-bold text-dark"></span>? This action cannot be undone.</p>
                        <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Reason for Deletion</label>
                        <textarea class="form-control" id="delete_reason" name="reason" rows="3" required placeholder="Enter the reason for deleting this loan..." style="border-radius: 8px; border-color: #f87171;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-white px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-pill border fw-medium" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm fw-medium" id="btn-confirm-delete">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Select2 Theme - Generic (exclude modal elements)
        $('.select2').not('.select2-modal').select2({
            placeholder: 'Choose option...',
            allowClear: true,
            width: '100%'
        });

        // Specific initialization for modal dropdowns when shown
        $('#changePaymentModal').on('shown.bs.modal', function() {
            if (typeof $.fn.select2 !== 'function') {
                console.error('Select2 library is not loaded');
                return;
            }
            $('.select2-modal').each(function() {
                const $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.select2('destroy');
                }

            });
            $el.select2({
                dropdownParent: $('#changePaymentModal'),
                width: '100%',
                placeholder: 'Select an option',
            });
        });

        var table = $('#disbursement-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('loan-disbursement.data') }}",
                data: function(d) {
                    d.route_id = $('#route_id').val();
                    d.center_id = $('#center_id').val();
                    d.customer_id = $('#customer_id').val();
                }
            },
            columns: [{
                    data: 'loan_no',
                    render: function(data) {
                        return data; // HTML returned from controller
                    }
                },
                {
                    data: 'customer_no'
                },
                {
                    data: 'loan.route.route_name',
                    render: function(data) {
                        return '<span class="fw-bold text-dark">' + (data || '-') + '</span>';
                    }
                },
                {
                    data: 'loan.center.center_name',
                    render: function(data) {
                        return '<div class="small fw-semibold text-muted">' + (data || '-') + '</div>';
                    }
                },
                {
                    data: 'loan_amount',
                    className: 'text-end fw-medium'
                },
                {
                    data: 'other_charges_total',
                    className: 'text-end text-danger'
                },
                {
                    data: 'disburse_amount',
                    className: 'text-end fw-bold text-primary'
                },
                {
                    data: 'loan.product.product_name',
                    render: function(data) {
                        return '<span class="badge bg-light text-dark border px-2">' + (data || '-') + '</span>';
                    }
                },
                {
                    data: 'issue_type',
                    render: function(data, type, row) {
                        const dotColor = (data === 'Transfer') ? 'bg-info' : 'bg-primary';
                        return '<div><span class="d-inline-block rounded-circle ' + dotColor + ' me-1" style="width: 6px; height: 6px;"></span>' + data + '</div>';
                    }
                },
                {
                    data: 'customer_name',
                    render: function(data) {
                        return '<div class="fw-bold text-dark">' + data + '</div>';
                    }
                },
                {
                    data: 'nic'
                },
                {
                    data: 'contact_no'
                },
                {
                    data: 'customer_bank'
                },
                {
                    data: 'customer_account_no'
                },
                {
                    data: 'lending_officer'
                },
                {
                    data: 'credit_officer'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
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

        // Event Handlers
        $('#route_id, #center_id, #customer_id').on('change', function() {
            table.draw();
        });

        $('#reset-filters').on('click', function() {
            $('#filter-form')[0].reset();
            $('.select2').val('').trigger('change');
            table.draw();
        });

        $(document).on('click', '.disburse-btn', function() {
            const loanId = $(this).data('id');

            Swal.fire({
                title: 'Finalize Issuance',
                text: "Authorize the transfer and activation for this loan account?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Approve & Release',
                cancelButtonText: 'Standby',
                padding: '2.5rem',
                customClass: {
                    confirmButton: 'btn btn-primary btn-action-pill px-4 shadow-sm',
                    cancelButton: 'btn btn-light btn-action-pill px-3 ms-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/loan-disbursement/disburse/' + loanId,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Succeeded!',
                                    text: response.message,
                                    icon: 'success',
                                    customClass: {
                                        confirmButton: 'btn btn-primary btn-action-pill px-4'
                                    }
                                });
                                table.ajax.reload();
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        }
                    });
                }
            });
        });

        // Global Variables for Bank Management
        let currentCustomerId = null;

        /**
         * Refresh Bank Accounts Dropdown from Server
         */
        function refreshCustomerBanks(customerId, selectedAccount = null) {
            const bankSelect = $('#bank_account_id');
            const toggleBtn = $('#toggleAddBank');

            toggleBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>');

            $.ajax({
                url: '/customers/bank/' + customerId,
                type: 'GET',
                success: function(response) {
                    bankSelect.empty();
                    bankSelect.append('<option value="">Select a bank account</option>');

                    if (response.item && response.item.length > 0) {
                        response.item.forEach(function(bank) {
                            bankSelect.append(
                                $('<option></option>')
                                .val(bank.id)
                                .text(bank.bank_name + ' - ' + bank.account_no)
                                .data('account', bank.account_no)
                                .data('branch', bank.branch_name)
                                .data('external', bank.is_external)
                            );
                        });

                        if (selectedAccount) {
                            bankSelect.val(selectedAccount).trigger('change');
                        }
                    } else {
                        bankSelect.append('<option value="" disabled>No bank accounts found</option>');
                    }
                },
                complete: function() {
                    toggleBtn.prop('disabled', false).html('<i class="ri-add-line"></i> Add New');
                    if (bankSelect.hasClass('select2-hidden-accessible')) {
                        bankSelect.select2('destroy');
                    }
                    bankSelect.select2({
                        dropdownParent: $('#changePaymentModal'),
                        width: '100%',
                        placeholder: 'Select a bank account'
                    });
                }
            });
        }

        // Initialize Bank List for New Account Form
        function initBankList() {
            const bankNameSelect = $('#new_bank_name');
            const branchSelect = $('#new_branch');

            if (bankNameSelect.hasClass('select2-hidden-accessible')) {
                bankNameSelect.select2('destroy');
            }

            bankNameSelect.select2({
                dropdownParent: $('#changePaymentModal'),
                width: '100%',
                placeholder: 'Search Bank...',
                ajax: {
                    url: '/lk-live/banks',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                }
            });

            if (branchSelect.hasClass('select2-hidden-accessible')) {
                branchSelect.select2('destroy');
            }

            branchSelect.select2({
                dropdownParent: $('#changePaymentModal'),
                width: '100%',
                placeholder: 'Select Branch'
            });

            $('#new_bank_name').on('change', function() {
                const bankCode = $(this).val();
                const branchSelect = $('#new_branch');

                if (bankCode) {
                    branchSelect.prop('disabled', true).empty().append('<option value="">Loading...</option>');
                    $.ajax({
                        url: '/lk-live/banks/' + bankCode + '/branches',
                        type: 'GET',
                        success: function(data) {
                            branchSelect.empty().append('<option value="">Select Branch</option>');
                            data.results.forEach(function(br) {
                                branchSelect.append($('<option></option>').val(br.id).text(br.text).data('name', br.branch_name));
                            });
                            branchSelect.prop('disabled', false);
                            branchSelect.trigger('change');
                        }
                    });
                } else {
                    branchSelect.prop('disabled', true).empty().append('<option value="">Select Branch</option>');
                }
            });
        }

        // Toggle Add Bank Form
        $('#toggleAddBank').on('click', function() {
            $('#add_bank_form').slideDown(200);
            $('#selected_bank_info').slideUp(200);
            initBankList();
        });

        $('#cancelAddBank').on('click', function() {
            $('#add_bank_form').slideUp(200);
            if ($('#bank_account_id').val()) {
                $('#selected_bank_info').slideDown(200);
            }
        });

        // Save New Bank Account
        $('#saveNewBankBtn').on('click', function() {
            const btn = $(this);
            const data = {
                _token: '{{ csrf_token() }}',
                customer_id: currentCustomerId,
                bank_name: $('#new_bank_name option:selected').text().split('(')[0].trim(),
                bank_code: $('#new_bank_name').val(),
                branch: $('#new_branch option:selected').data('name'),
                branch_code: $('#new_branch').val(),
                account_number: $('#new_account_number').val(),
                account_name: $('#new_account_name').val()
            };

            if (!data.bank_code || !data.account_number || !data.account_name) {
                Swal.fire('Required Fields', 'Please fill in all required fields.', 'warning');
                return;
            }

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

            $.ajax({
                url: '{{ route("customers.saveBankSingle") }}',
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success', response.message, 'success');
                        $('#add_bank_form').slideUp(200);
                        refreshCustomerBanks(currentCustomerId, response.id);

                        // Clear form
                        $('#new_bank_name').val('').trigger('change');
                        $('#new_account_number').val('');
                        $('#new_account_name').val('');
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to save bank account';
                    Swal.fire('Error', msg, 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="ri-save-line me-1"></i>Save Account');
                }
            });
        });

        // Payment Modal Logic - Delegated Events for Select2 stability
        $(document).on('change', '#payment_type', function() {
            if ($(this).val() === 'bank_deposit') {
                $('#bank_account_container').slideDown(200);
                $('#bank_account_id').prop('required', true);
            } else {
                $('#bank_account_container').slideUp(200);
                $('#bank_account_id').prop('required', false);
            }
        });

        $(document).on('change', '#bank_account_id', function() {
            const selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                $('#display_account_number').text(selectedOption.data('account') || '-');
                $('#display_branch_name').text(selectedOption.data('branch') || '-');
                $('#selected_bank_info').slideDown(200);
            } else {
                $('#selected_bank_info').slideUp(200);
            }
        });

        $(document).on('click', '.btn-change-payment', function() {
            const loanId = $(this).data('id');
            const currentBankId = $(this).data('bank-id');
            currentCustomerId = $(this).data('customer-id');

            $('#payment_loan_id').val(loanId);
            $('#add_bank_form').hide();
            $('#new_account_name').val('');

            // Set Current Status Display
            if (currentBankId) {
                $('#current_payment_text').html('<span class="badge bg-soft-info text-info border px-2"><i class="ri-bank-line me-1"></i>Bank Deposit</span>');
                $('#payment_type').val('bank_deposit').trigger('change');
            } else {
                $('#current_payment_text').html('<span class="badge bg-soft-primary text-primary border px-2"><i class="ri-money-dollar-circle-line me-1"></i>Cash Payment</span>');
                $('#payment_type').val('').trigger('change');
            }

            // Refresh Banks for the customer
            refreshCustomerBanks(currentCustomerId, currentBankId);

            $('#changePaymentModal').modal('show');
        });

        $('#changePaymentForm').on('submit', function(e) {
            e.preventDefault();

            const loanId = $('#payment_loan_id').val();
            const btn = $('#btn-save-payment');
            const originalText = btn.html();

            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);

            $.ajax({
                url: '/loan-disbursement/change-payment/' + loanId,
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#changePaymentModal').modal('hide');
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary btn-action-pill px-4'
                            }
                        });
                        table.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', response.message || 'Something went wrong', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'An error occurred while saving', 'error');
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });

        // Delete Loan Logic
        $(document).on('click', '.btn-delete-loan', function() {
            const loanId = $(this).data('id');
            const loanNo = $(this).data('loan-no');

            $('#delete_loan_id').val(loanId);
            $('#delete_loan_no_display').text(loanNo);
            $('#delete_reason').val('');
            $('#deleteLoanModal').modal('show');
        });

        $('#deleteLoanForm').on('submit', function(e) {
            e.preventDefault();

            const loanId = $('#delete_loan_id').val();
            const btn = $('#btn-confirm-delete');
            const originalText = btn.html();

            if (!$('#delete_reason').val().trim()) {
                Swal.fire('Required', 'Please provide a reason for deletion.', 'warning');
                return;
            }

            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Deleting...').prop('disabled', true);

            $.ajax({
                url: '/loan-disbursement/delete/' + loanId,
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#deleteLoanModal').modal('hide');
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary btn-action-pill px-4'
                            }
                        });
                        table.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', response.message || 'Something went wrong', 'error');
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'An error occurred while deleting';
                    Swal.fire('Error', msg, 'error');
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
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

        $('#loanChargeForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnSubmitCharge');
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="ri-loader-4-line ri-spin me-1"></i> Adding...');

            $.ajax({
                url: "{{ route('loan-charges.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                        });
                        $('#loanChargeModal').modal('hide');
                        table.ajax.reload();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'An error occurred while saving.', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        $('#loanCommentForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnAddComment');
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="ri-loader-4-line ri-spin me-1"></i> Saving...');

            $.ajax({
                url: "{{ route('loan-comments.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        $('#commentDescription').val('');
                        fetchComments($('#comment_loan_id').val());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while saving.'
                    });
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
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
    });
</script>

@include('pages.Loans.LoanModals')


@endpush
@endsection