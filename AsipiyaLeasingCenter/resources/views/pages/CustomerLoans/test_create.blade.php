@extends('layout.admin')

@section('head')
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<!-- Reuse Customer CSS for consistent styling -->
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />
@vite(['resources/css/flatpickr-modern.css'])

<style>
    /* ===== OVERRIDE GLOBAL THEME PRIMARY (#4489e4) WITH BRAND BLUE (#144bb8) ===== */
    :root {
        --tz-primary: #144bb8 !important;
        --tz-link-color: #144bb8 !important;
    }

    html {
        scroll-behavior: auto !important;
    }

    /* Force all primary-class elements to brand blue */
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

    .progress-bar.bg-primary {
        background-color: #144bb8 !important;
    }

    /* ===== SIDEBAR STEPS ===== */
    .sidebar-step-item {
        transition: all 0.25s ease;
        border: 1px solid transparent !important;
        border-radius: 12px;
    }

    .sidebar-step-item:hover {
        background-color: #f1f5f9 !important;
    }

    .sidebar-step-item.active {
        background-color: #ffffff !important;
        border: 1.5px solid #144bb8 !important;
        box-shadow: 0 2px 8px rgba(20, 75, 184, 0.12) !important;
    }

    /* ===== ACTIVE SECTION HIGHLIGHT ===== */
    .section-card-active {
        border-color: #144bb8 !important;
        box-shadow: 0 0 0 1px #144bb8, 0 4px 20px rgba(20, 75, 184, 0.08) !important;
        transition: all 0.3s ease;
    }

    /* ===== LOAN SUMMARY — COMPACT ROWS ===== */
    .list-group-flush .list-group-item {
        padding: 0.6rem 1.2rem !important;
        font-size: 0.88rem;
    }

    .list-group-flush .list-group-item .fs-6 {
        font-size: 0.88rem !important;
    }

    .list-group-flush .list-group-item .fs-5 {
        font-size: 0.95rem !important;
    }

    .list-group-flush .list-group-item .fs-3 {
        font-size: 1.15rem !important;
    }

    /* ===== SELECT2 ===== */
    .select2-container--default .select2-selection--single {
        height: calc(2.6rem + 2px) !important;
        border-radius: 0.5rem !important;
        border: 1px solid #dee2e6 !important;
        display: flex;
        align-items: center;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding-left: 0.75rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.6rem + 2px) !important;
        right: 0.5rem;
    }

    /* ===== FORM POLISH ===== */
    .form-select-lg {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    /* ===== CARDS ===== */
    .card.rounded-4 {
        border-radius: 1rem !important;
    }

    .card.shadow-sm {
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-4 mt-5">

    <!-- Sticky Action Bar -->
    <div id="sticky-action" class="sticky-action mb-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4 class="mb-0 fw-bold">Create Loan <span class="badge bg-light text-dark ms-2 border" id="loan_no_badge" style="font-size: 0.85rem; padding: 5px 10px;">LN-94265-TX</span></h4>
                        <small class="text-muted">
                            Drafting new loan application for processing
                        </small>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <button type="reset" class="btn btn-light rounded-pill px-4 fw-bold btnClose me-2" onclick="window.history.back()">
                            <i class="bi bi-x me-1"></i> Cancel
                        </button>
                        <button type="submit" form="loan-form" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Create Loan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Layout Grid -->
    <div class="row g-4 mt-2">
        <!-- LEFT CONTENT (Sidebar) -->
        <div class="col-lg-3 d-none d-lg-block">
            <div id="sticky-sidebar-nav" class="sticky-sidebar-nav" style="position: sticky; top: 120px; z-index: 100;">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase text-muted fw-bold small mb-3 ls-1">LOAN CHECKPOINTS</h6>

                        <div class="modern-sidebar-nav d-flex flex-column gap-2">
                            <!-- Step 1: Customer -->
                            <a href="javascript:void(0)" class="sidebar-step-item active text-decoration-none p-3 rounded-4 bg-primary text-white d-flex align-items-center" onclick="scrollToSection('section-customer')" style="background-color: #f0f7ff !important;">
                                <div class="icon-box rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-person-circle fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-primary mb-1">STEP 1</span>
                                    <span class="fw-bold fs-6 text-primary" style="line-height:1;">Customer</span>
                                </div>
                            </a>

                            <!-- Step 2: Product -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-product')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-box fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 2</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Product</span>
                                </div>
                            </a>

                            <!-- Step 3: Summary -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-summary')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-file-text fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 3</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Summary</span>
                                </div>
                            </a>

                            <!-- Step 4: Schedule -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-schedule')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-calendar-event fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 4</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Schedule</span>
                                </div>
                            </a>

                            <!-- Step 5: Documents -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-documents')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-files fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 5</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Documents</span>
                                </div>
                            </a>

                            <!-- Step 6: Guarantors -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-guarantor')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-shield-check fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 6</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Guarantors</span>
                                </div>
                            </a>

                            <!-- Step 7: Officer -->
                            <a href="javascript:void(0)" class="sidebar-step-item text-decoration-none p-3 rounded-4 d-flex align-items-center" onclick="scrollToSection('section-officer')">
                                <div class="icon-box rounded-circle bg-light text-dark d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-person-badge fs-4"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold small text-muted mb-1">STEP 7</span>
                                    <span class="fw-bold fs-6 text-dark" style="line-height:1;">Officer</span>
                                </div>
                            </a>
                        </div>

                        <!-- Progress Indicator -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-bold">PROGRESS</span>
                                <span class="small fw-bold text-primary">14% Complete</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 14%;" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-lg-9">
            <form id="loan-form" action="{{ route('customer-loans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div>
                    {{-- ===================== SECTION 0: LOAN TYPE SELECTION ===================== --}}
                    <div class="mb-4 d-flex gap-2 text-muted fw-bold small align-items-center">
                        <i class="bi bi-info-circle"></i> Step 1: Select Loan Structure
                    </div>
                    <div class="row mb-5">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label class="card-radio-btn h-100 w-100">
                                <input type="radio" name="loan_type" value="individual" checked class="d-none" id="radio-individual">
                                <div class="card h-100 mb-0 border shadow-sm rounded-4 cursor-pointer radio-card" id="card-individual" style="border-color:#144bb8 !important; background-color: #f8faff;">
                                    <div class="card-body p-4 d-flex align-items-center position-relative">
                                        <div class="icon-box rounded-circle p-2 me-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                                            <i class="bi bi-person fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold fs-6 mb-1 text-primary">Individual Loan</h6>
                                            <span class="text-muted small" style="font-size: 0.8rem; line-height:1.2; display:block;">Standard loan application for a single primary customer entity.</span>
                                        </div>
                                        <div class="position-absolute check-icon" style="top: 15px; right: 15px;">
                                            <i class="bi bi-check-circle-fill text-dark fs-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="card-radio-btn h-100 w-100">
                                <input type="radio" name="loan_type" value="group" class="d-none" id="radio-group">
                                <div class="card h-100 mb-0 border shadow-sm rounded-4 cursor-pointer radio-card" id="card-group">
                                    <div class="card-body p-4 d-flex align-items-center position-relative">
                                        <div class="icon-box rounded-circle p-2 me-3 bg-light text-secondary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            <i class="bi bi-people fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold fs-6 mb-1 text-dark">Group Loan</h6>
                                            <span class="text-muted small" style="font-size: 0.8rem; line-height:1.2; display:block;">Collaborative loan structure involving multiple associated members.</span>
                                        </div>
                                        <div class="position-absolute check-icon d-none" style="top: 15px; right: 15px;">
                                            <i class="bi bi-check-circle-fill text-dark fs-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ===================== SECTION 1: CUSTOMER DETAILS ===================== --}}
                    <div class="mb-4 d-flex align-items-center text-primary fw-bold text-uppercase border-bottom pb-2" id="section-customer">
                        <i class="bi bi-person-circle me-2 fs-5"></i> Customer Section
                    </div>
                    <div class="card border border-2 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-7 pe-md-4">
                                    <div class="mb-4" id="row-route">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i class="bi bi-geo-alt me-1"></i> Assign Route</label>
                                        <select class="form-select form-select-lg select2" name="route_id" id="route_id" data-placeholder="Select Deployment Route">
                                            <option value="">Select Deployment Route</option>
                                            @foreach($routes as $route)
                                            <option value="{{ $route->id }}"
                                                data-collection-type="{{ $route->collection_type }}"
                                                data-collection-day-name="{{ $route->collection_day_name }}"
                                                data-collection-day-index="{{ $route->collection_day_index }}"
                                                data-collection-date-raw="{{ $route->collection_date_raw }}">
                                                {{ $route->route_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Hidden visually but kept in DOM to prevent breaking JS if needed, or shown dynamically -->
                                    <div class="mb-4" id="row-center" style="display: none;">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i class="bi bi-pin-map me-1"></i> Center</label>
                                        <select class="form-select form-select-lg select2" name="center_id" id="center_id" data-placeholder="Select Center">
                                            <option value="">Select Center</option>
                                            @foreach($centers as $center)
                                            <option value="{{ $center->id }}">{{ $center->center_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4" id="row-group" style="display: none;">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i class="bi bi-people me-1"></i> Group</label>
                                        <select class="form-select form-select-lg select2" name="group_id" id="group_id" data-placeholder="Select Group">
                                            <option value="">Select Group</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i class="bi bi-person me-1"></i> Primary Customer</label>
                                        <select class="form-select form-select-lg select2" name="customer_id" id="customer_id" data-placeholder="Identify Registered Customer">
                                            <option value="">Identify Registered Customer</option>
                                            @foreach($customers as $customer)
                                            @php
                                            $savings = [];
                                            if ($customer->external_data) {
                                            $extBanks = $customer->external_data['customerBankAccounts'] ?? $customer->external_data['bankAccounts'] ?? [];
                                            foreach ($extBanks as $eb) {
                                            $savings[] = [
                                            'id' => 'ext_' . ($eb['idCustomers_Bank_Accounts'] ?? uniqid()),
                                            'bank_name' => $eb['Bank'] ?? 'N/A',
                                            'account_no' => $eb['Account_Number'] ?? $eb['account_number'] ?? 'N/A'
                                            ];
                                            }
                                            }
                                            @endphp
                                            <option value="{{ $customer->id }}"
                                                data-code="{{ $customer->customer_code }}"
                                                data-nic="{{ $customer->new_nic }}"
                                                data-contact="{{ $customer->contact_no }}"
                                                data-name="{{ $customer->full_name }}"
                                                data-acc-center-id="{{ $customer->acc_center_cus_id }}"
                                                data-photo="{{ $customer->external_data['Customer_Photo'] ?? '' }}"
                                                data-loans="{{ $customer->active_loans_count ?? 0 }}"
                                                data-savings="{{ json_encode($savings) }}">
                                                {{ $customer->full_name ?? 'N/A' }} - {{ $customer->new_nic ?? 'N/A' }} - {{ $customer->contact_no }} - {{ $customer->customer_code }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i class="bi bi-bank2 me-1"></i> Associated Bank Account</label>
                                        <select class="form-select form-select-lg select2" name="bank_account_id" data-placeholder="Select Verification Account">
                                            <option value="">Select Verification Account</option>
                                        </select>
                                    </div>
                                    <div class="mt-4 pt-4 border-top">
                                        <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                                            <span class="fst-italic">* All selections are logged for compliance audits.</span>
                                            <span class="fst-italic">System Online</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 ps-md-4 mt-4 mt-md-0 d-flex flex-column h-100 pb-5">
                                    <div class="text-center mb-4 mt-2">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3 overflow-hidden"
                                            style="width: 120px; height: 120px; border: 4px solid #e9ecef; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                                            <i class="bi bi-person fs-1 text-secondary d-none" id="cust-photo-icon"></i>
                                            <img src="/assets/images/dummy-customer.png" id="cust-photo-img" class="w-100 h-100 object-fit-cover" alt="Customer Photo">
                                        </div>
                                        <h5 class="fw-bold mb-1" id="cust-name-display">No Profile Selected</h5>
                                        <span class="text-muted fw-bold small text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">AWAITING SELECTION</span>
                                    </div>
                                    <div class="mb-4 text-center">
                                        <button type="button" id="btn-view-kyc" class="btn btn-outline-primary rounded-3 w-100 py-2 fw-medium disabled">View KYC Profile</button>
                                    </div>
                                    <div class="small mt-auto flex-grow-1">
                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                            <strong class="text-secondary fw-medium"><i class="bi bi-person me-2"></i>Full Name</strong>
                                            <span class="text-dark fw-bold" id="cust-name">—</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                            <strong class="text-secondary fw-medium"><i class="bi bi-credit-card-2-front me-2"></i>NIC / National ID</strong>
                                            <span class="text-dark fw-bold" id="cust-nic">—</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                            <strong class="text-secondary fw-medium"><i class="bi bi-telephone me-2"></i>Contact</strong>
                                            <span class="text-dark fw-bold" id="cust-contact">—</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-4">
                                            <strong class="text-secondary fw-medium"><i class="bi bi-clock-history me-2"></i>Ongoing Loans</strong>
                                            <span class="text-dark fw-bold" id="cust-loans">0</span>
                                        </div>
                                        <div class="mt-4 pt-3">
                                            <div class="py-3 text-center rounded-3 fw-bold text-muted bg-light border">Awaiting Details</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== SECTION 2: PRODUCT & LOAN ===================== --}}
                    <div class="mb-4 d-flex align-items-center fw-bold text-uppercase border-bottom pb-2" id="section-product" style="color: #4a5568;">
                        <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-box fs-5"></i></span> PRODUCT & LOAN DETAILS
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-5 bg-light pb-2">
                        <div class="card-body p-4 p-md-4">
                            <div class="row">
                                <div class="col-md-8 bg-white p-4 rounded-4 shadow-sm">
                                    <div class="row mb-4">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Product</label>
                                            <select class="form-select select2" name="product_id" id="product_id" data-placeholder="Select Product">
                                                <option value="">Select Product</option>
                                                @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Product Item</label>
                                            <select class="form-select select2" name="product_item_id" id="product_item_id" data-placeholder="Select Item">
                                                <option value="">Select Item</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Loan Amount (LKR)</label>
                                            <div class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                <input type="number" class="form-control border-0 fw-bold bg-white text-muted" name="loan_amount" value="0.00" id="input_loan_amount">
                                                <span class="input-group-text bg-white border-0 fw-bold fs-6" id="lbl_loan_amount_unit">LKR</span>
                                            </div>
                                            <small class="text-muted fw-medium d-block mt-1" id="help_loan_amount" style="font-size:0.7rem;">Min: - | Max: -</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Loan Period</label>
                                            <div class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                <input type="number" class="form-control border-0 bg-white text-muted" name="loan_period" value="" id="input_loan_period">
                                                <span class="input-group-text bg-white border-0 fw-bold fs-6" id="lbl_loan_period_unit">Months</span>
                                            </div>
                                            <small class="text-muted fw-medium d-block mt-1" id="help_loan_period" style="font-size:0.7rem;">Min: - | Max: -</small>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Interest Rate (%)</label>
                                            <div class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                <input type="number" step="0.01" class="form-control border-0 bg-white text-muted" name="interest_rate" value="" id="input_interest_rate">
                                                <span class="input-group-text bg-white border-0 fw-bold fs-6" id="lbl_interest_rate_unit">% / month</span>
                                            </div>
                                            <small class="text-muted fw-medium d-block mt-1" id="help_interest_rate" style="font-size:0.7rem;">Min: - | Max: -</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1">Collection Period</label>
                                            <div class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                <input type="number" class="form-control border-0 bg-white text-muted" name="collection_period" value="" id="input_collection_period">
                                                <span class="input-group-text bg-white border-0 fw-bold fs-6" id="lbl_collection_period_unit">Weeks</span>
                                            </div>
                                            <small class="text-muted fw-medium d-block mt-1" id="help_collection_period" style="font-size:0.7rem;">Min: - | Max: -</small>
                                        </div>
                                    </div>

                                    <hr class="text-muted opacity-25 my-4">

                                    <!-- Configuration Info Grid -->
                                    <div class="row g-4 small text-muted">
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Penalty Method:</span>
                                                <span class="fw-bold text-dark" id="conf_penalty_method">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Penalty Rate:</span>
                                                <span class="fw-bold text-dark" id="conf_penalty_rate">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Saving Account:</span>
                                                <span class="fw-bold text-dark" id="conf_saving_status">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Saving Amount:</span>
                                                <span class="fw-bold text-dark" id="conf_saving_amount">—</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Saving Collection:</span>
                                                <span class="fw-bold text-dark" id="conf_saving_collection">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Saving Interest:</span>
                                                <span class="fw-bold text-dark" id="conf_saving_interest">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Saving Interest Calc:</span>
                                                <span class="fw-bold text-dark" id="conf_saving_int_calc">—</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Recovery Account:</span>
                                                <span class="fw-bold text-dark" id="conf_recovery_status">—</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 ps-md-4 mt-4 mt-md-0 d-flex flex-column gap-3">
                                    <div class="p-4 rounded-4" style="background-color: #e2e8f0;">
                                        <h6 class="fw-bold mb-3 d-flex align-items-center text-dark"><i class="bi bi-info-circle me-2 text-primary"></i> SELECTED ITEM DETAILS</h6>
                                        <table class="table table-sm table-borderless mb-0 w-100" style="background:transparent;">
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-2">Code:</td>
                                                    <td class="fw-bold text-end pe-0 pb-2 text-dark" id="prod-code">—</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-2">Method:</td>
                                                    <td class="fw-bold text-end pe-0 pb-2 text-dark" id="prod-method">—</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-2">Min Amt:</td>
                                                    <td class="fw-bold text-end pe-0 pb-2 text-dark" id="info-min-amt">—</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-2">Max Amt:</td>
                                                    <td class="fw-bold text-end pe-0 pb-2 text-dark" id="info-max-amt">—</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-2">Int. Rate:</td>
                                                    <td class="fw-bold text-end pe-0 pb-2 text-dark" id="info-int-rate">—</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0 pb-0">Max Term:</td>
                                                    <td class="fw-bold text-end pe-0 pb-0 text-dark" id="info-max-term">—</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="p-4 rounded-4 border border-primary border-opacity-25" style="background-color: #f0f7ff; border-style: dashed !important;">
                                        <div class="text-center text-primary">
                                            <i class="bi bi-calculator fs-2 mb-2 d-block opacity-75"></i>
                                            <h6 class="fw-bold mb-1">Calculation Assistant</h6>
                                            <span class="small opacity-75 d-block lh-sm" style="font-size:0.75rem;">Adjust fields to see real-time updates in the summary section below.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== SECTION 3: SUMMARY ===================== --}}
                    <div class="mb-4 d-flex align-items-center fw-bold text-uppercase border-bottom pb-2" id="section-summary" style="color: #4a5568;">
                        <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-calculator fs-5"></i></span> LOAN SUMMARY
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-5">
                        <div class="card-body p-0">
                            <!-- Use list group for cleaner rows -->
                            <ul class="list-group list-group-flush rounded-4">
                                <li class="list-group-item d-flex justify-content-between align-items-center p-4 border-bottom-0">
                                    <span class="text-muted small fw-bold">Loan Capital Amount</span>
                                    <span class="fw-bold fs-6" id="c_loan_capital">0.00 LKR</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center p-4 border-bottom-0">
                                    <span class="text-muted small fw-bold">Loan Interest Amount</span>
                                    <span class="fw-bold fs-6" id="c_loan_interest">0.00 LKR</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center p-4" style="background-color: #f8f9fa;">
                                    <span class="text-dark fw-bold">Sub Total</span>
                                    <span class="fw-bold fs-6 text-dark" id="c_sub_total">0.00 LKR</span>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-center p-4 border-bottom-0 mt-2">
                                    <span class="text-muted small fw-bold">Installment Other Charges</span>
                                    <span class="fw-bold fs-6" id="c_installment_charges">0.00 LKR</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                                    <span class="text-muted small fw-bold">Saving Amount</span>
                                    <span class="fw-bold fs-6" id="c_saving_total">0.00 LKR</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center p-4" style="background-color: #f0f7ff;">
                                    <span class="text-primary fw-bold">Net Total</span>
                                    <span class="fw-bold fs-5 text-primary" id="c_net_total">0.00 LKR</span>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-center p-4 border-bottom pb-5">
                                    <span class="text-muted small fw-bold">Installment Amount</span>
                                    <span class="fw-bold fs-6 text-dark" id="c_installment_amount">0.00 LKR</span>
                                </li>

                                <li class="list-group-item p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <span class="text-muted small fw-bold d-block">Disbursement Other Charges</span>
                                            <span class="text-muted fst-italic" style="font-size:0.75rem;">Fees deducted before disbursement</span>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-center justify-content-md-end gap-3">
                                            <span class="fw-bold text-dark fs-6" id="c_disbursement_charges_val">0.00 LKR</span>
                                            <div style="width: 200px;">
                                                <select class="form-select border rounded-3" id="c_disbursement_charges_select">
                                                    <option value="deduct_from_disbursement">Deduct from disbursement</option>
                                                    <option value="separate">Separate</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-center p-4" style="background-color: #f8faff; border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                            <i class="bi bi-currency-dollar text-primary fs-5"></i>
                                        </div>
                                        <div>
                                            <span class="text-dark fw-bold d-block fs-5">Disbursement Amount</span>
                                            <span class="text-muted" style="font-size: 0.75rem;">The final amount issued to the client after all deductions.</span>
                                        </div>
                                    </div>
                                    <span class="fw-bolder fs-3 text-primary" id="c_disbursement_net">0.00 LKR</span>
                                </li>
                            </ul>
                        </div>
                    </div>


                    {{-- ===================== SECTION 4: SCHEDULE ===================== --}}
                    <div class="card border border-2 shadow-sm rounded-4 mb-5" id="section-schedule">
                        <div class="card-body p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-md-7 mb-3 mb-md-0">
                                    <label class="form-label text-dark fw-bold small text-uppercase mb-2">1ST COLLECTION DATE</label>
                                    <div class="d-flex gap-2">
                                        <!-- Hidden normally, populated by JS if product requires day select -->
                                        <div id="day_select_wrapper" style="display: none; flex: 1; max-width: 150px;">
                                            <select class="form-select border rounded-3 py-2" id="collection_day_select" name="collection_day">
                                                <option value="">Select Day</option>
                                                @foreach($collectionDays as $day => $status)
                                                @if($status)
                                                <option value="{{ $day }}">{{ ucfirst($day) }}</option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="input-group border rounded-3 overflow-hidden flex-grow-1" style="max-width: 300px;">
                                            <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-calendar"></i></span>
                                            <input type="text" class="form-control border-0 bg-white" name="first_collection_date" id="first_collection_date" placeholder="Select Date">
                                            <div class="invalid-feedback" id="date-error">
                                                Please select a 1st Collection Date
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 text-md-end">
                                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-medium shadow-sm" id="btn_generate_schedule">
                                        <i class="bi bi-arrow-repeat me-1"></i> Generate Schedule
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive mt-4" style="display: none;">
                                <table class="table table-bordered text-center align-middle small">
                                    <thead class="bg-light text-muted">
                                        <tr>
                                            <th>No</th>
                                            <th>Due Date</th>
                                            <th>Collection Date</th>
                                            <th>Capital</th>
                                            <th>Interest</th>
                                            <th>Saving</th>
                                            <th>Charges</th>
                                            <th>Total Due</th>
                                        </tr>
                                    </thead>
                                    <tbody id="schedule_tbody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== OTHER CARDS ===================== --}}
                    <!-- Other Charges -->
                    <div class="card border border-2 shadow-sm rounded-4 mb-3">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center fw-bold small text-uppercase mb-3">
                                <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-dash-square fs-5"></i></span> LOAN OTHER CHARGES
                            </div>
                            <!-- Minimal borderless table for charges -->
                            <table class="table table-sm table-borderless align-middle mb-4">
                                <thead style="border-bottom: 2px solid #f8f9fa;">
                                    <tr class="small fw-bold text-dark">
                                        <th class="py-3">DESCRIPTION</th>
                                        <th class="py-3">DEDUCTION TYPE</th>
                                        <th class="py-3 text-end">AMOUNT</th>
                                    </tr>
                                </thead>
                                <tbody id="other_charges_tbody" class="small text-muted">
                                    <!-- Dynamic Charges -->
                                </tbody>
                            </table>

                            <div class="text-end border-top pt-3 d-flex justify-content-end align-items-center">
                                <span class="text-muted small me-3">Estimated Total Surcharges:</span>
                                <span class="fw-bold text-primary fs-6" id="total_estimated_surcharges">0.00 LKR</span>
                            </div>

                            <!-- Detailed totals hidden/available to JS if needed, simplifying based on UI -->
                            <div class="d-none">
                                <span id="oc_disbursement_total">0.00</span>
                                <span id="oc_first_inst_total">0.00</span>
                                <span id="oc_installment_total">0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="card border border-2 shadow-sm rounded-4 mb-3" id="section-documents">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center fw-bold small text-uppercase mb-4">
                                <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-file-earmark-text fs-5"></i></span> DOCUMENTS
                            </div>

                            <div class="row">
                                <div class="col-md-4 pe-md-4 border-end">
                                    <h6 class="small text-muted fw-bold mb-3 ls-1">REQUIRED DOCUMENTS</h6>
                                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2" id="doc-requirements-list">
                                        <!-- Rendered dynamically -->
                                    </ul>
                                </div>
                                <div class="col-md-8 ps-md-4">
                                    <div class="border border-dashed rounded-4 p-5 text-center" style="border-color: #cbd5e1 !important;" id="product-documents-list">
                                        <i class="bi bi-upload fs-2 text-primary opacity-75 mb-3 d-block"></i>
                                        <h6 class="fw-bold text-dark mb-1">Select a product to view required documents.</h6>
                                        <span class="text-muted small d-block">Drag and drop your files here or click the button below to browse. Supports PDF, JPG, and PNG formats up to 10MB.</span>
                                        <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill mt-3">Browse Files</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Guarantor Information -->
                    <div class="card border border-2 shadow-sm rounded-4 mb-3" id="section-guarantor">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center fw-bold small text-uppercase mb-4">
                                <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-shield-check fs-5"></i></span> GUARANTOR INFORMATION
                            </div>

                            <div class="border border-opacity-50 rounded-4 p-5 text-center position-relative overflow-hidden" style="background-color: #f8faff; border-color: #cbd5e1 !important;" id="guarantors-placeholder">
                                <!-- Decorative circles -->
                                <div class="position-absolute rounded-circle" style="width:150px; height:150px; background: rgba(20, 75, 184, 0.03); top:-50px; right:-20px;"></div>
                                <div class="position-absolute rounded-circle" style="width:200px; height:200px; background: rgba(20, 75, 184, 0.03); bottom:-100px; left:-50px;"></div>

                                <div class="position-relative z-1">
                                    <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-3" style="width:40px; height:40px; border: 1px solid #144bb8; color:#144bb8;">
                                        <i class="bi bi-person-plus"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2">Awaiting Product Selection</h6>
                                    <p class="text-muted small mb-4 mx-auto" style="max-width:350px;">To simplify guarantor requirements, please complete the initial product selection first. Once confirmed, this section will automatically populate with the relevant guarantor input fields based on your loan category.</p>
                                    <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-medium" onclick="scrollToSection('section-product')">Review Product Settings</button>
                                </div>
                            </div>

                            <!-- Dynamic Content shown when product selected -->
                            <div class="d-none" id="guarantors-content">
                                <!-- Dynamic Guarantor Tabs -->
                                <ul class="nav nav-pills nav-pills-custom mb-4" id="guarantor-tabs" role="tablist">
                                    <!-- Tabs will be generated by JS -->
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content" id="guarantor-tabs-content">
                                    <!-- Content will be generated by JS -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Officer Details -->
                    <div class="card border border-2 shadow-sm rounded-4 mb-5" id="section-officer">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center fw-bold small text-uppercase mb-4">
                                <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i class="bi bi-person-badge fs-5"></i></span> OFFICER DETAILS
                            </div>

                            <div class="row pt-2">
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <label class="form-label small fw-bold text-uppercase text-dark">LENDING OFFICER</label>
                                    <div class="d-flex align-items-center border rounded-3 overflow-hidden" style="height: 50px;">
                                        <div class="p-2 bg-light d-flex align-items-center justify-content-center" style="min-width: 50px;">
                                            <img src="/assets/images/dummy-customer.png" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                                        </div>
                                        <select class="form-select border-0 select2 h-100" name="lending_officer_id">
                                            <option value="">Select Officer</option>
                                            @foreach ($lendingOfficers as $officer)
                                            <option value="{{ $officer->id }}">{{ $officer->Full_Name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase text-dark">CREDIT OFFICER</label>
                                    <div class="d-flex align-items-center border rounded-3 overflow-hidden" style="height: 50px;">
                                        <div class="p-2 bg-light d-flex align-items-center justify-content-center" style="min-width: 50px;">
                                            <img src="/assets/images/dummy-customer.png" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                                        </div>
                                        <select class="form-select border-0 select2 h-100" name="collecting_officer_id">
                                            <option value="">Select Officer</option>
                                            @foreach ($creditOfficers as $officer)
                                            <option value="{{ $officer->id }}">{{ $officer->Full_Name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div> <!-- End Col-9 -->
    </div> <!-- End Row G-4 -->
</div> <!-- End Container -->
@endsection

@section('script')
<script>
    // Inject Product Data
    window.productsData = @json($products);
    // Inject Collection Day Statuses from AppSettings
    window.collectionDays = @json($collectionDays);
    // Inject Max Instalment Days from AppSettings
    window.maxInstalmentDays = @json($maxInstalmentDays);
</script>
<!-- External JS for logic (Using Vite for correct build/dev loading) -->
@vite(['resources/js/pages/customer-loan-create.js'])
<script>
    // Custom logic for the modern UI interactiveness
    document.addEventListener('DOMContentLoaded', function() {

        // Expose scrollToSection globally
        window.scrollToSection = function(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                const offset = 150; // Adjust for sticky header
                const top = section.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });
            }
        };

        // Radio button styling toggle
        const individualRadio = document.getElementById('radio-individual');
        const groupRadio = document.getElementById('radio-group');
        const cardIndividual = document.getElementById('card-individual');
        const cardGroup = document.getElementById('card-group');

        function updateRadioCards() {
            if (individualRadio.checked) {
                // Style individual card as active
                cardIndividual.style.borderColor = '#144bb8';
                cardIndividual.style.backgroundColor = '#f8faff';
                cardIndividual.querySelector('.icon-box').classList.replace('bg-light', 'bg-primary');
                cardIndividual.querySelector('.icon-box').classList.replace('text-secondary', 'text-white');
                cardIndividual.querySelector('.check-icon').classList.remove('d-none');

                // Reset group card
                cardGroup.style.borderColor = '';
                cardGroup.style.backgroundColor = '';
                cardGroup.querySelector('.icon-box').classList.replace('bg-primary', 'bg-light');
                cardGroup.querySelector('.icon-box').classList.replace('text-white', 'text-secondary');
                cardGroup.querySelector('.check-icon').classList.add('d-none');
            } else if (groupRadio.checked) {
                // Style group card as active
                cardGroup.style.borderColor = '#144bb8';
                cardGroup.style.backgroundColor = '#f8faff';
                cardGroup.querySelector('.icon-box').classList.replace('bg-light', 'bg-primary');
                cardGroup.querySelector('.icon-box').classList.replace('text-secondary', 'text-white');
                cardGroup.querySelector('.check-icon').classList.remove('d-none');

                // Reset individual card
                cardIndividual.style.borderColor = '';
                cardIndividual.style.backgroundColor = '';
                cardIndividual.querySelector('.icon-box').classList.replace('bg-primary', 'bg-light');
                cardIndividual.querySelector('.icon-box').classList.replace('text-white', 'text-secondary');
                cardIndividual.querySelector('.check-icon').classList.add('d-none');
            }
        }

        individualRadio.addEventListener('change', updateRadioCards);
        groupRadio.addEventListener('change', updateRadioCards);
        updateRadioCards(); // Init


        // --- Click-based section navigation (no scroll spy) ---
        const sectionMap = {
            'section-customer': 0,
            'section-product': 1,
            'section-summary': 2,
            'section-schedule': 3,
            'section-documents': 4,
            'section-guarantor': 5,
            'section-officer': 6
        };
        const totalSteps = Object.keys(sectionMap).length;
        const stepPills = document.querySelectorAll('.sidebar-step-item');
        const progressBar = document.querySelector('.progress-bar');
        const progressContainer = document.querySelector('.progress')?.parentElement;

        // scrollToSection with active card border highlight
        window.scrollToSection = function(sectionId) {
            // Remove previous active highlights from all section cards
            document.querySelectorAll('.section-card-active').forEach(el => {
                el.classList.remove('section-card-active');
            });

            const section = document.getElementById(sectionId);
            if (section) {
                const offset = 150;
                const top = section.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });

                // Add border highlight to clicked section's card
                const card = section.classList.contains('card') ? section : section.querySelector('.card') || section.closest('.card') || section.nextElementSibling;
                if (card && card.classList.contains('card')) {
                    card.classList.add('section-card-active');
                }
            }

            // Update sidebar active step
            stepPills.forEach((pill, idx) => {
                const onclick = pill.getAttribute('onclick') || '';
                if (onclick.includes(sectionId)) {
                    pill.classList.add('active');
                    const iconBox = pill.querySelector('.icon-box');
                    if (iconBox) {
                        iconBox.classList.replace('bg-light', 'bg-primary');
                        iconBox.classList.replace('text-dark', 'text-white');
                    }
                    pill.querySelectorAll('.d-flex.flex-column span').forEach(s => {
                        s.classList.replace('text-muted', 'text-primary');
                        s.classList.replace('text-dark', 'text-primary');
                    });
                } else {
                    pill.classList.remove('active');
                    const iconBox = pill.querySelector('.icon-box');
                    if (iconBox) {
                        iconBox.classList.replace('bg-primary', 'bg-light');
                        iconBox.classList.replace('text-white', 'text-dark');
                    }
                    pill.querySelectorAll('.d-flex.flex-column span').forEach(s => {
                        s.classList.replace('text-primary', 'text-muted');
                    });
                    pill.querySelectorAll('.d-flex.flex-column span:last-child').forEach(s => {
                        s.classList.replace('text-muted', 'text-dark');
                    });
                }
            });

            // Update progress bar
            const stepIndex = sectionMap[sectionId] ?? 0;
            const percentage = Math.round(((stepIndex + 1) / totalSteps) * 100);
            if (progressBar) {
                progressBar.style.width = percentage + '%';
                progressBar.setAttribute('aria-valuenow', percentage);
            }
            if (progressContainer) {
                const pText = progressContainer.querySelector('.text-primary:last-child, .fw-bold:last-child');
                if (pText) pText.innerText = percentage + '% Complete';
            }
        };

        // Hide/Show Guarantor Placeholder based on product selection
        const productSelect = document.getElementById('product_id');
        const prodItemSelect = document.getElementById('product_item_id');
        const gPlaceholder = document.getElementById('guarantors-placeholder');
        const gContent = document.getElementById('guarantors-content');

        // Note: The original JS handles populating actual guarantor tabs.
        // We just need to hide the placeholder when a product/item is selected that triggers guarantor logic.
        // We'll hook into select2 changes since it's used.
        if (productSelect && $(productSelect).hasClass('select2-hidden-accessible')) {
            $(productSelect).on('change', function() {
                checkGuarantorDisplay();
            });
        }
        if (prodItemSelect && $(prodItemSelect).hasClass('select2-hidden-accessible')) {
            $(prodItemSelect).on('change', function() {
                checkGuarantorDisplay();
            });
        }

        function checkGuarantorDisplay() {
            setTimeout(() => {
                // Check if the script generated guarantor tabs
                const tabs = document.querySelectorAll('#guarantor-tabs li');
                if (tabs.length > 0) {
                    if (gPlaceholder) gPlaceholder.classList.add('d-none');
                    if (gContent) gContent.classList.remove('d-none');
                } else {
                    if (gPlaceholder) gPlaceholder.classList.remove('d-none');
                    if (gContent) gContent.classList.add('d-none');
                }
            }, 300); // Small delay to let main script execute first
        }

        // --- Explicit Initialization ---
        // Force initialize flatpickr on the date field
        if (typeof flatpickr !== "undefined") {
            flatpickr("#first_collection_date", {
                dateFormat: "Y-m-d",
                allowInput: true,
                minDate: "today",
            });
        }

        // Ensure all select2 elements are initialized
        if ($.fn.select2) {
            $('.select2').each(function() {
                $(this).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: $(this).data('placeholder') || 'Select an option'
                });
            });
        }

    });
</script>
@endsection