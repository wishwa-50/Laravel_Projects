@extends('layout.admin')

@section('head')
{{-- Select2, Flatpickr, and DataTables CSS are already loaded in layout or component scripts --}}

<style>
    /* ===== GLOBAL BRANDING ===== */
    :root {
        --tz-primary: #144bb8 !important;
        --tz-link-color: #144bb8 !important;
    }

    /* Force primary colors to brand blue */
    .text-primary {
        color: #144bb8 !important;
    }

    .bg-primary {
        background-color: #144bb8 !important;
    }

    .bg-primary.bg-opacity-10 {
        background-color: rgba(20, 75, 184, 0.1) !important;
    }

    .border-primary {
        border-color: #144bb8 !important;
    }

    .btn-primary {
        background-color: #144bb8 !important;
        border-color: #144bb8 !important;
        color: #fff !important;
    }

    .btn-primary:hover {
        background-color: #0f3991 !important;
        border-color: #0f3991 !important;
    }

    .btn-outline-primary {
        color: #144bb8 !important;
        border-color: #144bb8 !important;
    }

    .btn-outline-primary:hover {
        background-color: #144bb8 !important;
        color: #fff !important;
    }

    /* ===== CARDS ===== */
    .card.rounded-4 {
        border-radius: 1rem !important;
    }

    .card.shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border-color: #e9ecef;
        border-radius: 0.5rem;
        font-size: 0.9rem;
        padding: 0.6rem 1rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #144bb8;
        box-shadow: 0 0 0 0.25rem rgba(20, 75, 184, 0.25);
    }

    /* ===== SELECT2 STYLING ===== */
    .select2-container--default .select2-selection--single {
        border-color: #e9ecef;
        border-radius: 0.5rem;
        height: calc(2.8rem + 2px);
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(2.8rem);
        padding-left: 1rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.8rem);
        right: 0.5rem;
    }

    /* ===== BADGES ===== */
    .badge-soft-primary {
        background-color: rgba(20, 75, 184, 0.1);
        color: #144bb8;
    }

    .badge-soft-secondary {
        background-color: #f8f9fa;
        color: #495057;
        border: 1px solid #e9ecef;
    }

    /* ===== TABLES ===== */
    .table-custom {
        margin-bottom: 0;
    }

    .table-custom thead th {
        border-bottom: 2px solid #e9ecef;
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
        background-color: transparent;
    }

    .table-custom tbody td {
        vertical-align: middle;
        padding: 1rem;
        font-size: 0.9rem;
        border-color: #f8f9fa;
        color: #495057;
    }

    .table-custom tbody tr:hover {
        background-color: #f8faff;
    }

    /* ===== CUSTOM RADIO TICKBOX ===== */
    .custom-radio-group .btn {
        border-color: #e9ecef;
        color: #495057;
        padding: 0.75rem;
        font-weight: 600;
        font-size: 0.9rem;
        background-color: #fff;
    }

    .custom-radio-group .btn.active {
        background-color: rgba(20, 75, 184, 0.1);
        border-color: #144bb8;
        color: #144bb8;
    }

    .staged-date-item {
        background-color: #f8faff;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        margin-bottom: 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-widget {
        background-color: #fff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.02);
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 py-4 mt-2">

    <!-- Header Section -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-dark" style="font-family: 'Outfit', sans-serif;">Holiday & Due Skip Management</h3>
        <p class="text-muted mb-0">Configure system-wide holiday rules and execute targeted payment skips across portfolios.</p>
    </div>

    <div class="row g-4 mb-4">
        <!-- Left Column: Global Holiday Schedule -->
        <div class="col-lg-7">
            <div class="card border-1 shadow-lg rounded-4 h-100">
                <div class="card-body p-4 p-md-3">
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="fw-bold mb-0 me-2 text-dark">Global Holiday Schedule</h5>
                            <span class="badge badge-soft-primary px-2 py-1 rounded-pill" style="font-size: 0.7rem;">Master List</span>
                        </div>
                        <p class="text-muted small">Holidays added here automatically apply to all active loan schedules.</p>
                    </div>

                    <form id="global-holiday-form" action="{{ route('holiday-skip.store-global') }}" method="POST" class="mb-4 bg-light p-3 rounded-4 border border-light" novalidate data-ajax="true">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Rule Type <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="rule_type" id="rule_type" data-placeholder="Select Rule">
                                    <option value=""></option>
                                    <option value="poya" selected>Add Poya Days</option>
                                    <option value="weekend">Add Weekend</option>
                                    <option value="public">Public Holiday</option>
                                    <option value="custom">Custom Holiday</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Reason / Description <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="reason" id="global_reason" placeholder="e.g. Christmas Day">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Effective Date <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="text" class="form-control datepicker bg-white" name="effective_date" id="effective_date" placeholder="YYYY-MM-DD" readonly>
                                    <i class="bi bi-calendar3 position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); color: #6c757d; pointer-events: none;"></i>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-12 text-end mt-3">
                                <button type="submit" form="global-holiday-form" class="btn btn-primary rounded-3 px-4 fw-medium" id="btn-add-global">
                                    <i class="bi bi-plus-lg me-1"></i> Add to Holiday Table
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive mb-4 border rounded-4 bg-white overflow-hidden">
                        <table class="table table-custom w-100" id="global-holiday-table">
                            <thead>
                                <tr>
                                    <th>DATE</th>
                                    <th>REASON</th>
                                    <th>CREATED AT</th>
                                    <th>STATUS</th>
                                    <th class="text-end">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- DataTables will populate this natively via JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex align-items-start p-3 rounded-4" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                        <i class="bi bi-info-circle text-muted mt-1 me-3 fs-5"></i>
                        <p class="mb-0 small text-muted"><strong>Note:</strong> Processed holidays have already been reflected in payment schedules. Changes to processed entries will require a manual system recalculation.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Targeted Skip Engine -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 h-100">
                <div class="card-body p-4 p-md-3">
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="fw-bold mb-0 me-2 text-dark">Customized Schedule</h5>
                            <span class="badge badge-soft-primary px-2 py-1 rounded-pill" style="font-size: 0.7rem;">Conditional</span>
                        </div>
                        <p class="text-muted small">Apply specific holiday rules to selected regions or portfolios.</p>
                    </div>

                    <form id="targeted-skip-form" action="{{ route('holiday-skip.store-targeted') }}" method="POST" novalidate
                        data-confirm-title="Execute Bulk Skip?"
                        data-confirm-text="Are you sure you want to execute these skips?"
                        data-confirm-icon="warning"
                        data-ajax="true">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Skip Reason <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="skip_reason" id="skip_reason" placeholder="Describe the reason for skipping">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label">Skip Date</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control datepicker bg-white" name="target_skip_date" id="target_skip_date" placeholder="YYYY-MM-DD" autocomplete="off" readonly>
                                    <i class="bi bi-calendar3 position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); color: #6c757d; pointer-events: none;"></i>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-5 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary rounded-3 px-4 fw-medium w-100" id="btn-submit-targeted" form="targeted-skip-form">
                                    <i class="bi bi-plus-lg me-1"></i> Add Custom Date
                                </button>
                            </div>
                        </div>

                        <!-- Yajra Custom Dates Table -->
                        <div class="mb-4">
                            <label class="form-label" style="font-size: 0.65rem;">CUSTOM DATES ADDED</label>
                            <div class="table-responsive border rounded-3 bg-white">
                                <table class="table table-custom align-middle w-100" id="custom-dates-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; border-bottom: 1px solid #e9ecef;">Date</th>
                                            <th class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; border-bottom: 1px solid #e9ecef;">Reason</th>
                                            <th class="text-end" style="border-bottom: 1px solid #e9ecef;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Yajra loads this natively -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Skip Due For (Scope) <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="skip_scope" id="skip_scope" data-placeholder="Select Scope">
                                <option value=""></option>
                                <option value="branch">Branch</option>
                                <option value="center">Center</option>
                                <option value="route">Route</option>
                                <option value="product">Product</option>
                                <option value="individual">Individual Loan</option>
                                <option value="all">All Loans</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-4 d-none" id="target_selection_wrapper">
                            <label class="form-label">Target Selection <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="target_selection" id="target_selection" data-placeholder="Select Target">
                                <option value=""></option>
                                <option value="c01">Colombo South Center (C-01)</option>
                                <option value="c02">Kandy North Center (C-02)</option>
                                <option value="g01">Galle Branch</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Skip Logic <span class="text-danger">*</span></label>
                            <div class="input-group custom-radio-group w-100 rounded-3 overflow-hidden shadow-sm" style="border: 1px solid #e9ecef;">
                                <button type="button" class="btn active logic-btn w-50" data-value="installment">
                                    <i class="bi bi-clock-history me-2"></i> Skip Installment
                                </button>
                                <button type="button" class="btn logic-btn w-50" data-value="day">
                                    <i class="bi bi-calendar-x me-2"></i> Skip a Day
                                </button>
                                <input type="hidden" name="skip_logic" id="skip_logic_input" value="installment">
                            </div>
                        </div>

                        <div class="p-3 bg-white border border-primary border-opacity-25 rounded-3 mb-4 d-flex justify-content-between align-items-center" style="box-shadow: 0 4px 15px rgba(20, 75, 184, 0.05); background-color: #f8faff !important;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                    <i class="bi bi-people fs-4"></i>
                                </div>
                                <div>
                                    <span class="text-muted d-block" style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase;">VALIDATION RESULT</span>
                                    <span class="fw-bold text-dark">Impacted Accounts: <span class="text-primary fs-5 ms-1 fw-bolder" id="validation_result">0</span></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-sm-5">
                                <button type="button" class="btn fw-medium w-100 py-3 rounded-3 bg-white text-dark" style="border: 1px solid #dee2e6;" id="btn-recalculate">
                                    Recalculate
                                </button>
                            </div>
                            <div class="col-sm-7">
                                <button type="submit" class="btn btn-primary fw-medium w-100 py-3 rounded-3 shadow-sm" id="btn-execute-skip" form="targeted-skip-form">
                                    Execute Bulk Skip
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Status Widget -->
            <div class="status-widget mt-4">
                <div class="text-center px-2">
                    <span class="text-muted d-block mb-1" style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Upcoming Holiday</span>
                    <span class="fw-bolder text-dark" id="upcoming_holiday">-</span>
                </div>
                <div class="border-end border-light-subtle" style="height: 30px;"></div>
                <div class="text-center px-2">
                    <span class="text-muted d-block mb-1" style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Pending Recalcs</span>
                    <span class="fw-bolder text-dark">- Tasks</span>
                </div>
                <div class="border-end border-light-subtle" style="height: 30px;"></div>
                <div class="text-center px-2">
                    <span class="text-muted d-block mb-1" style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">System Status</span>
                    <span class="fw-bolder text-dark"><i class="bi bi-circle-fill text-muted me-1" style="font-size: 0.5rem; vertical-align: middle; position: relative; top: -1px;"></i> Synchronized</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Historical Logs Section -->
    <div class="card border-0 shadow-sm rounded-4 mt-2">
        <div class="card-body p-4 p-md-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Historical Due Skip Logs</h5>
                        <p class="text-muted small mb-0">Comprehensive audit trail of all manual and automated skip actions executed.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary bg-white text-dark fw-medium rounded-3 px-3 py-2 border-1" style="border-color: #dee2e6;"><i class="bi bi-funnel me-1"></i> Filter Logs</button>
                    <button class="btn btn-outline-secondary bg-white text-dark fw-medium rounded-3 px-3 py-2 border-1" style="border-color: #dee2e6;"><i class="bi bi-download me-1"></i> Export CSV</button>
                </div>
            </div>

            <div class="table-responsive border rounded-4">
                <table id="skip-logs-table" class="table table-custom w-100 align-middle mb-0">
                    <thead style="background-color: #fafbfc;">
                        <tr>
                            <th>TIMESTAMP</th>
                            <th>ID</th>
                            <th>REASON / CONTEXT</th>
                            <th>SCOPE</th>
                            <th>TARGET VALUE</th>
                            <th>TYPE</th>
                            <th>AUTHORIZED BY</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTables will populate this natively via JS -->
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="display:none !important;">
                <span class="text-muted small">Showing records.</span>
                <div class="d-flex gap-1" style="display:none !important;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Skip Report Modal -->
<div class="modal fade" id="skipReportModal" tabindex="-1" aria-labelledby="skipReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom p-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="skipReportModalLabel">Execution Report</h5>
                    <p class="text-muted small mb-0" id="report_id_badge">SKP-0000</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted d-block small fw-bold text-uppercase mb-1">Status</span>
                            <span class="badge bg-success rounded-pill px-3" id="report_status">Active</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted d-block small fw-bold text-uppercase mb-1">Impacted Loans</span>
                            <span class="fw-bold text-dark fs-5" id="report_loans">0</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted d-block small fw-bold text-uppercase mb-1">Total Skips</span>
                            <span class="fw-bold text-dark fs-5" id="report_skips">0</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <span class="text-muted d-block small fw-bold text-uppercase mb-1">Method</span>
                            <span class="fw-bold text-primary fs-5" id="report_method">-</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold text-dark mb-3">Affected Installments (Sample)</h6>
                    <div class="table-responsive border rounded-3 bg-white" style="max-height: 300px;">
                        <table class="table table-sm table-hover align-middle mb-0" id="report-details-table">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th class="small fw-bold text-muted px-3 py-2">LOAN NO</th>
                                    <th class="small fw-bold text-muted px-3 py-2">CUSTOMER</th>
                                    <th class="small fw-bold text-muted px-3 py-2">ORIGINAL</th>
                                    <th class="small fw-bold text-muted px-3 py-2">SHIFTED TO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Populated via JS -->
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mt-2"><i class="bi bi-info-circle me-1"></i> Showing first 100 entries. For full audit trail, please export the report.</p>
                </div>
            </div>
            <div class="modal-footer border-top p-4">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary rounded-3 px-4"><i class="bi bi-download me-1"></i> Full Report</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
{{-- Most JS libraries are already loaded globally in component.header.scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Common AJAX Handler -->
@vite(['resources/js/common.js'])

<!-- Page Specific JS -->
@vite(['resources/js/pages/holiday-skip.js'])
@endsection